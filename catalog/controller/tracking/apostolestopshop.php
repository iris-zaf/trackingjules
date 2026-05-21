<?php

class ControllerTrackingApostolesTopshop extends Controller {
	private $error = array();

	public function index() {
		if (!$this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/login','',true));
		}
		$this->load->language('tracking/trackingsa');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/apostoles');

		$this->getList();
	}
	
	
	
	protected function getList() {
		
		
		$data['heading_title'] 			=	$this->language->get('Πίνακας Αποστολών Topshop');
		$this->document->setTitle($data['heading_title']);


		$data['trackings'] = array();
		/*array(15) {
    ["doctrn_id"]=>
    string(8) "80774367"
    ["wms_id"]=>
    string(1) "0"
    ["extrastring1"]=>
    string(0) ""
    ["ap_xwros_from"]=>
    string(1) "7"
    ["ap_xwros_from_descr"]=>
    string(14) "Αιγάλεω"
    ["ap_xwros_to"]=>
    string(2) "39"
    ["ap_xwros_to_descr"]=>
    string(10) "ΧΑΝΙΑ"
    ["branch_id_from"]=>
    string(1) "5"
    ["branch_id_from_descr"]=>
    string(14) "Αιγάλεω"
    ["branch_id_to"]=>
    string(2) "22"
    ["branch_id_to_descr"]=>
    string(10) "Χανιά"
    ["voucher_courier"]=>
    string(12) "013786865510"
    ["voucher_courier_code"]=>
    NULL
    ["voucher_courier_name"]=>
    NULL
    ["date_added"]=>
    string(19) "2025-11-24 12:17:36"
  }*/
		//var_dump($data['chart_filters']);exit;
		$results = $this->model_tracking_apostoles->getAllApostoles();
		foreach ($results as $result) 
		{
	
			$data['trackings'][] = array(
				'doctrn_id'      		=> $result['doctrn_id'],
				'wms_id'   				=> $result['wms_id'],
				'extrastring1' 			=> $result['extrastring1'],
				'ap_xwros_from'			=> $result['ap_xwros_from'],
				'ap_xwros_from_descr' 	=> $result['ap_xwros_from_descr'],
				'ap_xwros_to' 			=> $result['ap_xwros_to'],
				'ap_xwros_to_descr'    	=> $result['ap_xwros_to_descr'],
				'branch_id_from'  		=> $result['branch_id_from'],
				'branch_id_from_descr' 	=> $result['branch_id_from_descr'],
				'branch_id_to'    		=> $result['branch_id_to'],
				'branch_id_to_descr'    => $result['branch_id_to_descr'],
				'voucher_courier'  		=> $result['voucher_courier'],
				'voucher_courier_name'  => $result['voucher_courier_name'],
				'date_added'    		=> date($this->language->get('datetime_format'), strtotime($result['date_added'])),	
			);
		}
		
		
		if (isset($this->session->data['error_warning'])) {
			$data['error_warning'] = $this->session->data['error_warning'];

			unset($this->session->data['error_warning']);
		} else {
			$data['error_warning'] = '';
		}
		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];

			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		}
		

		#using for filter selected boxes
		$data['track_detail_statuses'] = $this->tracking->getTrackDetailsStatuses();
		$data['header'] 	= $this->load->controller('common/header');
		//$data['column_left']= $this->load->controller('common/column_left');
		$data['footer'] 	= $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/apostolestopshop_list', $data));
	}
	
}
