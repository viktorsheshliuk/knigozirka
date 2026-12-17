<?php
class ModelExtensionFeedGoogleBase extends Model {
    public function getCategories() {
		$query = $this->db->query("SELECT google_base_category_id, (SELECT name FROM `" . DB_PREFIX . "google_base_category` gbc WHERE gbc.google_base_category_id = gbc2c.google_base_category_id) AS google_base_category, category_id, (SELECT name FROM `" . DB_PREFIX . "category_description` cd WHERE cd.category_id = gbc2c.category_id AND cd.language_id = '" . (int)$this->config->get('config_language_id') . "') AS category FROM `" . DB_PREFIX . "google_base_category_to_category` gbc2c ORDER BY google_base_category ASC");

		return $query->rows;
    }

	public function getTotalCategories() {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "google_base_category_to_category`");

		return $query->row['total'];
    }

	// Запросы ниже выбирают данные для фида пакетно: по одному запросу на весь каталог, а не на каждый товар

	public function getFeedProducts() {
		$query = $this->db->query("SELECT p.product_id, p.model, p.sku, p.isbn, p.ean, p.mpn, p.quantity, p.price, p.tax_class_id, p.image, pd.name, pd.description, m.name AS manufacturer FROM " . DB_PREFIX . "product p INNER JOIN " . DB_PREFIX . "product_description pd ON (p.product_id = pd.product_id AND pd.language_id = '" . (int)$this->config->get('config_language_id') . "') INNER JOIN " . DB_PREFIX . "product_to_store p2s ON (p.product_id = p2s.product_id AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "') LEFT JOIN " . DB_PREFIX . "manufacturer m ON (p.manufacturer_id = m.manufacturer_id) WHERE p.status = '1' AND p.date_available <= NOW() AND p.price > 0 AND p.image <> '' ORDER BY p.product_id");

		return $query->rows;
	}

	public function getFeedSpecials() {
		$query = $this->db->query("SELECT product_id, price, date_start, date_end FROM " . DB_PREFIX . "product_special WHERE customer_group_id = '" . (int)$this->config->get('config_customer_group_id') . "' AND (date_start = '0000-00-00' OR date_start < NOW()) AND (date_end = '0000-00-00' OR date_end > NOW()) ORDER BY priority ASC, price ASC");

		$specials = array();

		foreach ($query->rows as $row) {
			// первая строка по товару имеет наивысший приоритет
			if (!isset($specials[$row['product_id']])) {
				$specials[$row['product_id']] = $row;
			}
		}

		return $specials;
	}

	public function getFeedImages() {
		$query = $this->db->query("SELECT product_id, image FROM " . DB_PREFIX . "product_image WHERE image <> '' ORDER BY product_id, sort_order, product_image_id");

		$images = array();

		foreach ($query->rows as $row) {
			$images[$row['product_id']][] = $row['image'];
		}

		return $images;
	}

	public function getFeedAttributes($attribute_ids) {
		$query = $this->db->query("SELECT pa.product_id, ad.name, pa.text FROM " . DB_PREFIX . "product_attribute pa INNER JOIN " . DB_PREFIX . "attribute_description ad ON (pa.attribute_id = ad.attribute_id AND ad.language_id = pa.language_id) WHERE pa.language_id = '" . (int)$this->config->get('config_language_id') . "' AND pa.attribute_id IN (" . implode(',', array_map('intval', $attribute_ids)) . ")");

		$attributes = array();

		foreach ($query->rows as $row) {
			$attributes[$row['product_id']][] = $row;
		}

		return $attributes;
	}

	// category_id => путь от корня; категории с отключённым звеном в пути не попадают в результат
	public function getFeedCategoryPaths() {
		$query = $this->db->query("SELECT cp.category_id, cp.path_id, c.status, cd.name FROM " . DB_PREFIX . "category_path cp INNER JOIN " . DB_PREFIX . "category c ON (c.category_id = cp.path_id) INNER JOIN " . DB_PREFIX . "category_description cd ON (cd.category_id = cp.path_id AND cd.language_id = '" . (int)$this->config->get('config_language_id') . "') ORDER BY cp.category_id, cp.level");

		$paths = array();
		$disabled = array();

		foreach ($query->rows as $row) {
			$paths[$row['category_id']][$row['path_id']] = $row['name'];

			if (!$row['status']) {
				$disabled[$row['category_id']] = true;
			}
		}

		return array_diff_key($paths, $disabled);
	}

	public function getFeedProductCategories() {
		$query = $this->db->query("SELECT product_id, category_id FROM " . DB_PREFIX . "product_to_category ORDER BY product_id, category_id");

		$categories = array();

		foreach ($query->rows as $row) {
			$categories[$row['product_id']][] = $row['category_id'];
		}

		return $categories;
	}
}
