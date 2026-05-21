<?php
ini_set('memory_limit', '-1');
require_once(DIR_SYSTEM . 'dompdf/autoload.inc.php');
// reference the Dompdf namespace
use Dompdf\Dompdf;

class ControllerTrackingApostoles extends Controller {
	private $error = array();
	 
	public function index() {
		
		//var_dump($relative_path,$complete_path,$complete_path,$_SERVER['REQUEST_URI'],$this->request->get['route']);
		$data['id_css_markup'] = str_replace('/','-',$this->request->get['route']);
		$this->load->language('tracking/tracking');				
		
		
		$data['customer_group_id'] = (int)$this->customer->getGroupId();
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		
		if (!$this->customer->isLogged()) {
		//	$this->session->data['redirect'] = $this->url->link('tracking/track/add', '', true);
			$this->response->redirect($this->url->link('account/login', '', true));
		}
		$data['customer_from'] = trim($this->customer->getFirstName() . ' ' . $this->customer->getLastName());
		

		$this->load->language('tracking/tracking');		
		
		$this->load->model('tracking/apostoles');
		$logged_email = $this->customer->getEmail();
		$this->load->language('tracking/tracking');
		//var_dump($this->request->post);exit;
		if ($this->request->server['REQUEST_METHOD'] == 'POST' && $this->validate()) 
		{
			
			if(isset($this->request->get['track_id_group'] ) && !empty($this->request->get['track_id_group'])){
				//var_dump($this->request->post);exit;
				$track_id_group = $this->model_tracking_apostoles->updateApostoliTemp($this->request->post,$this->request->get['track_id_group']);
			}else{
		
				$track_id_group = $this->model_tracking_apostoles->addApostoliTemp($this->request->post);
			}
			$this->session->data['success'] = $this->language->get('text_success');
			if ($this->customer->isLogged()) 
			{
				$this->response->redirect($this->url->link('tracking/trackingsa/deltio','track_id_group='.$track_id_group,true));
			} else {
				$this->response->redirect($this->url->link('account/login', '', true));
			}
		}
		
		$data['breadcrumbs'] = array();
		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);
		
		$data['breadcrumbs'][] = array(
			'text' => 'Δημιουργία Αποστολής',
			'href' => $this->url->link('tracking/apostoles', '', true)
		);
		$data['customers_to'] = $this->model_tracking_apostoles->getCustomersForDropdown($data);
		$data['entry_date_added'] = $this->language->get('entry_date_added');
		$data['entry_doctrnid'] = $this->language->get('entry_doctrnid');
		$data['entry_voucher_id'] = $this->language->get('entry_voucher_id');
		$data['button_continue'] = $this->language->get('button_continue');
		$data['entry_customer_from'] = $this->language->get('entry_customer_from');
		
		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}
		if (isset($this->error['customer_from'])) {
			$data['error_customer_from'] = $this->error['customer_from'];
		} else {
			$data['error_customer_from'] = '';
		}
		
		if (isset($this->error['topshop_doctrnids'])) {
			$data['error_topshop_doctrnids'] = $this->error['topshop_doctrnids'];
			} else {
			$data['error_topshop_doctrnids'] = array();
		}
		if (isset($this->error['metaforeas_id'])) {
			$data['error_metaforeas_id'] = $this->error['metaforeas_id'];
			} else {
			$data['error_metaforeas_id'] = '';
		}
		if (isset($this->error['sxolia'])) {
			$data['error_sxolia'] = $this->error['sxolia'];
			} else {
			$data['error_sxolia'] = '';
		}
		if (isset($this->error['digital_signature'])) {
			$data['error_digital_signature'] = $this->error['digital_signature'];
			} else {
			$data['error_digital_signature'] = '';
		}
		
		if (isset($this->error['customer_id_to'])) {
			$data['error_customer_id_to'] = $this->error['customer_id_to'];
			} else {
			$data['error_customer_id_to'] = '';
		}
		$this->load->model('tracking/apostoles');

		$data['metaforeas'] = $this->model_tracking_apostoles->getMetaforeas();
		if(isset($this->request->get['track_id_group'] ) && !empty($this->request->get['track_id_group'])){
			
			$data['action'] = $this->url->link('tracking/apostoles', 'track_id_group='.$this->request->get['track_id_group'], true);
		}else{
			$data['action'] = $this->url->link('tracking/apostoles', '', true);
		}
		$tracking_info = array();
		# Για edit
		//var_dump($this->request->server['REQUEST_METHOD']);exit;
		if (isset($this->request->get['track_id_group']) ) {
		
			$this->load->model('tracking/trackingsa');
			$track_id_group = $this->request->get['track_id_group'];
			$data['track_id_group'] = $this->request->get['track_id_group'];
			$tracking_info = $this->model_tracking_trackingsa->getTrackingFullInfo($track_id_group);
			//var_dump('edw',$tracking_info);exit;
		}
	
		if (isset($this->request->post['voucher_courier'])) {
			$data['voucher_courier'] = $this->request->post['voucher_courier'];
		} elseif ($tracking_info) {
			$data['voucher_courier'] = $tracking_info['details'][0]['voucher_courier'];
		}else {
			$data['voucher_courier'] = '';
		}
		//var_dump($tracking_info['details'][0]['topshop_pl1']);exit;
		if (isset($this->request->post['topshop_doctrnids'])) {
			$topshop_doctrnids = $this->request->post['topshop_doctrnids'];
		} elseif ($tracking_info) {
			
			$topshop_doctrnids = array(); 
			foreach ($tracking_info['details'] as $index=>$value) 
			{
				//var_dump('edw',$value);exit;
				if($value['no_api'] == 3 && !empty($value['packlist_of_pl1']) && !empty($value['topshop_pl1']) && empty($value['topshop_doctrn_id']))
				{
					$topshop_doctrnids[]= $value['topshop_pl1'];
					
				}else{
					$topshop_doctrnids[]= $value['topshop_doctrn_id'];
				}
			}
			$topshop_doctrnids = array_unique($topshop_doctrnids);
		}else{
			$topshop_doctrnids = array(); 
		}
		//var_dump('list topshop_doctrnids', $topshop_doctrnids);exit;
		
		if (isset($this->request->post['customer_id_to'])) {
			$customer_id_to_values = $this->request->post['customer_id_to'];
		}elseif ($tracking_info) {
			$customer_id_to_values = array(); 
			foreach ($tracking_info['details'] as $index=>$value) 
			{
				$customer_id_to_values[]= $value['customer_id_to'];
			}
		}else {
			$customer_id_to_values = array(); 
		}
		
		if (isset($this->request->post['voucher_courier'])) {
			$voucher_courier_values = $this->request->post['voucher_courier'];
		}elseif ($tracking_info) {
			$voucher_courier_values = array(); 
			foreach ($tracking_info['details'] as $index=>$value) 
			{
				$voucher_courier_values[]= $value['voucher_courier'];
			}
		}else {
			$voucher_courier_values = array(); 
		}
		
		if (isset($this->request->post['packlist_of_pl1'])) {
			$packlist_of_pl1_values = $this->request->post['packlist_of_pl1'];
		}elseif ($tracking_info) {
			$packlist_of_pl1_values = array(); 
			foreach ($tracking_info['details'] as $index=>$value) 
			{
				$packlist_of_pl1_values[]= $value['packlist_of_pl1'];
			}
		}else {
			$packlist_of_pl1_values = array(); 
		}
		
		if (isset($this->request->post['no_api'])) {
			$no_api_values = $this->request->post['no_api'];
		}elseif ($tracking_info) {
			$no_api_values = array(); 
			
			foreach ($tracking_info['details'] as $index=>$value) 
			{
				
				$no_api_values[]= $value['no_api'];
			}
		}else {
			$no_api_values = array(); 
		}
		
		
		//var_dump($topshop_doctrnids,	$customer_id_to_values);
		$data['topshop_apostoles'] = array();
		#ftianxw neo array gia na to xrisimopoisw gia na ferw tis grammes
		//var_dump('aaaa',$topshop_doctrnids);exit;
		//var_dump('tracking_info',$tracking_info);exit;
		if ($topshop_doctrnids && $customer_id_to_values)
		{
			
			//$topshop_doctrnids = array();
			//var_dump($topshop_doctrnids);exit;
			foreach ($topshop_doctrnids as $index=>$topshop_doctrnid) 
			{
				if (!isset($customer_id_to_values[$index]))
				{
					unset($index);
					continue;
				}
				if ($topshop_doctrnids[$index] && $customer_id_to_values[$index] )
				{
					//var_dump($topshop_doctrnids[$index]);
					$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($topshop_doctrnids[$index]);
					
					
					$aberon_barcode = false;
					if (isset($apostoli_deltio["extrastring1"][0]) && $apostoli_deltio["extrastring1"][0] === '0') {
						$aberon_barcode = true;
					}
					if ($aberon_barcode==true)
					{
						$topshop_doctrnids[$index] = $apostoli_deltio["extrastring1"];
					}
					if (strpos($apostoli_deltio["voucher_courier"], 'HB-') !== false )
					{
						$apostoli_deltio['doctrn_id']= 'HB-'.$apostoli_deltio['wms_id'];
						$topshop_doctrnids[$index] = $apostoli_deltio['doctrn_id'];
					}
					//var_dump('final',$apostoli_deltio);exit;
					$data['topshop_apostoles'][] = array(
									'topshop_doctrnid' 		=> $topshop_doctrnids[$index],
									'customer_id_to' 		=> $customer_id_to_values[$index],
									'voucher_courier' 		=> $voucher_courier_values[$index],
									'packlist_of_pl1' 		=> $packlist_of_pl1_values[$index],
									'deltio' 				=> $apostoli_deltio,
									'no_api' 				=> (isset($no_api_values[$index]) ? $no_api_values[$index] : null),
							);
				}
			
			}
		}
		
		//var_dump( $data['topshop_apostoles']);
		$unique = array_values(array_intersect_key(
						$data['topshop_apostoles'],
						array_unique(array_map('json_encode', $data['topshop_apostoles']))
					));
		//var_dump( $unique );
		$data['topshop_apostoles'] = $unique;

		if (isset($this->request->post['customer_id_from'])) {
			$data['customer_id_from'] = $this->request->post['customer_id_from'];
		} elseif ($tracking_info) {
			$data['customer_id_from'] = $tracking_info['master']['customer_id_from'];
		} else {
			$data['customer_id_from'] = $this->customer->getId();
		}
	
		
		//var_dump($data['customer_id_to_values']);exit;
		if (isset($this->request->post['metaforeas_id'])) {
			$data['metaforeas_id'] = $this->request->post['metaforeas_id'];
		} elseif ($tracking_info) {
			$data['metaforeas_id'] = $tracking_info['master']['metaforeas_id'];
		}else {
			$data['metaforeas_id'] = 0;
		}
		

		if (isset($this->request->post['sxolia'])) {
			$data['sxolia'] = $this->request->post['sxolia'];
		}elseif ($tracking_info) {
			$data['sxolia'] = $tracking_info['master']['sxolia'];
		}else {
			$data['sxolia'] = '';
		}
		
		if (isset($this->request->post['ypeuthinos_name'])) {
			$data['ypeuthinos_name'] = $this->request->post['ypeuthinos_name'];
		}elseif ($tracking_info) {
			$data['ypeuthinos_name'] = $tracking_info['master']['ypeuthinos_name'];
		}else {
			$data['ypeuthinos_name'] = '';
		}


		if (isset($this->request->post['digital_signature'])) {
			$data['digital_signature'] = $this->request->post['digital_signature'];
		} elseif ($tracking_info) {
			$data['digital_signature'] = $tracking_info['master']['digital_signature'];
		}else {
			$data['digital_signature'] = '';
		}
		
		if (isset($this->request->post['metaforeas_voucher'])) {
			$data['metaforeas_voucher'] = $this->request->post['metaforeas_voucher'];
		}elseif ($tracking_info) {
			$data['metaforeas_voucher'] = $tracking_info['master']['metaforeas_voucher'];
		}else{
			$data['metaforeas_voucher'] = '';		
		}
		
	
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');

		$this->response->setOutput($this->load->view('tracking/apostoles', $data));
		
	}
	
	

	public function oristikopoisi() {
		$this->load->model('tracking/apostoles');
		
		
		$this->model_tracking_apostoles->oristikopoisi_apostolis($this->request->get['track_id_group']);
		
		echo 'success';
		exit;
		
		
	}

	
	private function isLocalhost() {
	

		$ip = $_SERVER['REMOTE_ADDR'];
    
		//if localhost , if starts with 192.168. or 10.
		return in_array($ip, ['127.0.0.1', '::1']) || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0;
	}
	
	public function getCustomerByDoctrnId() {
	
		$this->load->model('tracking/apostoles');
		$json = array();
		$telikos_apodektis_apostolis = 0;
		$doctrn_id = isset($this->request->post['topshop_doctrn_id']) ? trim($this->request->post['topshop_doctrn_id']) : '';
		$topshop_courier_id = isset($this->request->post['topshop_courier_id']) ? trim($this->request->post['topshop_courier_id']) : '';
		
		$aberon_barcode = false;
		if (isset($doctrn_id[0]) && $doctrn_id[0] === '0') {
			//echo "Ξεκινάει από μηδέν!";exit;
			$aberon_barcode = true;
		}
		
		if ($doctrn_id === '') {
			$json['error'] = 'Συμπληρώστε ένα Δελτίο-Barcode.';
		} else {
			// Check if already in track_details
			$existing = $this->tracking->getTrackDetail($doctrn_id); // panta i teleutaia
			//var_dump($existing);exit;

			if (!empty($existing['track_status_id'])) 
			{
				if (($existing['no_api']=='1' || $existing['no_api']=='2' || $existing['no_api']=='0' ) || strpos($existing["voucher_courier"], 'TR-') !== false )
				{
					if ($existing['no_api']=='2' && strpos($existing["voucher_courier"], 'HB-') !== false )
					{
						$check = $this->db->query("SELECT count(*) as total FROM oc_track_master WHERE track_id_group='".$existing['track_id_group']."' and track_group_status_id >= 10")->row;
						if (isset($check['total']) && !empty($check['total']) && $check['total'] > 1)
						{
							$json['error'] = 'Ο κωδικός "' . $doctrn_id . '" είναι ήδη στον πίνακα Detail με Master Group .HB-'.$existing['track_id_group'].' και δεν μπορεί να γίνει αποστολή.';
						}
						else
						{
							#SUPER HUB
							//var_dump( $existing);exit;
							#SPATA HUB
							/*$branch_id_from = $this->db->query("SELECT topshop_store_id,TRIM(CONCAT(firstname, ' ', lastname)) AS customer_name_from , t.xwros_id as xwris_id_from,t.xwros_name as xwros_name_from FROM oc_customer c
							INNER JOIN oc_track_xwroi t ON t.katastima_id=c.topshop_store_id and is_main=1 WHERE customer_id='".$existing['customer_id_from']."'")->row;
							*/
							//ΘΕΩΡΟΥΜΕ ΠΑΝΤΑ ΤΟ HUB ΑΠΟ GIA TA SUPERHB- GIATI TO HB EXEI POLLOUS APO
							$apostoli_deltio['customer_id_from'] 	= 2;
							$apostoli_deltio['customer_name_from'] 	=  $existing["customer_from_name"];
							$apostoli_deltio['branch_id_from'] 		=  2;
							$apostoli_deltio['branch_id_from_descr'] = $existing["customer_from_name"];
							$apostoli_deltio['ap_xwros_from'] 		=  51;
							$apostoli_deltio['ap_xwros_from_descr']	=  'HUB ';
							$apostoli_deltio['extrastring1']		=  'HB-'.$existing['track_id_group'];
							
							$apostoli_deltio['email_from'] 			=  '';
							
							$apostoli_deltio['customer_id_to'] 		=  $existing['customer_id_to'];
							$apostoli_deltio['customer_name_to'] 	=  $existing['customer_to_name'];
							$apostoli_deltio['email_to'] 			=  '';
							
							$branch_id_to = $this->db->query("SELECT topshop_store_id,TRIM(CONCAT(firstname, ' ', lastname)) AS customer_name_to, t.xwros_id as xwris_id_to,t.xwros_name as xwros_name_to FROM oc_customer c
							INNER JOIN oc_track_xwroi t ON t.katastima_id=c.topshop_store_id and is_main=1 WHERE customer_id='".$existing['customer_id_to']."'")->row;
							
							$apostoli_deltio['branch_id_to'] 		=  $branch_id_to['topshop_store_id'];
							$apostoli_deltio['branch_id_to_descr'] 	=  $branch_id_to['customer_name_to'];
							$apostoli_deltio['ap_xwros_to'] 		=  $branch_id_to['xwris_id_to'];
							$apostoli_deltio['ap_xwros_to_descr']	=  $branch_id_to['xwros_name_to'];

							$apostoli_deltio['doctrn_id']			=  $existing['track_id_group'];
							$apostoli_deltio['wms_id']				=  $existing['track_id_group'];
							$apostoli_deltio['packlist_of_pl1']		=  $existing['packlist_of_pl1'];
							$apostoli_deltio['voucher_courier']		= 	'HB-'.$existing['track_id_group'];
							$apostoli_deltio['voucher_courier_code']=  	'HB-'.$existing['track_id_group'];
							$apostoli_deltio['voucher_courier_name']=  	'zakcret-hub';
				
							$apostoli_deltio['date_added']	=   $existing['date_added'];

							$telikos_apodektis_apostolis = $existing['customer_id_to'];
							#SUPER HUB
							$this->db->query("REPLACE INTO oc_track_topshop_apostoles SET 
								doctrn_id 			= '" . $apostoli_deltio['doctrn_id']. "', 
								wms_id 				= '" . $apostoli_deltio['wms_id']. "', 
								extrastring1 		= '" . $this->db->escape($apostoli_deltio['extrastring1']). "', 
								ap_xwros_from 		= '" . $this->db->escape( $apostoli_deltio['ap_xwros_from'] ). "',
								ap_xwros_from_descr = '" . $apostoli_deltio['customer_name_from']. "', 
								ap_xwros_to 		= '" . $apostoli_deltio['ap_xwros_to']. "', 
								ap_xwros_to_descr 	= '" . $this->db->escape( $apostoli_deltio['ap_xwros_to_descr']). "', 
								
								branch_id_from 		= '" . $apostoli_deltio['customer_id_from'] . "',
								branch_id_from_descr = '" . $this->db->escape($apostoli_deltio['customer_name_from']). "', 
								branch_id_to 		= '" . (int)$apostoli_deltio['branch_id_to']. "', 
								branch_id_to_descr 	= '" . $this->db->escape($apostoli_deltio['branch_id_to_descr']). "', 
								voucher_courier_code = '" . $apostoli_deltio['voucher_courier']. "', 
								voucher_courier_name = '". $apostoli_deltio['voucher_courier_name']."',
								voucher_courier 	= '" . $this->db->escape($apostoli_deltio['voucher_courier']). "', 
								packlist_of_pl1 	= '" . $this->db->escape($apostoli_deltio['packlist_of_pl1']). "', 
								date_added 	= NOW() ");
								
						}
							
					}else{
						$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($doctrn_id);
						//var_dump(apostoli_deltio,$apostoli_deltio);exit;
						if (empty($apostoli_deltio))
						{
							$json['error'] = '<strong>Μήνυμα Λάθους</strong> : Δεν υπάρχει ο τελικός πελάτης';
						}else{
						//var_dump($this->customer->getGroupId());exit;
							if($this->customer->getGroupId() != 4 ){
								$json['error'] = 'Ο κωδικός "' . $doctrn_id . '" είναι ήδη στον πίνακα Detail με Group '.$existing['track_id_group'].' και δεν μπορεί να γίνει αποστολή.';
							}else{
								$telikos_apodektis_apostolis = $apostoli_deltio['customer_id_to'];
							}
						}
						
					}
				}else{
					$json['error'] = 'Ο κωδικός "' . $doctrn_id . '" είναι ήδη στον πίνακα Detail και δεν μπορεί να γίνει αποστολή.';
				}
			} else {
				// Get customer from topshop_apostoles
				$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($doctrn_id);
				
				/*$mega_hub_voucher = $this->db->query("SELECT * FROM oc_track_details td
													LEFT JOIN oc_track_topshop_apostoles tta ON tta.doctrn_id=td.barcode_scan
													LEFT JOIN oc_track_xwroi tx ON tx.xwros_id = tta.branch_id_to
													WHERE	 td.voucher_courier= '".$doctrn_id."' LIMIT 1 
												")->row;
												& $mega_hub_voucher['no_api'] != 2*/
				//var_dump('1',$apostoli_deltio);exit;
				//var_dump($apostoli_deltio);exit;
				if (empty($apostoli_deltio)  )
				{
					$is_localhost = $this->isLocalhost();
				
					if ($is_localhost) {
						if (POST_GL==0)
						{
							$url = 'http://192.168.8.7/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
						}else{
							$url = 'http://192.168.8.7/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
						}
					} else {
						if (POST_GL==0)
						{
							//$url = 'http://79.129.14.205/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
							$url = 'http://hq.zakcret.gr/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
						}else{
							//$url = 'http://79.129.14.205/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
							$url = 'http://hq.zakcret.gr/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
						}
					}
					/*1	Καταστήματα
					2	Οδηγοί Zakcret
					3	Αποθήκη Α - Γραφεία
					4	Αποθήκη Β - HUB
					5	Αποθήκη Γ - Κεντρική*/
					if ($this->customer->getGroupId()==5)
					{
						if ($this->customer->getId()==47 && $aberon_barcode==false)
						{
							//http://192.168.8.7/topshop.api/requests/getDeltioNew.php?id=2789116993&eshop_prepaid=2243082&dev=1
							$eshop = $this->db->query("select * FROM oc_track_eshop_orders where order_crc_id='".$doctrn_id."'")->row;
							//echo "select * FROM oc_track_eshop_orders where order_crc_id='".$doctrn_id."' AND date_added > (NOW() - INTERVAL 30 DAY)";exit;
							
							if (isset($eshop['order_id']) && !empty($eshop['order_id']) )
							{
								$url .= '&eshop_prepaid='.$eshop['order_id'];
								$url .= '&wms=1';
								//var_dump($url);exit;
								//$url .= '&eshop_prepaid=2243082&site=zakcret.gr';
							}
						}else{
							$url .= '&wms=1';
						}
					}
					
					$response_topshop = $this->tracking->callApi($url);
					//var_dump('mesa',$response_topshop['http_code'],$url);exit;
					//var_dump($url,$response_topshop);exit;
					
					if ($response_topshop['http_code']==200)
					{
				
						if ($response_topshop['data']['doccode']=='ΠΛ1' && (int)$response_topshop['data']['doccode_status']==1)
						{
							$json['error'] = 'To δελτίο ΠΛ1 δεν έχει μετασχηματιστεί';
						}elseif ($response_topshop['data']['doccode']=='ΠΑΚ' && $response_topshop['data']['packlist_of_pl1'] > 0)
						{
							$doctrn_id = (int)$response_topshop['data']['packlist_of_pl1'];
							if ($is_localhost) {
								if (POST_GL==0)
								{
									$url = 'http://192.168.8.7/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
								}else{
									$url = 'http://192.168.8.7/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
								}
							} else {
								if (POST_GL==0)
								{
									//$url = 'http://79.129.14.205/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
									$url = 'http://hq.zakcret.gr/topshop.api/requests/getDeltio.php?id=' . $doctrn_id;
								}else{
									//$url = 'http://79.129.14.205/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
									$url = 'http://hq.zakcret.gr/topshop.api/requests/getDeltioNew.php?id=' . $doctrn_id;
								}
							}
							$response_topshop = $this->tracking->callApi($url);
							if ($response_topshop['http_code'] == 200 )
							{
								if ( $aberon_barcode == true )
								{
									$response_topshop['data']['extrastring1'] = $doctrn_id;
								}
								$this->db->query("INSERT INTO oc_track_topshop_apostoles SET 
								doctrn_id 			= '" . $response_topshop['data']['doctrn_id']. "', 
								wms_id 				= '" . $response_topshop['data']['wms_id']. "', 
								extrastring1 		= '" . $this->db->escape($response_topshop['data']['extrastring1']). "', 
								
								ap_xwros_from 		= '" . (int)$response_topshop['data']['ap_xwros_from']. "',
								ap_xwros_from_descr = '" . $this->db->escape($response_topshop['data']['ap_xwros_from_descr']). "', 
								ap_xwros_to 		= '" . (int)$response_topshop['data']['ap_xwros_to']. "', 
								ap_xwros_to_descr 	= '" . $this->db->escape($response_topshop['data']['ap_xwros_to_descr']). "', 
								
								branch_id_from 		= '" . (int)$response_topshop['data']['branch_id_from']. "',
								branch_id_from_descr = '" . $this->db->escape($response_topshop['data']['branch_id_from_descr']). "', 
								branch_id_to 		= '" . (int)$response_topshop['data']['branch_id_to']. "', 
								voucher_courier_code = '" . $response_topshop['data']['voucher_courier_code']. "', 
								branch_id_to_descr 	= '" . $this->db->escape($response_topshop['data']['branch_id_to_descr']). "', 
								voucher_courier_name = '" . $this->db->escape($response_topshop['data']['voucher_courier_name']). "', 
								voucher_courier 	= '" . $this->db->escape($response_topshop['data']['voucher_courier']). "', 
								packlist_of_pl1 	= '" . $this->db->escape($response_topshop['data']['packlist_of_pl1']). "', 
								date_added 	= NOW() ");
							
								//$insert = $this->db->getLastId();
								$insert = false;
								if ($this->db->countAffected())
								{
									$insert = true;
									$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($doctrn_id);
									$metaforeas_id =0;
									if(!empty($apostoli_deltio['voucher_courier_code'])){
									
										$metaforeas = $this->model_tracking_apostoles->getMetaforeasByCourierCode($apostoli_deltio['voucher_courier_code']);
										//var_dump($metaforeas);exit;
									
										if ($apostoli_deltio['voucher_courier_code'] == 11) {
											$metaforeas = 3;//geniki
										}elseif ($apostoli_deltio['voucher_courier_code'] == 18){
											$metaforeas = 5;//courier center
										}
									}
									if ( $apostoli_deltio['customer_id_from'] != $this->customer->getId() )
									{
										$json['error'] = sprintf('2.Ο πελάτης που αποστέλλει με branch id %s %s ειναι διαφορετικός από τον πελάτη που είσαι συνδεδεμένος με branch id %s %s',$apostoli_deltio['branch_id_from'],$apostoli_deltio['customer_name_from'],$this->customer->getId(),$this->customer->getFirstName().' '.$this->customer->getLastname());
										
									}
									if ( empty($apostoli_deltio['customer_id_to']) )
									{
										$json['error'] = '2.Δεν βρέθηκε ο τελικός αποδέκτης της αποστολής.';
									}else{
										$telikos_apodektis_apostolis = $apostoli_deltio['customer_id_to'];
										
									}
									
								}else{
									$json['error'] = '1.Ο κωδικός "' . $doctrn_id . '" δεν γράφτηκε στον πινακα oc_track_topshop_apostoles.';
								}
								
							}
						}else{
							if (!empty($response_topshop['data']['voucher_courier']))
							{
								$chars = '<!@#$%^&*()>'; // Η λίστα με τους χαρακτήρες σου

								// 1. Βρες αν υπάρχει κάποιος από αυτούς τους χαρακτήρες
								$found = strpbrk($response_topshop['data']['voucher_courier'], $chars);

								if ($found !== false) {
									// 2. Αν βρέθηκε, πάρε τον πρώτο χαρακτήρα που εντοπίστηκε
									$first_char = $found[0]; 
									// 3. Κάνε strtok με αυτόν τον συγκεκριμένο χαρακτήρα
									$result = strtok($response_topshop['data']['voucher_courier'], $first_char);
									$response_topshop['data']['voucher_courier'] = $result;
								}
							}
							if ($aberon_barcode==true)
							{
								$response_topshop['data']['extrastring1'] = $doctrn_id;
							}
							$this->db->query("REPLACE INTO oc_track_topshop_apostoles SET 
								doctrn_id 			= '" . $response_topshop['data']['doctrn_id']. "', 
								wms_id 				= '" . $response_topshop['data']['wms_id']. "', 
								extrastring1 		= '" . $this->db->escape($response_topshop['data']['extrastring1']). "', 
								
								ap_xwros_from 		= '" . (int)$response_topshop['data']['ap_xwros_from']. "',
								ap_xwros_from_descr = '" . $this->db->escape($response_topshop['data']['ap_xwros_from_descr']). "', 
								ap_xwros_to 		= '" . (int)$response_topshop['data']['ap_xwros_to']. "', 
								ap_xwros_to_descr 	= '" . $this->db->escape($response_topshop['data']['ap_xwros_to_descr']). "', 
								
								branch_id_from 		= '" . (int)$response_topshop['data']['branch_id_from']. "',
								branch_id_from_descr = '" . $this->db->escape($response_topshop['data']['branch_id_from_descr']). "', 
								branch_id_to 		= '" . (int)$response_topshop['data']['branch_id_to']. "', 
								voucher_courier_code = '" . $response_topshop['data']['voucher_courier_code']. "', 
								branch_id_to_descr 	= '" . $this->db->escape($response_topshop['data']['branch_id_to_descr']). "', 
								voucher_courier_name = '" . $this->db->escape($response_topshop['data']['voucher_courier_name']). "', 
								voucher_courier 	= '" . $this->db->escape($response_topshop['data']['voucher_courier']). "', 
								packlist_of_pl1 	= '" . $this->db->escape($response_topshop['data']['packlist_of_pl1']). "', 
								date_added 	= NOW() ");
							
							//$insert = $this->db->getLastId();
							$insert = false;
							if ($this->db->countAffected())
							{
								$insert = true;
								$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($doctrn_id);
								$metaforeas_id =0;
								if(!empty($apostoli_deltio['voucher_courier_code'])){
								
									$metaforeas = $this->model_tracking_apostoles->getMetaforeasByCourierCode($apostoli_deltio['voucher_courier_code']);
									//var_dump($metaforeas);exit;
								
									if ($apostoli_deltio['voucher_courier_code'] == 11) {
										$metaforeas = 3;//geniki
									}elseif ($apostoli_deltio['voucher_courier_code'] == 18){
										$metaforeas = 5;//courier center
									}
								}
								if ( (!isset($apostoli_deltio) || !$this->customer->getId() ) && ($apostoli_deltio['customer_id_from'] != $this->customer->getId()) )
								{
									$json['error'] = sprintf('3.Ο πελάτης που αποστέλλει με branch id %s %s ειναι διαφορετικός από τον πελάτη που είσαι συνδεδεμένος με branch id %s %s',$apostoli_deltio['branch_id_from'],$apostoli_deltio['customer_name_from'],$this->customer->getId(),$this->customer->getFirstName().' '.$this->customer->getLastname());
									
								}
								if ( empty($apostoli_deltio['customer_id_to']) )
								{
									$json['error'] = '2.Δεν βρέθηκε ο τελικός αποδέκτης της αποστολής.';
								}else{
									$telikos_apodektis_apostolis = $apostoli_deltio['customer_id_to'];
									
								}
								
							}else{
								$json['error'] = '2.Ο κωδικός "' . $doctrn_id . '" δεν γράφτηκε στον πινακα oc_track_topshop_apostoles.';
							}
						}
					}
					
					
					if ($response_topshop['http_code']==404)
					{
						
						#ean einai katastima kai den exei brethei apo tin basi tou kentrikou
						#tote kaloume tin database tou katastimatos
						if ($this->customer->isKatastima()) // katastima
						{
						
							//$this->request->server['REMOTE_ADDR']
							$url .= '&br=BR'.str_pad($this->customer->isKatastima(), 2, '0', STR_PAD_LEFT).'&db='.$this->customer->topshop_store_dbname();
						}
						$response_from_katastima_topshop = $this->tracking->callApi($url);

						//var_dump($url,$response_topshop);exit;

						if ($response_from_katastima_topshop['http_code']==200)
						{
							if ($response_from_katastima_topshop['data']['doccode']=='ΠΛ1' && (int)$response_from_katastima_topshop['data']['doccode_status']==1)
							{
								$json['error'] = 'To δελτίο ΠΛ1 δεν έχει μετασχηματιστεί';
							}else{
								if (!empty($response_topshop['data']['voucher_courier']))
								{
									$chars = '<!@#$%^&*()>'; // Η λίστα με τους χαρακτήρες σου

									// 1. Βρες αν υπάρχει κάποιος από αυτούς τους χαρακτήρες
									$found = strpbrk($response_topshop['data']['voucher_courier'], $chars);

									if ($found !== false) {
										// 2. Αν βρέθηκε, πάρε τον πρώτο χαρακτήρα που εντοπίστηκε
										$first_char = $found[0]; 
										// 3. Κάνε strtok με αυτόν τον συγκεκριμένο χαρακτήρα
										$result = strtok($response_topshop['data']['voucher_courier'], $first_char);
										$response_topshop['data']['voucher_courier'] = $result;
									}
								}
								if ($aberon_barcode==true)
								{
									$response_topshop['data']['extrastring1'] = $doctrn_id;
								}
								$this->db->query("REPLACE INTO oc_track_topshop_apostoles SET 
								doctrn_id 			= '" . $response_from_katastima_topshop['data']['doctrn_id']. "', 
								wms_id 				= '" . $response_from_katastima_topshop['data']['wms_id']. "', 
								extrastring1 		= '" . $this->db->escape($response_from_katastima_topshop['data']['extrastring1']). "', 
								
								ap_xwros_from 		= '" . (int)$response_from_katastima_topshop['data']['ap_xwros_from']. "',
								ap_xwros_from_descr = '" . $this->db->escape($response_from_katastima_topshop['data']['ap_xwros_from_descr']). "', 
								ap_xwros_to 		= '" . (int)$response_from_katastima_topshop['data']['ap_xwros_to']. "', 
								ap_xwros_to_descr 	= '" . $this->db->escape($response_from_katastima_topshop['data']['ap_xwros_to_descr']). "', 
								
								branch_id_from 		= '" . (int)$response_from_katastima_topshop['data']['branch_id_from']. "',
								branch_id_from_descr = '" . $this->db->escape($response_from_katastima_topshop['data']['branch_id_from_descr']). "', 
								branch_id_to 		= '" . (int)$response_from_katastima_topshop['data']['branch_id_to']. "', 
								voucher_courier_code = '" . (int)$response_from_katastima_topshop['data']['voucher_courier_code']. "', 
								branch_id_to_descr 	= '" . $this->db->escape($response_from_katastima_topshop['data']['branch_id_to_descr']). "', 
								voucher_courier_name = '" . $this->db->escape($response_from_katastima_topshop['data']['voucher_courier_name']). "', 
								voucher_courier 	= '" . $this->db->escape($response_from_katastima_topshop['data']['voucher_courier']). "', 
								date_added 	= NOW() ");
							
							//$insert = $this->db->getLastId();
								$insert = false;
								if ($this->db->countAffected())
								{
									$insert = true;
									$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($doctrn_id);
									$metaforeas_id =0;
									if(!empty($apostoli_deltio['voucher_courier_code']) || $this){
										$metaforeas = $this->model_tracking_apostoles->getMetaforeasByCourierCode($apostoli_deltio['voucher_courier_code']);
										//var_dump($metaforeas);exit;
										
										if ($apostoli_deltio['voucher_courier_code'] == 11) {
											$metaforeas = 3;//geniki
										}elseif ($apostoli_deltio['voucher_courier_code'] == 18){
											$metaforeas = 5;//courier center
										}
									}
									if ( $apostoli_deltio['customer_id_from'] != $this->customer->getId() )
									{
										$json['error'] = sprintf('9.Ο πελάτης που αποστέλλει με branch id %s %s ειναι διαφορετικός από τον πελάτη που είσαι συνδεδεμένος με branch id %s %s',$apostoli_deltio['branch_id_from'],$apostoli_deltio['customer_name_from'],$this->customer->getId(),$this->customer->getFirstName().' '.$this->customer->getLastname());
										
									}
									if ( empty($apostoli_deltio['customer_id_to']) )
									{
										$json['error'] = '9.Δεν βρέθηκε ο τελικός αποδέκτης της αποστολής.';
									}else{
										$telikos_apodektis_apostolis = $apostoli_deltio['customer_id_to'];
										
									}
								
								}else{
									$json['error'] = '9.Ο κωδικός "' . $doctrn_id . '" δεν γράφτηκε στον πινακα oc_track_topshop_apostoles.';
								}
							}
						}else{
						
							$json['error'] = sprintf('Το δελτίο %s δεν υπάρχει στο API Call του topshop ',$doctrn_id);
						}
					}else{
						if ($response_topshop['http_code']==400)
						{
							$json['error'] = 'Ο κωδικός "' . $doctrn_id . '" εσκασε το sql server query.';
						}
						if (empty($response_topshop['data']))
						{
							$json['error'] = 'Ο κωδικός "' . $doctrn_id . '" δεν βρέθηκε.';
						}
					}
				}else{
					//var_dump('mesa');exit;
					if ( $apostoli_deltio['customer_id_from'] != $this->customer->getId() )
					{
						$json['error'] = sprintf('1.Ο πελάτης που αποστέλλει με branch id %s %s ειναι διαφορετίκός από τον πελάτη που είσαι συνδεδεμένος με branch id %s %s',$apostoli_deltio['branch_id_from'],$apostoli_deltio['customer_name_from'],$this->customer->getId(),$this->customer->getFirstName().' '.$this->customer->getLastname());
						
					}
					
					if ( empty($apostoli_deltio['customer_id_to']) )
					{
						$json['error'] = '1.Δεν βρέθηκε ο τελικός αποδέκτης της αποστολής.';
					}else{
						$telikos_apodektis_apostolis = $apostoli_deltio['customer_id_to'];
					}
				}
			}
		}
		
		//var_dump('final',$doctrn_id,$telikos_apodektis_apostolis);exit;
		if (empty($json) && $telikos_apodektis_apostolis)
		{
			$json['success'] = array(
							'topshop_doctrnid' 	=> $doctrn_id,
							'customer_id_to' 	=> $telikos_apodektis_apostolis,
							'deltio' 			=> $apostoli_deltio,
							'metaforeas' 		=> isset($metaforeas) ? $metaforeas : '',
							'no_api' 			=> null,
					);
		}else{
			$json['error'] = '<strong>Μήνυμα Λάθους</strong> : '.$json['error'];
		}
		
		//var_dump($json['success']);exit;
		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
	

	private function validate() {

		if (empty($this->request->post['metaforeas_id']) || !isset($this->request->post['metaforeas_id'])) {
			
			$this->error['metaforeas_id'] = $this->language->get('error_metaforeas_id');
		}
		

		if (empty($this->request->post['digital_signature']) || !isset($this->request->post['digital_signature'])) {
			
			$this->error['digital_signature'] = $this->language->get('error_digital_signature');
		}
		//var_dump($this->request->post);exit;
		/*if(isset($this->request->post['topshop_doctrnids'])isset($this->request->post['topshop_doctrnids'])){
			$doctrnids = $this->request->post['topshop_doctrnids'];
		}else{
			$doctrnids = array();
		}*/
		
		//customer_id_to
		//var_dump($this->request->post['customer_id_to']);exit;
			
		if (!isset($this->request->post['customer_id_to']) || empty($this->request->post['customer_id_to']) )
		{
	
			
			$this->error['customer_id_to'] = 'Πρέπει να πατήσετε Enter για να διαβάσει την αποστολή ή δεν έχετε συμπληρώσει δελτίο';
		}else{
	
			//var_dump($this->request->post['topshop_doctrnids']);exit;
			/*if (!empty($this->request->post['topshop_doctrnids'])) 
			{

				foreach ($this->request->post['topshop_doctrnids'] as $index => $doctrnid) {

					if (empty($this->request->post['customer_id_to'][$index])) {
						$this->error['customer_id_to'] = '1.Λείπει το πεδίο "Customer ID To" για τη γραμμή με Doctrn ID: ' . $doctrnid;
						break;
					}
				}
			}*/
		}
		if (isset($this->request->post['topshop_doctrnids']))
		{
			$topshop_doctrnids = array();
			foreach ($this->request->post['topshop_doctrnids'] as $index=>$topshop_doctrnid) 
			{
				if (empty($topshop_doctrnid))
				{
					unset($index);
					continue;
				}
				$topshop_doctrnids[] = $topshop_doctrnid;
				$apostoli_deltio = $this->model_tracking_apostoles->getApostolesFromTopshop($topshop_doctrnid);
				
				if(	empty($apostoli_deltio)){
					//var_dump($apostoli_deltio,$topshop_doctrnid);exit;
					$this->error['topshop_doctrnids'] = 'Δεν υπάρχει το δελτίο με το doctrn ' .$topshop_doctrnid;
					break;
				}
			}
			
			#senario pou pane na ksanaperasoyn to idio barcode_scan se track_detail 
			if (!empty($topshop_doctrnids) )
			{
				$barcode_scan = implode("','",$topshop_doctrnids);
				//var_dump($topshop_doctrnids,$barcode_scan);exit;
				//echo "select count(*) as found_track from oc_track_details where  barcode_scan in (" . $this->db->escape($barcode_scan) . ")";exit;
				if (isset($this->request->get['track_id_group']) )
				{
					//echo "select * from oc_track_details where  barcode_scan in (" . $this->db->escape($barcode_scan) . ") and track_id_group='".$this->request->get['track_id_group']."'";exit;
					if($this->customer->getGroupId() == 4 ){
						$results = $this->db->query("select * from oc_track_details where  barcode_scan in ('" . $this->db->escape($barcode_scan) . "') and no_api=1 AND voucher_courier not like 'HB-%' AND track_id_group!='".$this->request->get['track_id_group']."'")->rows;
						foreach ($results as $result)
						{
							$this->error['topshop_doctrnids'] = '1a.Υπάρχουν ήδη καταχωρημένα τα δελτία : ' . $result['barcode_scan'];
							break;
						}
						foreach ($results as $result)
						{
							$this->error['topshop_doctrnids'] = '2a.Υπάρχουν ήδη καταχωρημένα τα δελτία : ' . $result['barcode_scan'];
							break;
						}
					}else{
						$results = $this->db->query("select * from oc_track_details where  barcode_scan in ('" . $this->db->escape($barcode_scan) . "') and track_id_group!='".$this->request->get['track_id_group']."'")->rows;
					}
				}else{
					if($this->customer->getGroupId() == 4 ){
						$results = $this->db->query("select * from oc_track_details where  barcode_scan in ('" . $this->db->escape($barcode_scan) . "') and no_api=2 and voucher_courier like 'HB-%'")->rows;
						foreach ($results as $result)
						{
							$this->error['topshop_doctrnids'] = '2b.Υπάρχουν ήδη καταχωρημένα τα δελτία : ' . $result['barcode_scan'];
							break;
						}
					}else{
						$results = $this->db->query("select * from oc_track_details where  barcode_scan in ('" . $this->db->escape($barcode_scan) . "') ")->rows;
						foreach ($results as $result)
						{
							$this->error['topshop_doctrnids'] = '1b.Υπάρχουν ήδη καταχωρημένα τα δελτία : ' . $result['barcode_scan'];
							break;
						}
					}
				}
				
				
				
			}
			
		}
		
		if (isset($this->request->get['track_id_group']) )
		{
			if (isset($this->request->get['track_id_group']))
			{
				$track_id_group = $this->request->get['track_id_group'];
			}else{
				$track_id_group = $this->request->post['track_id_group'];
			}
			
			
			/*echo "SELECT *
							FROM oc_track_details t
							JOIN (
								SELECT barcode_scan
								FROM oc_track_details
								WHERE track_id_group>=50000
								GROUP BY barcode_scan
								HAVING COUNT(*) > 1
							) d ON t.barcode_scan = d.barcode_scan
							 where track_id_group=".$track_id_group." 
							 AND (t.voucher_courier IS NULL OR t.voucher_courier <> t.barcode_scan) 
							ORDER BY t.barcode_scan";exit;*/
			$duplicates = $this->db->query("SELECT *
							FROM oc_track_details t
							JOIN (
								SELECT barcode_scan
								FROM oc_track_details
								WHERE track_id_group>=".COUNTER. "
								GROUP BY barcode_scan
								HAVING COUNT(*) > 1
							) d ON t.barcode_scan = d.barcode_scan
							 where track_id_group=".$track_id_group." 
							 AND (t.voucher_courier IS NULL OR t.voucher_courier <> t.barcode_scan)
							 AND t.no_api <> 3
							ORDER BY t.barcode_scan")->rows;
			//var_dump($duplicates);exit;
			if (!empty($duplicates))
			{
				foreach ($duplicates as $duplicate)
				{
					$this->error['topshop_doctrnids'] = '2.Υπάρχουν ήδη καταχωρημένα τα δελτία : ' . $duplicate['barcode_scan'];
					break;
				}
			}
			if (!isset($this->error['topshop_doctrnids']))
			{
				$sql = "SELECT barcode_scan,no_api FROM oc_track_details WHERE track_id_group= '".$track_id_group."'";
				$results = $this->db->query($sql)->rows;
				
				foreach ($results as $result)
				{
					$sql_check = "SELECT count(t.barcode_scan) as barcode_scan_total
								FROM oc_track_details t
								JOIN (
									SELECT barcode_scan
									FROM oc_track_details
										WHERE track_id_group>=0
									GROUP BY barcode_scan
									HAVING COUNT(*) > 0
								) d ON t.barcode_scan = d.barcode_scan
								 where track_id_group>='".COUNTER."' 
								 AND (t.voucher_courier IS NULL OR t.voucher_courier <> t.barcode_scan)
								 AND t.no_api = '".$result['no_api']."'
								 and t.barcode_scan='".$result['barcode_scan']."' and t.track_id_group !='".
								 $track_id_group."' ORDER BY t.barcode_scan";
					//echo $sql_check;
					$check = $this->db->query($sql_check)->row;
					
					if (!empty($check['barcode_scan_total']))
					{
						$this->error['topshop_doctrnids'] = '3.To δελτίο '. $result['barcode_scan'].' έχει ξανακαταχωρηθεί. Βρείτε το παλιό ή διαγράψτε το';
						break;
					}
				}
			}
			
		}
		return !$this->error;
	}
}
?>
