<?php
class ControllerExtensionFeedGoogleSitemap extends Controller {
	public function index() {
		if ($this->config->get('feed_google_sitemap_status')) {
			$output  = '<?xml version="1.0" encoding="UTF-8"?>';
			$output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

			$output .= '<url><loc>' . $this->config->get('config_ssl') . '</loc></url>';

			// Used by the blog part, which is added by the oct_blog modification
			$this->load->model('tool/image');

			$output .= $this->getProducts();

			$this->load->model('catalog/category');

			$output .= $this->getCategories(0);

			$this->load->model('catalog/manufacturer');

			$manufacturers = $this->model_catalog_manufacturer->getManufacturers();

			foreach ($manufacturers as $manufacturer) {
				$output .= '<url><loc>' . $this->url->link('product/manufacturer/info', 'manufacturer_id=' . $manufacturer['manufacturer_id'], true) . '</loc></url>';
			}

			$this->load->model('catalog/information');

			$informations = $this->model_catalog_information->getInformations();

			foreach ($informations as $information) {
				$output .= '<url><loc>' . $this->url->link('information/information', 'information_id=' . $information['information_id'], true) . '</loc></url>';
			}

			$output .= '</urlset>';

			$this->response->addHeader('Content-Type: application/xml');
			$this->response->setOutput($output);
		}
	}

	// One query for the whole catalogue: model_catalog_product->getProducts() runs a separate query per product
	protected function getProducts() {
		$output = '';

		$query = $this->db->query("SELECT p.product_id, p.image, p.date_modified FROM " . DB_PREFIX . "product p INNER JOIN " . DB_PREFIX . "product_to_store p2s ON (p.product_id = p2s.product_id) WHERE p.status = '1' AND p.date_available <= NOW() AND p2s.store_id = '" . (int)$this->config->get('config_store_id') . "' ORDER BY p.product_id");

		foreach ($query->rows as $product) {
			$output .= '<url>';
			$output .= '<loc>' . $this->url->link('product/product', 'product_id=' . $product['product_id'], true) . '</loc>';

			$date_modified = strtotime($product['date_modified']);

			if ($date_modified > 0) {
				$output .= '<lastmod>' . date('Y-m-d\TH:i:sP', $date_modified) . '</lastmod>';
			}

			if ($product['image']) {
				// The original file is linked, so that no thumbnails are generated while the sitemap is built
				$path = implode('/', array_map('rawurlencode', explode('/', html_entity_decode($product['image'], ENT_QUOTES, 'UTF-8'))));

				$output .= '<image:image><image:loc>' . $this->config->get('config_ssl') . 'image/' . $path . '</image:loc></image:image>';
			}

			$output .= '</url>';
		}

		return $output;
	}

	protected function getCategories($parent_id) {
		$output = '';

		$results = $this->model_catalog_category->getCategories($parent_id);

		foreach ($results as $result) {
			$output .= '<url><loc>' . $this->url->link('product/category', 'path=' . $result['category_id'], true) . '</loc></url>';

			$output .= $this->getCategories($result['category_id']);
		}

		return $output;
	}
}
