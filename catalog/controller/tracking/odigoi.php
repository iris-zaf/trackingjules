<?php
class ControllerTrackingOdigoi extends Controller {
	private $error = array();

	public function index() {
		
		if (!$this->customer->isLogged()) {
			$this->response->redirect($this->url->link('account/login', '', true));
		}
		
		$this->load->language('tracking/apostoles');				
		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/home')
		);

		$data['breadcrumbs'][] = array(
			'text' => 'Παραλαβή Δελτίων',
			'href' => $this->url->link('tracking/odigoi', '', true)
		);
		
		$data['heading_title'] = 'Παραλαβή Δελτίων';
		
		$this->document->setTitle('Παραλαβή Δελτίων');
		
		$data['paralavi_odigoi'] = $this->url->link('tracking/odigoi/oloklirosi', '', true);
		// Config Settings
		
		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}
		
		$this->load->language('tracking/apostoles');
	

		if (isset($this->request->get['barcode_scan']))
		{
			$data['barcode_scan'] =  $this->request->get['barcode_scan'];	
		}else{
			$data['barcode_scan'] =  '';
		}

				
			
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');		
		$this->response->setOutput($this->load->view('tracking/odigoi', $data));
	
	}

	
	public function paralabiOdigoiAjax() {
	
		$json = array();
		$this->load->model('tracking/apostoles');
		//var_dump($this->customer->getGroupId());exit;
				
		if (isset($this->request->post['barcode_scan']) && !empty($this->request->post['barcode_scan']) )
		{
			
			$barcode_scan = $this->request->post['barcode_scan'];
			if ( mb_strlen($barcode_scan,'UTF-8') == 0) 
			{
				$json['error'] = 'Προσοχή έχετε βάλει λίγους χαρακτήρες.';
			}
			// περίπτωση mega voucher TR-50578
			$scan = str_replace(["\r", "\n"], '', (string)$barcode_scan);
			$is_master_scan = 0;
			if (preg_match('/^TR-(\d+)$/i', $scan, $m)) 
			{
				$is_master_scan = 1;
			}

			if (empty($json))
			{
				if($is_master_scan)
				{
					$doctrn_data = $this->tracking->getMegaCourier($barcode_scan);
				}else{
					$doctrn_data = $this->tracking->getTrackDetail($barcode_scan);
				}
				if(empty($doctrn_data))
				{
					$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το doctrn δεν βρέθηκε στο σύστημα.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
				}
				else
				{

					if (isset($doctrn_data['metaforeas_id']) && $doctrn_data['metaforeas_id'] != 1 && $this->customer->getGroupId() != 2 && $this->customer->getGroupId() != 4 )  
					{
						$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Δεν έχετε δικαίωμα να σκανάρετε αυτό το παραστατικό. Μόνο οδηγοί Zakcret μπορούν να το επεξεργαστούν.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
					}
					
					if (!empty($doctrn_data['voucher_courier']) &&  $this->customer->getGroupId() == 2 && $doctrn_data['track_status_id'] !=40 )  
					{
						$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Δεν έχετε δικαίωμα να σκανάρετε αυτό το παραστατικό. Αποστολή με courier.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
					}
				}
			}
			else
			{
				$json['error'] = 'Ο κωδικός barcode δεν υπάρχει.';
			}	
		}else{
			$json['error'] = 'Δεν έχετε δώσει τον κωδικό παραλαβής barcode_scan .';
		}
		
		
		//var_dump(empty($json));exit;
		if (empty($json))
		{
			$detail_trans_id = 0;
			$scan = str_replace(["\r", "\n"], '', (string)$barcode_scan);
			$is_master_scan = 0;
			if (preg_match('/^TR-(\d+)$/i', $scan, $m)) 
			{
				$is_master_scan = 1;
			}
			#paralabi
			if ($is_master_scan){
				$mega_voucher_details = $this->db->query("
					SELECT td.*,
						   CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
						   CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name
					FROM `oc_track_details` td
					LEFT JOIN `oc_track_master` tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN `oc_customer` c1 ON c1.customer_id = tm.customer_id_from
					LEFT JOIN `oc_customer` c2 ON c2.customer_id = td.customer_id_to
					WHERE td.voucher_courier = '" . $this->db->escape($barcode_scan) . "'
				")->rows;

			}
			
			//2:odigoi, 6: admin
			if ((int)$this->customer->getGroupId() == 2 || (int)$this->customer->getGroupId() == 6)
			{
				
				if($doctrn_data['track_status_id'] != 100 && $last_status['track_status_id'] !=30){
					$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 30);
					//$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 100);
					$json['status_name'] = $this->tracking->getDetailStatusNameById(30);
					$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή στο detail_trans παραλήφθηκε με status [30- Παραλαβη απο οδηγό Zakcret]  με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
				}else{
					$json['error'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή στο δεν πραγματοποιήθηκε, έχετε ήδη παραλάβει το δελτίο αυτό.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
				}
			}
			
			#paralavi periptwseis hub
			if ((int)$this->customer->getGroupId() == 4)
			{
				
				foreach ($mega_voucher_details as $mega_voucher_detail)
				{
					$last_status = $this->tracking->getDetailCurrentStatus($mega_voucher_detail['track_id']);
					$last_group_status = $this->tracking->getMasterCurrentStatus($mega_voucher_detail['track_id_group']);
	
						if($is_master_scan == 1){
							//var_dump('edw',$mega_voucher_detail);exit;
							if ( $last_status['track_status_id'] != 39  && $last_status['track_status_id'] > 10 && $last_status['track_status_id'] != 200)
								{
								if ($mega_voucher_detail['mega_hub_id_to'] == $this->customer->getId())
								{
										
									#paralavi
									$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 39);
									$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό '.$mega_voucher_detail['barcode_scan'] .' παραλήφθηκε με status [39]
									παραλαβή απο HUB- ενδιάμεσο σταθμό με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
										
									#prepei na broume an exei oloklirwthei to master group
									$check_completed = $this->tracking->checkDetailsStatusOloklirwthikeMegaVoucher($mega_voucher_detail['track_id_group']);
									//var_dump($check_completed);exit;
									
									if ($check_completed == true )
									{
										#an nai tote gyrnao se 39 ka ito master
										$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 39 , $detail_trans_id);
										$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ Παραλαβή από ενδιάμεσο σταθμό</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
									}else{
										#an oxi tote Merikws ektelesmeni
										$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 150 , $detail_trans_id);
										$json['pak_success'][] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
									}
										
									$json['pak_doctrn_id'][] = $mega_voucher_detail['barcode_scan'];
									//var_dump($doctrn_data);exit;
									}
									else
									{
										#arnisi
										$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 120);
										$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό δελτίο του mega voucher'.$mega_voucher_detail['barcode_scan'] .' του ΠΛ1 '.$mega_voucher_detail['topshop_pl1'].' καταχωρήθηκε με  <span style="color:red"> <strong>3άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
										 $json['doctrn_id'] = $mega_voucher_detail['barcode_scan'];
									}
								}
								else{
									if($last_status['track_status_id'] <= 10 ){
										$json['pak_errors'][] = '
										<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $mega_voucher_detail['barcode_scan'] . ' έχει status 10 (Σε εκκρεμότητα- Δεν έχει εκτυπωθεί)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
										;
									}
									 if($last_status['track_status_id'] == 39){
										$json['pak_errors'][] = '
										<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $mega_voucher_detail['barcode_scan'] . ' έχει ήδη παραληφθεί με status 39 (Παραλαβή από ενδιάμεσο σταθμό)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
										;
									}
								}
							}
							//var_dump($mega_voucher_detail);exit;
							$json['doctrn_id'] 			= $mega_voucher_detail['topshop_doctrn_id'];
							$json['track_id'] 			= $mega_voucher_detail['track_id'];
							$json['track_id_group'] 	= $mega_voucher_detail['track_id'];				
							$json['customer_from_name'] = $mega_voucher_detail['customer_from_name'];
							$json['customer_to_name'] 	= $mega_voucher_detail['customer_to_name'];
							$json['track_status_id'] 	= $mega_voucher_detail['track_status_id'];
					}
					var_dump($doctrn_data);exit;
					if($doctrn_data['no_api'] == 0 ){
						#prepei na broume an exei oloklirwthei to master group
						$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group']);
						//var_dump($check_completed);exit;
						if ($check_completed == true )
						{
						
							#an nai tote apestalei
							$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 100 , $detail_trans_id);
							$json['success'] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΑΠΕΣΤΑΛΛΕΙ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							
						}else{
						//var_dump('edw');exit;
							#an oxi tote Merikws ektelesmeni kai check an prin exei idi paralifthei(status 100)
							//var_dump('edw',$doctrn_data['track_status_id'],$last_group_status);exit;
							if($last_group_status ==100)
							{
								$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER δεν πραγματοποιήθηκε, εχει ήδη παραληφθεί.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}
							//var_dump($doctrn_data['track_status_id']);exit;
							elseif (!in_array((int)$last_status['track_status_id'], [40, 150], true)) {
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 50 , $detail_trans_id);
								
								$json['success'] = '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								
								$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER δεν πραγματοποιήθηκε, εχει ήδη παραληφθεί.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
								
							}
						}
						$json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
						$json['track_id'] = $doctrn_data['track_id'];
						$json['track_id_group'] = $doctrn_data['track_id'];				
						$json['customer_from_name'] = $doctrn_data['customer_from_name'];
						$json['customer_to_name'] = $doctrn_data['customer_to_name'];
						$json['track_status_id'] = $doctrn_data['track_status_id'];
					}
			
					//$json['status_name'] = $doctrn_data['status_name'];
					//var_dump($doctrn_data);exit;
			}else{
				#arnisi
				$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 120);
				$json['success'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή στο detail_trans καταχωρήθηκε με <span style="color:red"> <strong>άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
				$json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
				$json['track_id'] = $doctrn_data['track_id'];
				$json['track_id_group'] = $doctrn_data['track_id'];				
				$json['customer_from_name'] = $doctrn_data['customer_from_name'];
				$json['customer_to_name'] = $doctrn_data['customer_to_name'];
				$json['track_status_id'] = $doctrn_data['track_status_id'];
				//$json['status_name'] = $doctrn_data['status_name'];
			}
		}
		else{
			$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το δελτίο έχει ήδη παραληφθεί.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
		}


		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
	
	public function arnisiOdigoiAjax() {
	
		$json = array();
		$this->load->model('tracking/apostoles');
		//var_dump($this->customer->getGroupId());exit;
				
			if (isset($this->request->post['barcode_scan']) && !empty($this->request->post['barcode_scan']) )
			{
				
				$barcode_scan = $this->request->post['barcode_scan'];
				if ( mb_strlen($barcode_scan,'UTF-8') == 0) 
				{
					$json['error'] = 'Προσοχή έχετε βάλει λίγους χαρακτήρες.';
				}

				if (empty($json))
				{
					$doctrn_data = $this->tracking->getTrackDetail($barcode_scan);
					//var_dump($doctrn_data);exit;
					//an den uparxei to doctrn
					if(empty($doctrn_data) )
					{
						$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το doctrn δεν βρέθηκε στο σύστημα.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
					}
					if ((int)$doctrn_data['metaforeas_id'] == 1 && $this->customer->getGroupId() != 2 && $this->customer->getGroupId() != 4)  
					{
						$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Δεν έχετε δικαίωμα να σκανάρετε αυτό το παραστατικό. Μόνο οδηγοί Zakcret μπορούν να το επεξεργαστούν.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
					}
				}
			}else{
				$json['error'] = 'Δεν έχετε δώσει τον κωδικό παραλαβής barcode_scan .';
			}
		
		
		
		if (empty($json))
		{
			$detail_trans_id = 0;
			#arnisi/akyrosi
			//var_dump('dddd',$doctrn_data['customer_id_to'],$this->customer->getId());exit;

			$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 120);
					
			$json['success'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Η παραλαβή στο detail_trans ακυρώθηκε με status [120- Άρνηση]  με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
			$json['status_name'] = $this->tracking->getDetailStatusNameById(120);
			#prepei na broume an exei akyrothei to master group
			$check_completed = $this->tracking->checkDetailsStatusAkyrothike($doctrn_data['track_id_group']);
			if ($check_completed == true )
			{	
				#an nai tote akyrosi
				$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 120 , $detail_trans_id);
				$json['success'] .= '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΑΚΥΡΩΣΗ ΠΡΙΝ ΤΗΝ ΑΠΟΣΤΟΛΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
			}else{
				//var_dump('edw');exit;
				#an oxi tote Merikws ektelesmeni
				$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 50 , $detail_trans_id);
				$json['success'] = '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
			}				
			$json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
			$json['track_id'] = $doctrn_data['track_id'];
			$json['track_id_group'] = $doctrn_data['track_id'];				
			$json['customer_from_name'] = $doctrn_data['customer_from_name'];
			$json['customer_to_name'] = $doctrn_data['customer_to_name'];
			//$json['status_name'] = $doctrn_data['status_name'];
			//var_dump($doctrn_data);exit;

		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
	
	public function oloklirosi() {
    
		$json = array();
		$this->load->model('tracking/apostoles');
		
		if (!isset($this->request->post['pollapla_scans']) || empty($this->request->post['pollapla_scans'])) {
			$json['error'] = 'Κανένα δελτίο για αποστολή.'; 
		} else {
			$pollapla_scans = $this->request->post['pollapla_scans'];
			$count_deltia = 0;
			
			foreach ($pollapla_scans as $barcode_scan) {
				$doctrn_data = $this->tracking->getTrackDetail($barcode_scan);
				
				if (!empty($doctrn_data)) {
					$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 100
					);

					$check_completed = $this->tracking->checkDetailsStatusParalifthike($doctrn_data['track_id_group']);
					//var_dump($check_completed);exit;
					if ($check_completed) {
						$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 100, $detail_trans_id);
					} else {
						$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 50, $detail_trans_id);
					}
					
					$count_deltia++;
				}
			}
			
			if ($count_deltia > 0) {
				$json['success'] = 'Επιτυχής ενημέρωση ' . $count_deltia . ' παραστατικών σε status "Απεστάλη".';
			} else {
				$json['error'] = 'Δεν βρέθηκαν έγκυρα παραστατικά για ενημέρωση.';
			}
		}
		
		$this->response->addHeader('Content-Type: application/json; charset=utf-8');
		$this->response->setOutput(json_encode($json, JSON_UNESCAPED_UNICODE));
	}
	
}
?>