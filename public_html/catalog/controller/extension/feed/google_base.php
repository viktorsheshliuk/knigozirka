<?php
class ControllerExtensionFeedGoogleBase extends Controller {
	// корневая категория сайта => ID из таксономии Google; без соответствия Google определит категорию сам
	private $google_categories = array(
		62 => 6829,   // алмазная мозаика
		63 => 505412, // ленты для печати
		64 => 543656, // благодарности
		65 => 7096,   // вышивка
		66 => 543656, 67 => 543656, 68 => 543656, 82 => 543656, 89 => 543656, 98 => 543656, // дипломы и грамоты
		69 => 543654, 74 => 543654, 75 => 543654, 76 => 543654, 83 => 543654, 84 => 543654, 86 => 543654, // ленты
		70 => 4778,   // картины по номерам
		71 => 40, 94 => 40, 95 => 40, // фотоальбомы
		72 => 7206,   // колокольчики
		73 => 2587, 93 => 2587, // шарики
		77 => 543655, 78 => 543655, 79 => 543655, 80 => 543655, 81 => 543655, // медали
		87 => 96,     // декоративные плакаты и наборы
		88 => 95,     // открытки
		90 => 1371,   // приглашения
		92 => 2531    // гирлянды
	);

	const GOOGLE_CATEGORY_BOOKS = 784;

	// "Акційні товари" не описывает сам товар, поэтому не используется в product_type
	const SALE_CATEGORY_ID = 103;

	// Автор, Видавництво, Серія, Мова, Кількість сторінок, Тип обкладинки, Тип паперу, Формат, Рік видання, Вік, Предмет
	private $detail_attributes = array(65, 70, 67, 14, 21, 69, 68, 72, 73, 71, 74);

	public function index() {
		if (!$this->config->get('feed_google_base_status')) {
			return;
		}

		set_time_limit(300);

		$this->load->model('extension/feed/google_base');

		$model = $this->model_extension_feed_google_base;

		$products = $model->getFeedProducts();
		$specials = $model->getFeedSpecials();
		$images = $model->getFeedImages();
		$attributes = $model->getFeedAttributes($this->detail_attributes);
		$category_paths = $model->getFeedCategoryPaths();
		$product_categories = $model->getFeedProductCategories();

		$currency = $this->config->get('config_currency');

		$xml = new XMLWriter();
		$xml->openMemory();
		$xml->startDocument('1.0', 'UTF-8');
		$xml->startElement('rss');
		$xml->writeAttribute('version', '2.0');
		$xml->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
		$xml->startElement('channel');
		$xml->writeElement('title', $this->clean($this->config->get('config_name')));
		$xml->writeElement('link', HTTPS_SERVER);
		$xml->writeElement('description', $this->clean($this->config->get('config_meta_description')));

		$output = '';

		foreach ($products as $product) {
			$product_id = $product['product_id'];

			if (!is_file(DIR_IMAGE . html_entity_decode($product['image'], ENT_QUOTES, 'UTF-8'))) {
				continue;
			}

			$name = $this->clean($product['name']);
			$description = $this->clean($product['description']);
			$brand = $this->clean($product['manufacturer']);
			$mpn = $this->clean($product['mpn']);
			$gtin = $this->getGtin(array($product['isbn'], $product['sku'], $product['ean']));
			$path = $this->getProductPath(isset($product_categories[$product_id]) ? $product_categories[$product_id] : array(), $category_paths);
			$root_id = $path ? key($path) : 0;

			$price = $this->tax->calculate($product['price'], $product['tax_class_id'], $this->config->get('config_tax'));
			$sale_price = 0;

			if (isset($specials[$product_id])) {
				$special = $this->tax->calculate($specials[$product_id]['price'], $product['tax_class_id'], $this->config->get('config_tax'));

				if ($special > 0 && $special < $price) {
					$sale_price = $special;
				}
			}

			$xml->startElement('item');
			$xml->writeElement('g:id', $product_id);
			$xml->writeElement('g:title', $this->limit($name, 150));
			$xml->writeElement('g:description', $this->limit($description !== '' ? $description : $name, 5000));
			$xml->writeElement('g:link', str_replace('&amp;', '&', $this->url->link('product/product', 'product_id=' . $product_id)));
			$xml->writeElement('g:image_link', $this->getImageUrl($product['image']));

			if (isset($images[$product_id])) {
				$additional = array_diff(array_unique($images[$product_id]), array($product['image']));
				$count = 0;

				foreach ($additional as $image) {
					if ($count < 10 && is_file(DIR_IMAGE . html_entity_decode($image, ENT_QUOTES, 'UTF-8'))) {
						$xml->writeElement('g:additional_image_link', $this->getImageUrl($image));
						$count++;
					}
				}
			}

			$xml->writeElement('g:availability', $product['quantity'] > 0 ? 'in_stock' : 'out_of_stock');
			$xml->writeElement('g:price', $this->formatPrice($price, $currency));

			if ($sale_price) {
				$xml->writeElement('g:sale_price', $this->formatPrice($sale_price, $currency));

				$date_start = $specials[$product_id]['date_start'];
				$date_end = $specials[$product_id]['date_end'];

				if ($date_start != '0000-00-00' && $date_end != '0000-00-00') {
					$xml->writeElement('g:sale_price_effective_date', date('c', strtotime($date_start)) . '/' . date('c', strtotime($date_end)));
				}
			}

			$xml->writeElement('g:condition', 'new');

			if ($brand !== '') {
				$xml->writeElement('g:brand', $this->limit($brand, 70));
			}

			if ($gtin) {
				$xml->writeElement('g:gtin', $gtin);
			}

			if ($mpn !== '') {
				$xml->writeElement('g:mpn', $this->limit($mpn, 70));
			}

			if (!$gtin && $mpn === '') {
				$xml->writeElement('g:identifier_exists', 'no');
			}

			// ISBN (978/979) - это всегда книга, в какой бы категории она ни лежала
			if (strlen($gtin) == 13 && (substr($gtin, 0, 3) == '978' || substr($gtin, 0, 3) == '979')) {
				$xml->writeElement('g:google_product_category', self::GOOGLE_CATEGORY_BOOKS);
			} elseif (isset($this->google_categories[$root_id])) {
				$xml->writeElement('g:google_product_category', $this->google_categories[$root_id]);
			}

			if ($path) {
				$xml->writeElement('g:product_type', $this->limit($this->clean(implode(' > ', $path)), 750));
			}

			if (isset($attributes[$product_id])) {
				foreach ($attributes[$product_id] as $attribute) {
					$value = $this->clean($attribute['text']);

					if ($value !== '') {
						$xml->startElement('g:product_detail');
						$xml->writeElement('g:section_name', 'Характеристики');
						$xml->writeElement('g:attribute_name', $this->clean($attribute['name']));
						$xml->writeElement('g:attribute_value', $this->limit($value, 1000));
						$xml->endElement();
					}
				}
			}

			// метки для разделения ставок в рекламных кампаниях
			if ($path) {
				$xml->writeElement('g:custom_label_0', $this->limit($this->clean(reset($path)), 100));
			}

			$xml->writeElement('g:custom_label_1', $this->getPriceRange($sale_price ? $sale_price : $price));
			$xml->writeElement('g:custom_label_2', $sale_price ? 'sale' : 'regular');
			$xml->endElement();

			// забираем готовый кусок из буфера: большой буфер XMLWriter сильно замедляет запись
			$output .= $xml->flush(true);
		}

		$xml->endElement();
		$xml->endElement();
		$xml->endDocument();

		$this->response->addHeader('Content-Type: application/xml; charset=utf-8');
		$this->response->setOutput($output . $xml->outputMemory());
	}

	protected function limit($text, $length) {
		// utf8_substr без mbstring очень медленный; если байт не больше лимита, то и символов тоже
		return strlen($text) <= $length ? $text : utf8_substr($text, 0, $length);
	}

	// Возвращает первый настоящий штрихкод из списка полей или пустую строку
	protected function getGtin($values) {
		foreach ($values as $value) {
			// несколько кодов через запятую - это комплект, у него нет собственного GTIN
			if (preg_match('/[,;\/]/', $value)) {
				return '';
			}

			$code = str_replace(array('-', ' '), '', trim($value));

			if (!preg_match('/^(\d{8}|\d{12}|\d{13}|\d{14})$/', $code)) {
				continue;
			}

			// префиксы 2, 02 и 04 - внутренние коды магазинов, Google их отклоняет
			$gtin13 = str_pad($code, 13, '0', STR_PAD_LEFT);

			if (strlen($code) >= 12 && preg_match('/^(2|02|04)/', substr($gtin13, -13))) {
				continue;
			}

			$sum = 0;

			foreach (str_split(strrev(substr($code, 0, -1))) as $i => $digit) {
				$sum += $digit * ($i % 2 ? 1 : 3);
			}

			if ((10 - $sum % 10) % 10 == substr($code, -1)) {
				return $code;
			}
		}

		return '';
	}

	// Самый глубокий путь среди категорий товара: array(category_id => name) от корня
	protected function getProductPath($category_ids, $category_paths) {
		$result = array();

		foreach ($category_ids as $category_id) {
			if (!isset($category_paths[$category_id]) || isset($category_paths[$category_id][self::SALE_CATEGORY_ID])) {
				continue;
			}

			if (count($category_paths[$category_id]) > count($result)) {
				$result = $category_paths[$category_id];
			}
		}

		return $result;
	}

	// Текст из БД (HTML-сущности и теги) => обычная строка, безопасная для XML
	protected function clean($text) {
		$text = html_entity_decode((string)$text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$text = preg_replace('#<(style|script)\b[^>]*>.*?</\1>#siu', ' ', $text);
		$text = preg_replace('#<(br|/p|/div|/li|/h[1-6]|/tr|/td)\b[^>]*>#iu', '$0 ', $text);
		$text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$text = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text);

		return trim(preg_replace('/[\s\x{A0}]+/u', ' ', $text));
	}

	protected function getImageUrl($image) {
		$parts = explode('/', html_entity_decode($image, ENT_QUOTES, 'UTF-8'));

		return HTTPS_SERVER . 'image/' . implode('/', array_map('rawurlencode', $parts));
	}

	protected function formatPrice($price, $currency) {
		return number_format($this->currency->format($price, $currency, '', false), 2, '.', '') . ' ' . $currency;
	}

	protected function getPriceRange($price) {
		if ($price < 100) {
			return '0-99';
		} elseif ($price < 300) {
			return '100-299';
		} elseif ($price < 600) {
			return '300-599';
		}

		return '600+';
	}
}
