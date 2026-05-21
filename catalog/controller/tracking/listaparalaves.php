<?php
class ControllerTrackingListaParalaves extends Controller {
	private $error = array();


	public function index() {
		if (!$this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/login','',true));
		}
		$this->load->language('tracking/trackingsa');

		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('tracking/trackingsa');

		$this->getList();
	}
	protected function getListItems() {
    $sql = "SELECT *
            FROM oc_track_details td
            LEFT JOIN oc_track_details_trans tdt ON tdt.track_id = td.track_id 
            WHERE tdt.customer_id_added = " . (int)$this->customer->getId() . "
            GROUP BY td.track_id 
            
		";
    
		$query = $this->db->query($sql);
    
		return $query->rows;
	}

	protected function getList() {
		
		
	
		$results = $this->getListItems();
	
		//var_dump($results);exit;
		foreach ($results as $result) {
			

			$data['scanned'][] = array(
				'track_id'      		=> $result['track_id'],
				'track_id_group'   		=> $result['track_id_group'],
				'track_status_id' 		=> $result['track_status_id'],
				'customer_id_to'		=> $result['customer_id_to'],
				'barcode_scan' 			=> $result['barcode_scan'],
				'no_api' 				=> $result['no_api'],
				'topshop_doctrn_id'    	=> $result['topshop_doctrn_id'],
				'aberon_wms_id'  		=> $result['aberon_wms_id'],
				'voucher_courier'    	=> $result['voucher_courier'],
				'date_added'    		=> date($this->language->get('datetime_format'), strtotime($result['date_added'])),
				'detail_trans_id'    	=> $result['detail_trans_id'],
				'barcode_scan'		 	=> $result['barcode_scan'],
				'customer_id_added' 	=> $result['customer_id_added'], //αυτος που σκαναρει
				'ip_address'  			=> $result['ip_address'],
			);
		}
		
		$data['header'] 	= $this->load->controller('common/header');
		//$data['column_left']= $this->load->controller('common/column_left');
		$data['footer'] 	= $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('tracking/listaparalaves', $data));
	}
		
	
}
?>