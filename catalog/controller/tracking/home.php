<?php
class ControllerTrackinghome extends Controller {
	
	public function index() {
	
		$this->load->language('tracking/tracking');
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);
		
		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];
			unset($this->session->data['success']);
		} else {
			$data['success'] = '';
		} 

		
		$data['heading_title'] = '';
		$data['text_no_sections'] = $this->language->get('text_no_sections');
		$data['customer_group_id'] = $this->customer->getGroupId();
		
		$this->document->setTitle($this->language->get('mheading_title'));
		$data['add'] 						=  $this->url->link('tracking/apostoles');
		$data['recent'] 					=  $this->url->link('tracking/trackingsa');
		$data['paralaves_link'] 			=  $this->url->link('tracking/paralaves');
		if ($this->customer->getGroupId()==2)#odigoi
		{
			$data['paralaves_link'] 		=  $this->url->link('tracking/odigoi');
		}
		
		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}

		$data['ticket_name'] = (isset($ticket_name) && $ticket_name!="") ? $ticket_name : '';
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('tracking/home', $data));
	}
}
?>