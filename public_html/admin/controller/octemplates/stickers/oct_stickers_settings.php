<?php
/**
 * @copyright    OCTemplates
 * @support      https://octemplates.net/
 * @license      LICENSE.txt
 */

class ControllerOCTemplatesStickersOCTStickersSettings extends Controller {
	private $error = [];

	public function index() {
		$this->load->language('octemplates/stickers/oct_stickers_settings');

		$this->document->addStyle('view/javascript/octemplates/spectrum/spectrum.css');
		$this->document->addScript('view/javascript/octemplates/spectrum/spectrum.js');

		$this->document->addScript('view/javascript/octemplates/bootstrap-notify/bootstrap-notify.min.js');
		$this->document->addScript('view/javascript/octemplates/oct_main.js');
		$this->document->addStyle('view/stylesheet/oct_promo.css');

		$this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');
        $this->load->model('localisation/language');
		$this->load->model('octemplates/widgets/oct_seogeneration');
		$this->load->model('tool/image');

		$data['language_id'] = $this->config->get('config_language_id');

		$oct_stickers_info = $this->model_setting_setting->getSetting('oct_stickers');

		if (!$oct_stickers_info) {
            $this->response->redirect($this->url->link('octemplates/stickers/oct_stickers_settings/install', 'user_token=' . $this->session->data['user_token'], true));
        }

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
	        if (!isset($this->request->post['oct_stickers_status'])) {
				$this->request->post['oct_stickers_status'] = 0;
	        }

		$auto_sticker_types = ['new', 'free_shipping', 'bestseller', 'popular', 'sold', 'ends', 'special', 'video', 'featured'];
		foreach ($auto_sticker_types as $sticker_type) {
			if (!empty($this->request->post['oct_stickers_data']['stickers'][$sticker_type]['image'])) {
				$image = $this->request->post['oct_stickers_data']['stickers'][$sticker_type]['image'];
				
				$image = str_replace(HTTP_SERVER, '', $image);
				
				$image = preg_replace('#^/?image/#', '', $image);
				
				$this->request->post['oct_stickers_data']['stickers'][$sticker_type]['image'] = $image;
			}
		}

		if (isset($this->request->post['oct_stickers_data']['customer']) && !empty($this->request->post['oct_stickers_data']['customer'])) {
				$customers = $this->request->post['oct_stickers_data']['customer'];
				unset($this->request->post['oct_stickers_data']['customer']);

				foreach ($customers as $customer) {
					$index = $this->model_octemplates_widgets_oct_seogeneration->octTranslit($customer['title'][(int)$data['language_id']]);

					if (!isset($customer['image_width']) || $customer['image_width'] === '') {
						$customer['image_width'] = '';
					}
					if (!isset($customer['image_height']) || $customer['image_height'] === '') {
						$customer['image_height'] = '';
					}
					
					if (isset($customer['image_only']) && ($customer['image_only'] == 1 || $customer['image_only'] === 'on')) {
						$customer['image_only'] = 1;
					} else {
						$customer['image_only'] = 0;
					}
					if (!isset($customer['status'])) {
						$customer['status'] = 0;
					}

					if (isset($customer['image']) && is_file(DIR_IMAGE . $customer['image'])) {
						$thumb = $this->model_tool_image->resize($customer['image'], 60, 60);
					} else {
						$thumb = $this->model_tool_image->resize('no_image.png', 60, 60);
					}

					$customer['thumb'] = $thumb;

					$this->request->post['oct_stickers_data']['customer'][$index] = $customer;
				}
			}

            $this->model_setting_setting->editSetting('oct_stickers', $this->request->post);

			$this->generateCss($this->request->post);

			$this->load->controller('extension/theme/oct_promo/cacheDelete', false);

            $this->session->data['success'] = $this->language->get('text_success');
            $this->response->redirect($this->url->link('octemplates/stickers/oct_stickers_settings', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
        }

		$data['placeholder'] = $this->model_tool_image->resize('no_image.png', 60, 60);

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('octemplates/stickers/oct_stickers_settings', 'user_token=' . $this->session->data['user_token'], true)
        ];

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

		if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];

            unset($this->session->data['success']);
        } else {
            $data['success'] = '';
        }

        $data['action'] = $this->url->link('octemplates/stickers/oct_stickers_settings', 'user_token=' . $this->session->data['user_token'], true);
        $data['cancel'] = $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

        $data['user_token'] = $this->session->data['user_token'];
		$data['languages'] = $this->model_localisation_language->getLanguages();

		if (isset($this->request->post['oct_stickers_status'])) {
			$data['oct_stickers_status'] = $this->request->post['oct_stickers_status'];
		} else {
			$data['oct_stickers_status'] = $this->config->get('oct_stickers_status');
		}

		if (isset($this->request->post['oct_stickers_cron_password'])) {
			$data['oct_stickers_cron_password'] = $this->request->post['oct_stickers_cron_password'];
		} else {
			$data['oct_stickers_cron_password'] = $this->config->get('oct_stickers_cron_password');
		}

		if (isset($data['oct_stickers_cron_password']) && !empty($data['oct_stickers_cron_password'])) {
            $site_link = (!empty($this->request->server['HTTPS']) && (($this->request->server['HTTPS'] === 'on') || ($this->request->server['HTTPS'] == 1))) ? HTTPS_CATALOG : HTTP_CATALOG;
            $data['cron_url'] = $site_link . "index.php?route=octemplates/stickers/cron_stickers&key=" . urlencode($data['oct_stickers_cron_password']);
        } else {
            $data['cron_url'] = '';
        }

        if (isset($this->request->post['oct_stickers_data'])) {
			$data['oct_stickers_data'] = $this->request->post['oct_stickers_data'];
		} else {
			$data['oct_stickers_data'] = $this->config->get('oct_stickers_data');
			
			if (!isset($data['oct_stickers_data']['stickers']['video'])) {
				$stickers_title = [];
				$results = $this->model_localisation_language->getLanguages();
				foreach ($results as $result) {
					$stickers_title[$result['language_id']] = '';
				}
				
				$data['oct_stickers_data']['stickers']['video'] = [
					'status' => 0,
					'text_color' => 'rgb(255, 255, 255)',
					'fon_color' => 'rgb(255, 0, 0)',
					'title' => $stickers_title,
					'sort' => 7,
					'auto' => 0,
					'image' => '',
				];
			}
			
			$auto_sticker_types = ['new', 'free_shipping', 'bestseller', 'popular', 'sold', 'ends', 'special', 'video', 'featured'];
			foreach ($auto_sticker_types as $sticker_type) {
				if (isset($data['oct_stickers_data']['stickers'][$sticker_type])) {
					$thumb = '';
					if (isset($data['oct_stickers_data']['stickers'][$sticker_type]['image']) && is_file(DIR_IMAGE . $data['oct_stickers_data']['stickers'][$sticker_type]['image'])) {
						$thumb = $this->model_tool_image->resize($data['oct_stickers_data']['stickers'][$sticker_type]['image'], 60, 60);
					} else {
						$thumb = $this->model_tool_image->resize('no_image.png', 60, 60);
					}
					$data['oct_stickers_data']['stickers'][$sticker_type]['thumb'] = $thumb;
				}
			}

			if (isset($data['oct_stickers_data']['customer']) && $data['oct_stickers_data']['customer']) {

				foreach ($data['oct_stickers_data']['customer'] as $key => $thumb_value) {

					if (!isset($thumb_value['image_width'])) {
						$thumb_value['image_width'] = '';
					}
					if (!isset($thumb_value['image_height'])) {
						$thumb_value['image_height'] = '';
					}
					if (!isset($thumb_value['image_only'])) {
						$thumb_value['image_only'] = 0;
					}

					$thumb = '';

					if (isset($thumb_value['image']) && is_file(DIR_IMAGE . $thumb_value['image'])) {
						$thumb = $this->model_tool_image->resize($thumb_value['image'], 60, 60);
					} else {
						$thumb = $this->model_tool_image->resize('no_image.png', 60, 60);
					}
					$thumb_value['thumb'] = $thumb;
					$data['oct_stickers_data']['customer'][$key] = $thumb_value;
				}
			}
		}

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('octemplates/stickers/oct_stickers_settings', $data));
	}

	public function install() {
		$this->load->language('octemplates/stickers/oct_stickers_settings');

        $this->load->model('setting/setting');
		$this->load->model('user/user_group');
		$this->load->model('octemplates/main/oct_settings');

        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'octemplates/module/oct_stickers');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'octemplates/module/oct_stickers');

		$this->load->model('localisation/language');

		$results = $this->model_localisation_language->getLanguages();

		$stickers_title = [];

        foreach ($results as $result) {
            $stickers_title[$result['language_id']] = '';
        }

		$oct_stickers_data = [
			'oct_stickers_status' => '0',
            'oct_stickers_data' => [
	            'stickers' => [
		            'new' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(79, 67, 227)',
						'title' => $stickers_title,
						'sort' => 1,
						'count' => 10,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'free_shipping' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(0, 0, 0)',
						'title' => $stickers_title,
						'sort' => 6,
						'count' => 1000, 
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'bestseller' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(235, 80, 20)',
						'title' => $stickers_title,
						'sort' => 2,
						'count' => 10,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'popular' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(53, 154, 238)',
						'title' => $stickers_title,
						'sort' => 3,
						'count' => 10,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'special' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(255, 0, 96)',
						'title' => $stickers_title,
						'sort' => 4,
						'auto' => 0,
						'persent' => 1,
						'view_title' => 1,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'sold' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(0, 0, 0)',
						'title' => $stickers_title,
						'sort' => 5,
						'count' => 0,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'ends' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(230, 12, 12)',
						'title' => $stickers_title,
						'sort' => 6,
						'count' => 5,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'video' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(255, 0, 0)',
						'title' => $stickers_title,
						'sort' => 7,
						'auto' => 0,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					],
					'featured' => [
						'status' => 0,
						'text_color' => 'rgb(255, 255, 255)',
						'fon_color' => 'rgb(150, 21, 170)',
						'title' => $stickers_title,
						'sort' => 8,
						'image' => '',
						'image_width' => '',
						'image_height' => '',
						'image_only' => 0,
					]
	            ],
				'customer' => []
            ]
		];

        $this->model_setting_setting->editSetting('oct_stickers', $oct_stickers_data);

		$this->generateCss($oct_stickers_data);

        $this->session->data['success'] = $this->language->get('text_success_install');

        $this->response->redirect($this->url->link('octemplates/stickers/oct_stickers_settings', 'user_token=' . $this->session->data['user_token'], true));
	}

	private function generateCss($data) {
		$css = '';

		if (isset($data['oct_stickers_status']) && $data['oct_stickers_status']) {
			if (isset($data['oct_stickers_data']['stickers'])) {
				foreach ($data['oct_stickers_data']['stickers'] as $key => $stickers) {
					if (isset($stickers['status']) && $stickers['status']) {
						$text_color = $stickers['text_color'] ? preg_replace('/[^a-zA-Z0-9#(),.\s%]/', '', $stickers['text_color']) : "#fff";
						$fon_color = $stickers['fon_color'] ? preg_replace('/[^a-zA-Z0-9#(),.\s%]/', '', $stickers['fon_color']) : "#000";
						$key_safe = preg_replace('/[^a-zA-Z0-9_-]/', '', $key);

						$css .= '.pr-module-sticker-stickers_'. $key_safe .' {color:'. $text_color .';background:'. $fon_color .';}';
					}
				}
			}

			if (isset($data['oct_stickers_data']['customer'])) {
				foreach ($data['oct_stickers_data']['customer'] as $key_customer => $customer) {
					if (isset($customer['status']) && $customer['status']) {
						$text_color = $customer['text_color'] ? preg_replace('/[^a-zA-Z0-9#(),.\s%]/', '', $customer['text_color']) : "#fff";
						$fon_color = $customer['fon_color'] ? preg_replace('/[^a-zA-Z0-9#(),.\s%]/', '', $customer['fon_color']) : "#000";
						$key_customer_safe = preg_replace('/[^a-zA-Z0-9_-]/', '', $key_customer);

						$css .= '.pr-module-sticker-stickers_'. $key_customer_safe .' {color:'. $text_color .';background:'. $fon_color .';}';
					}
				}
			}

			file_put_contents(DIR_CATALOG . 'view/theme/oct_promo/stylesheet/oct_stickers.css', $css);

			$cache_dir = DIR_CATALOG . '../min/cache/';
			if (is_dir($cache_dir)) {
				$this->delTree($cache_dir);
			}
		}
	}

	private function delTree($dir) {
		$files = array_diff(scandir($dir), ['.','..']);

		foreach ($files as $file) {
			(is_dir("$dir/$file")) ? $this->delTree("$dir/$file") : unlink("$dir/$file");
		}

		return rmdir($dir);
	}

	private function validate() {
		if (!$this->user->hasPermission('modify', 'octemplates/stickers/oct_stickers_settings')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

	private function validateDelete() {
		if (!$this->user->hasPermission('modify', 'octemplates/stickers/oct_stickers_settings')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
}
