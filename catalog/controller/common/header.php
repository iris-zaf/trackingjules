<?php
class ControllerCommonHeader extends Controller {
	public function index() {
		// Analytics
		$this->load->model('setting/extension');

		$data['analytics'] = array();

		$analytics = $this->model_setting_extension->getExtensions('analytics');

		foreach ($analytics as $analytic) {
			if ($this->config->get('analytics_' . $analytic['code'] . '_status')) {
				$data['analytics'][] = $this->load->controller('extension/analytics/' . $analytic['code'], $this->config->get('analytics_' . $analytic['code'] . '_status'));
			}
		}

		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}

		if (is_file(DIR_IMAGE . $this->config->get('config_icon'))) {
			$this->document->addLink($server . 'image/' . $this->config->get('config_icon'), 'icon');
		}

		$data['title'] = $this->document->getTitle();
		$data['customer_id'] = $this->customer->getId();
		//var_dump($data['customer_id']);exit;
		$data['base'] = $server;
		$data['description'] = $this->document->getDescription();
		$data['keywords'] = $this->document->getKeywords();
		$data['links'] = $this->document->getLinks();
		$data['styles'] = $this->document->getStyles();
		$data['scripts'] = $this->document->getScripts('header');
		$data['lang'] = $this->language->get('code');
		$data['direction'] = $this->language->get('direction');

		$data['name'] = $this->config->get('config_name');

		if (is_file(DIR_IMAGE . $this->config->get('config_logo'))) {
			$data['logo'] = $server . 'image/' . $this->config->get('config_logo');
		} else {
			$data['logo'] = '';
		}

		$this->load->language('common/header');

		// Wishlist
		if ($this->customer->isLogged()) {
			$this->load->model('account/wishlist');

			$data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), $this->model_account_wishlist->getTotalWishlist());
		} else {
			$data['text_wishlist'] = sprintf($this->language->get('text_wishlist'), (isset($this->session->data['wishlist']) ? count($this->session->data['wishlist']) : 0));
		}
		
		$data['text_logged'] = sprintf($this->language->get('text_logged'), $this->url->link('account/account', '', true), $this->customer->getFirstName(), $this->url->link('account/logout', '', true));
		$data['home'] = $this->url->link('tracking/home', '', true);
		$data['wishlist'] = $this->url->link('account/wishlist', '', true);
		$data['logged'] = $this->customer->isLogged();
		$data['account'] = $this->url->link('account/account', '', true);
		$data['register'] = $this->url->link('account/register', '', true);
		$data['login'] = $this->url->link('account/login', '', true);
		$data['order'] = $this->url->link('account/order', '', true);
		$data['transaction'] = $this->url->link('account/transaction', '', true);
		$data['download'] = $this->url->link('account/download', '', true);
		$data['logout'] = $this->url->link('account/logout', '', true);
		$data['tracklist'] = $this->url->link('tracking/trackingsa', '', true);
		$data['paralavi'] = $this->url->link('tracking/paralaves', '', true);
		$data['shopping_cart'] = $this->url->link('checkout/cart');
		$data['checkout'] = $this->url->link('checkout/checkout', '', true);
		$data['contact'] = $this->url->link('information/contact');
		$data['telephone'] = $this->config->get('config_telephone');
		$data['language'] = $this->load->controller('common/language');
		$data['currency'] = $this->load->controller('common/currency');
		$data['search'] = $this->load->controller('common/search');
		$data['cart'] = $this->load->controller('common/cart');
		if ($this->customer->isLogged()) {
			$data['customer_name'] = $this->customer->getFirstName(); 
			$data['customer_email'] = $this->customer->getEmail();
		} else {
			$data['customer_name'] = '';
			$data['customer_email'] = '';
		}
		if ($this->customer->isLogged() && $this->customer->getGroupId() == 6) {
			$customer_id = (int)$this->customer->getId();

			$data['admin_customer_list'] = HTTPS_SERVER . 'admin/index.php?route=customer/customer&user_id=' . $customer_id;
		} else {
			$data['admin_customer_list'] = '';
		}
		$data['customer_group_id'] 	= $this->customer->getGroupId();
		$data['barcode_info']		= $this->url->link('tracking/barcodeinfo', '', true);
		$data['reports']			= $this->url->link('tracking/reports', '', true);
		$data['trackemticket'] 		=  $this->url->link('tracking/track', '', true);
		$data['gl']					= $this->url->link('tracking/trackingsa/check_api_metaforea&metaforeas_id=4', '', true);
		$data['geniki']				= $this->url->link('tracking/trackingsa/check_api_metaforea&metaforeas_id=3', '', true);
		$data['couriercenter']		= $this->url->link('tracking/trackingsa/check_api_metaforea&metaforeas_id=5', '', true);
		$data['apostolestopshop']	= $this->url->link('tracking/apostolestopshop', '', true);
		$data['trackemticketadd'] 	=  $this->url->link('tracking/apostoles', '', true);
		$data['track_error'] 		= HTTPS_SERVER . 'cli/change_track_notsent.php';
		$data['track_empty_customer_to'] 		= HTTPS_SERVER . 'cli/fix_empty_customer_to.php';
		$data['trackemmyticket'] 	=  $this->url->link('tracking/mytrackticket', '', true);				
		$data['revertstatus'] 		=  $this->url->link('tracking/revertstatus', '', true);				
		$data['menu'] 				= $this->load->controller('common/menu');
		return $this->load->view('common/header', $data);
	}
}
