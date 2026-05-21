<?php
class ControllerTrackingBarcodeInfo extends Controller {
	private $error = array();

	public function index() {
		
		if (!$this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/login', '', true));
		}
		
		$this->load->language('tracking/tracking');				
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => 'Αρχική',
			'href' => $this->url->link('tracking/home', '', true)
		);
		
		$data['heading_title'] = 'Πληροφορίες Δελτίου';
		$this->document->setTitle('Πληροφορίες Δελτίου');
		
		if (isset($this->request->get['barcode_scan']) ) {
			
			$data['barcode_scan'] = $this->request->get['barcode_scan'];
			
		} elseif   (isset($this->request->post['barcode_scan']) ){
			$data['barcode_scan'] = $this->request->post['barcode_scan'];
		}else{
			$data['barcode_scan'] = '';
		}
		if (isset($this->request->get['barcode_scan']) && !empty($this->request->get['barcode_scan']))
		{
			
			$barcode_scan = $this->request->get['barcode_scan'];
			$data['action'] = $this->url->link('information/barcodeinfo&barcode_scan' . $barcode_scan, '', true);
		}
		if (($this->request->server['REQUEST_METHOD'] == 'POST') ) {
			
			$barcode_scan = $this->request->post['barcode_scan'];
		 
			$data['action'] = $this->url->link('information/barcodeinfo', '', true);
		}
		$data['action'] = $this->url->link('tracking/barcodeinfo', '', true);
		$data['inline_css'] = $this->document->getInlinecss();
		$this->load->model('tracking/trackingsa');
		$tracking_detail_info = $this->model_tracking_trackingsa->getTrackingDetailTransBarcodeScan($data['barcode_scan']);
		$data['tracking_detail_infos'] = array();
		foreach($tracking_detail_info  as $barcode_info) {
				$data['tracking_detail_infos'][] = array(
					'customer_added'  		=> $barcode_info['customer_added'],
					'track_status_name'  	=> $barcode_info['track_status_name'],
					'barcode_scan'  		=> $barcode_info['barcode_scan'],
					'detail_trans_id'  		=> $barcode_info['detail_trans_id'],
					'track_id'  			=> $barcode_info['track_id'],
					'track_id_group'  		=> $barcode_info['track_id_group'],
					'track_status_id'  		=> $barcode_info['track_status_id'],
					'customer_id_added'  	=> $barcode_info['customer_id_added'],
					'voucher_courier'  		=> $barcode_info['voucher_courier'],
					'customer_to'  			=> $barcode_info['customer_to'],
					'date_added'  			=> $barcode_info['date_added'],
					'ip_address'  			=> $barcode_info['ip_address'],
					
				);
			}
		$barcodeinfo_custom_css = " 
		.timeline {
			position: relative;
		}

		.timeline-item {
			position: relative;
			margin-bottom: 12px;
		}


		.timeline-item:first-child .timeline-marker::before {
			top: 12px;
		}
		.timeline-item:last-child .timeline-marker::before {
			bottom: 12px;
		}
		.timeline-dot {
			position: relative;     
			display: inline-block;
			width: 12px;
			height: 12px;
			border-radius: 50%;
			background-color: #0d6efd;
			margin-top: 4px;
			z-index: 2;             
		}
		";
		
		$data['barcodeinfo_custom_css'] = $barcodeinfo_custom_css;
		$this->document->addInlinecss($barcodeinfo_custom_css);
		//$data['track_id'] = $data['tracking_detail_infos']['track_id'];
		$data['track_id_group'] = isset($data['tracking_detail_infos'][0]['track_id_group']) ? $data['tracking_detail_infos'][0]['track_id_group'] : '';
		$data['track_id'] = isset($data['tracking_detail_infos'][0]['track_id']) ? $data['tracking_detail_infos'][0]['track_id'] : '';
		$data['barcode_scan'] = isset($data['tracking_detail_infos'][0]['barcode_scan']) ? $data['tracking_detail_infos'][0]['barcode_scan'] : '';
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');		
		$this->response->setOutput($this->load->view('tracking/barcodeinfo', $data));
	}
}
?>