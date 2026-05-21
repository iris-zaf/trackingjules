<?php
class ControllerTrackingParalaves extends Controller {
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
			'text' => 'Παραλαβή Δελτίου',
			'href' => $this->url->link('tracking/paralaves', '', true)
		);
		
		$data['heading_title'] = 'Παραλαβή Barcode';
		
		$this->document->setTitle('Παραλαβή Barcode');
		
		$data['id_css_markup'] = str_replace('/','-',$this->request->get['route']);
		// Config Settings
		
		if ($this->request->server['HTTPS']) {
			$server = $this->config->get('config_ssl');
		} else {
			$server = $this->config->get('config_url');
		}
		
		$this->load->language('tracking/tracking');
	

		if (isset($this->request->get['barcode_scan']))
		{
			$data['barcode_scan'] =  $this->request->get['barcode_scan'];	
		}else{
			$data['barcode_scan'] =  '';
		}

		$data['column_left'] = $this->load->controller('common/column_left');
		$data['column_right'] = $this->load->controller('common/column_right');
		$data['content_top'] = $this->load->controller('common/content_top');
		$data['content_bottom'] = $this->load->controller('common/content_bottom');
		$data['footer'] = $this->load->controller('common/footer');
		$data['header'] = $this->load->controller('common/header');		
		$this->response->setOutput($this->load->view('tracking/paralaves', $data));
	
	}
	
	public function paralabiAjax() {
	
		$json = array();
		$this->load->model('tracking/apostoles');
		if (!$this->customer->isLogged()) {
			//$this->response->redirect($this->url->link('account/login', '', true));
			$json['error'] ='Παρακαλώ συνδεθείτε.';
		}	
		if (isset($this->request->post['barcode_scan']) && !empty($this->request->post['barcode_scan']) )
		{
			$barcode_scan = $this->request->post['barcode_scan'];
			if ( mb_strlen($barcode_scan,'UTF-8') == 0) 
			{
				$json['error'] = 'Προσοχή έχετε βάλει λίγους χαρακτήρες.';
			}

			if (empty($json))
			{
				$aberon_barcode = false;
				if (isset($barcode_scan[0]) && $barcode_scan[0] === '0') 
				{
					$aberon_barcode = true;
				}
				if ($aberon_barcode==true)
				{
					$found_aberon = $this->db->query("SELECT barcode_scan FROM oc_track_details WHERE aberon_wms_id ='".$barcode_scan ."' OR barcode_scan='".$barcode_scan."' LIMIT 1")->row;
					if (!empty($found_aberon['barcode_scan']))
					{
						$barcode_scan = $found_aberon['barcode_scan'];
					}
				}
				$doctrn_data = $this->tracking->getTrackDetail($barcode_scan);
				//var_dump($doctrn_data);exit;
				$pak_lists = array();
				if (!empty($doctrn_data['packlist_of_pl1']))
				{
			
					$pak_lists = $this->db->query("SELECT * FROM `oc_track_details` WHERE barcode_scan in ('".$doctrn_data['packlist_of_pl1']."')")->rows;
					//var_dump($pak_lists);exit;
					
				}
				
				if (empty($pak_lists)) // gia ena ektos pl1
				{
					//var_dump($doctrn_data);exit;
					//an den uparxei to doctrn
					if(empty($doctrn_data) )
					{
						$scan = str_replace(["\r", "\n"], '', (string)$barcode_scan);
						$is_master_scan = 0;
						if (preg_match('/^TR-(\d+)$/i', $scan, $m)) 
						{
							$is_master_scan = 1;
							$flag_denied = false;
							if($this->customer->getId() == 47)
							{
								
								$check_to_eshop = $this->db->query("SELECT * FROM `oc_track_details` td
								LEFT JOIN oc_track_master tm ON tm.track_id_group  = td.track_id_group
								WHERE td.voucher_courier ='" . $this->db->escape($scan) . "'")->rows;

								foreach ($check_to_eshop as $eshop)
								{
									//var_dump($result['track_status_id'],$result['count'] == $total_details['total']);exit;
									if ($eshop['customer_id_to'] != 47  )
									{
										//var_dump('mesa');exit;
										$flag_denied = true;
										break;
									}
									
								}
							}
							//var_dump($flag_denied);exit;
							if($flag_denied == true && $this->customer->getId() == 47)
							{
								$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Περιεχει δελτία που δεν είναι μονο για eshop</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
								
									
							}else{
								$mega_voucher_details = $this->db->query("SELECT * FROM `oc_track_details` td
								LEFT JOIN oc_track_master tm ON tm.track_id_group  = td.track_id_group
								WHERE td.voucher_courier ='" . $this->db->escape($barcode_scan) . "'")->rows;

								//$mega_voucher_detail['mega_hub_id_name_selected']=='Εshop Αποθήκη Γ' && $mega_voucher_detail['customer_id_to'] == 47
								foreach ($mega_voucher_details as $mega_voucher_detail)
								{
									//var_dump($mega_voucher_detail);exit;
									$last_status = $this->tracking->getDetailCurrentStatus($mega_voucher_detail['track_id']);
									if ( $last_status['track_status_id'] != 39 && $last_status['track_status_id'] != 40   && $last_status['track_status_id'] > 10)
									{
										
										if ($mega_voucher_detail['mega_hub_id_to'] == $this->customer->getId() )
										{
											//var_dump('edw');exit;
											#paralavi
											$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 39);
											$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό  '.$mega_voucher_detail['barcode_scan'] .' 4.παραλήφθηκε με status [39] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											//kai allagi se 40 to zitise o papadimitriou 13/3
											$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 40);
											$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό  '.$mega_voucher_detail['barcode_scan'] .' παραλήφθηκε/αφιξη σε hub[40] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											#prepei na broume an exei oloklirwthei to master group
											$check_completed = $this->tracking->checkDetailsStatusOloklirwthikeMegaVoucher($mega_voucher_detail['track_id_group']);
											//var_dump($check_completed);exit;
										
											if ($check_completed == true )
											{
												#an nai tote oloklirwthike
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 39 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ Παραλαβή από ενδιάμεσο σταθμό</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
												//kai allagi se 40 to zitise o papadimitriou 13/3
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 40 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Αλλαγή status master σε άφιξη στο Hub</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											}else{
												#an oxi tote Merikws ektelesmeni
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 150 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
											}
											
											$json['pak_doctrn_id'][] = $mega_voucher_detail['barcode_scan'];
											//var_dump($doctrn_data);exit;
										
										}
										elseif($this->customer->getId() == 47 && $flag_denied == false)
										{
										
											//περιπτωση κατευθειαν προς eshop το mega voucher
											$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 38);
											$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό  '.$mega_voucher_detail['barcode_scan'] .' 4.παραλήφθηκε με status [38] απο eshop με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											
											#prepei na broume an exei oloklirwthei to master group
											$check_completed = $this->tracking->checkDetailsStatusOloklirwthikeMegaVoucher($mega_voucher_detail['track_id_group']);
											//var_dump($check_completed);exit;
										
											if ($check_completed == true )
											{
												#an nai tote oloklirwthike
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 38 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ Παραλαβή από ενδιάμεσο σταθμό eshop</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											}else{
												#an oxi tote Merikws ektelesmeni
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 150 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
											}
											
											$json['pak_doctrn_id'][] = $mega_voucher_detail['barcode_scan'];
										
										}
										else
										{
											#arnisi
											
											$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 120);
											$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό δελτίο του mega voucher'.$mega_voucher_detail['barcode_scan'] .'  καταχωρήθηκε με  <span style="color:red"> <strong>3.Άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											 $json['doctrn_id'] = $mega_voucher_detail['barcode_scan'];
										}

									}
									
									else{
									
										if($last_status['track_status_id'] <= 10 ){
											$json['pak_errors'][] = '
											<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $mega_voucher_detail['barcode_scan'] . ' έχει status 10 (Σε εκκρεμότητα- Δεν έχει εκτυπωθεί)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
											;
										}
										if($mega_voucher_detail['customer_id_to'] == $this->customer->getId() ){
											#paralavi
											
											$detail_trans_id = $this->tracking->insertDetailHistory($mega_voucher_detail['track_id'], $mega_voucher_detail['track_id_group'], 200);
											$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό  '.$mega_voucher_detail['barcode_scan'] .' 4.παραλήφθηκε με status [200] απο τελικο αποδεκτη με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											
											#prepei na broume an exei oloklirwthei to master group
											$check_completed = $this->tracking->checkDetailsStatusOloklirwthikeMegaVoucher($mega_voucher_detail['track_id_group']);
											//var_dump($check_completed);exit;
										
											if ($check_completed == true )
											{
												#an nai tote oloklirwthike
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 200 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ Παραλαβή από τελικο προορισμό </strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
											}else{
												#an oxi tote Merikws ektelesmeni
												$this->tracking->insertMasterHistory($mega_voucher_detail['track_id_group'], 150 , $detail_trans_id);
												$json['pak_success'][] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
											}
										}
										 if( ($last_status['track_status_id'] == 39 || $last_status['track_status_id'] == 40 || $last_status['track_status_id'] == 38) && ($mega_voucher_detail['customer_id_to'] != $this->customer->getId()) ){
										
											$json['pak_errors'][] = '
											<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $mega_voucher_detail['barcode_scan'] . ' έχει ήδη παραληφθεί με status 39/40 (Παραλαβή από ενδιάμεσο σταθμό)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
											;
										}
										
									}
								}
							}
						}else
						{
							$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το doctrn δεν βρέθηκε στο σύστημα.['.$scan.']</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
					}else{
					//var_dump($doctrn_data['track_status_id']);exit;
						//ean exei idi paralifthei
						//var_dump($doctrn_data);exit;
						if ((int)$doctrn_data['track_status_id'] == 200 ) {
							$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το παραστατικό '.$doctrn_data['barcode_scan'] .' | έχει ήδη παραληφθεί στις ' . date('d/m/Y H:i:s', strtotime($doctrn_data['date_modified'])). '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
						if ((int)$doctrn_data['track_status_id'] == 40 && $this->customer->getGroupId() == 4 ) {
							$json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το παραστατικό '.$doctrn_data['barcode_scan'] .' - έχει ήδη παραληφθεί από το HUB στις ' . date('d/m/Y H:i:s', strtotime($doctrn_data['date_modified'])). '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
					}
				}else{
					foreach ($pak_lists as $pak)
					{
						
							//ean exei idi paralifthei
						if ((int)$pak['track_status_id'] == 200 && $this->customer->getGroupId() !=2) {
							$json['pak_errors'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το παραστατικό ΠΑΚ '.$pak['barcode_scan'] .' του ΠΛ1 '.$pak['topshop_pl1'].' έχει ήδη παραληφθεί στις ' . date('d/m/Y H:i', strtotime($pak['date_modified'])). '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
						
						
					}
					
				}
				
			}
		}else{
			$json['error'] = 'Δεν έχετε δώσει τον κωδικό παραλαβής barcode_scan .';
		}
		
		
		//var_dump($json);exit;
		
		if (empty($json))
		{
			$detail_trans_id = 0;
			#paralabi
			//var_dump($doctrn_data['customer_id_to'],$this->customer->getId());exit;
			if (empty($pak_lists)) // gia ena ektos pl1
			{
			//var_dump($doctrn_data);exit;
				$last_status = $this->tracking->getDetailCurrentStatus($doctrn_data['track_id']);
				
				if ($last_status != 200 && $last_status > 10)
				{
					
					if ($doctrn_data['customer_id_to'] == $this->customer->getId() || $this->customer->getGroupId() == 2)
					{
						//var_dump($doctrn_data['no_api'],$doctrn_data);exit;	
						if (($doctrn_data['no_api']=='1' || $doctrn_data['no_api']=='2' || $doctrn_data['no_api']=='3') && ($doctrn_data["track_status_id"]==34 ||$doctrn_data["track_status_id"]==150 || $doctrn_data["track_status_id"]== 120 ||  $doctrn_data["track_status_id"]== 50 ) )
						{
								//periptosi telikou proorismou na kleisei kai to tr tou arxikou hb an den exei idi kleisei
								if(strpos($doctrn_data['aberon_wms_id'], 'HB-') !== false)
								{
									$check_gia_tr_detail = $this->db->query("SELECT * FROM oc_track_details WHERE no_api in (1,2) AND barcode_scan = '". 
									$doctrn_data['barcode_scan'] ."' ")->rows;
									
									foreach ($check_gia_tr_detail as $row) {
										if($row['track_status_id'] != 200 ){
											$detail_trans_id = $this->tracking->insertDetailHistory($row['track_id'], $row['track_id_group'], 200);
										}
										
											
									}
									

								}   
												
								//if ($doctrn_data['no_api']=='2')	
								//{
								#paralavi
								$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 200);
								if ($detail_trans_id == 0){
									$json['success'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Δεν μπορεί να γίνει η παραλαβή</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
									
								}else{
									$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή '.$doctrn_data['barcode_scan'] .' -1. παραλήφθηκε με status [200] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
								}
								
								
								//var_dump($doctrn_data['topshop_pl1']);exit;
								#prepei na broume an exei oloklirwthei to master group
								if ($doctrn_data['topshop_pl1'])
								{
									$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group'],1);
								}else{
									
									$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group']);
								}

								//var_dump($doctrn_data['track_id_group']);exit;
								if ($check_completed == true )
								{
									#an nai tote oloklirwthike
									$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 200 , $detail_trans_id);
									$json['success'] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΟΛΟΚΛΗΡΩΘΗΚΕ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
								}else{
									#an oxi tote Merikws ektelesmeni
									$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 150 , $detail_trans_id);
									$json['success'] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
								}
								
							/*}else{#arnisi
								$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό δελτίο του mega voucher '.$doctrn_data['barcode_scan'] .'  καταχωρήθηκε με  <span style="color:red"> <strong>4α.Άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
								 $json['doctrn_id'] = $doctrn_data['barcode_scan'];
							}*/
						
						//	var_dump($doctrn_data);exit;
						
							
						}else{
						
							if($this->customer->getGroupId() == 2)
							{
								$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 30);
								$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή '.$doctrn_data['barcode_scan'] .' -2. παραλήφθηκε με status [30] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								#paralavi
								$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 200);
								$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή '.$doctrn_data['barcode_scan'] .' -2. παραλήφθηκε με status [200] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}
							#prepei na broume an exei oloklirwthei to master group
							if ($doctrn_data['topshop_pl1'])
							{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group'],1);
							}else{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group']);
							}
							//var_dump($check_completed);exit;
							if ($check_completed == true )
							{
								#an nai tote oloklirwthike
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 200 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΟΛΟΚΛΗΡΩΘΗΚΕ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								#an oxi tote Merikws ektelesmeni
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 150 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
							}
						}
						$json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
						
					}
					//periptosi apothikis logika na to koitaxoume
					elseif ($this->customer->getGroupId() == 5)
					{
					
						#epistrofes - returns;
						if ($doctrn_data['ap_xwros_to'] == '3' || $doctrn_data['ap_xwros_to'] == '4' || $doctrn_data['ap_xwros_to'] == '98')
						{
							$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 200);
							$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή '.$doctrn_data['barcode_scan'] .' +παραλήφθηκε με status [200] με detail_trans_id απο χώρο 3,4 ή 98: '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							#prepei na broume an exei oloklirwthei to master group
							if ($doctrn_data['topshop_pl1'])
							{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group'],1);
							}else{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group']);
							}
							//var_dump($check_completed);exit;
							if ($check_completed == true )
							{
								#an nai tote oloklirwthike
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 200 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΟΛΟΚΛΗΡΩΘΗΚΕ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								#an oxi tote Merikws ektelesmeni
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 150 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
							}
						}
						if ($doctrn_data['no_api']=='1' && strpos($doctrn_data["voucher_courier"], 'TR-') !== false && $doctrn_data["track_status_id"]==34)
						{
							
							#arnisi
										
							//$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 120);
							$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό δελτίο του mega voucher '.$doctrn_data['barcode_scan'] .'  καταχωρήθηκε με  <span style="color:red"> <strong>4β.Άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							 $json['doctrn_id'] = $doctrn_data['barcode_scan'];
						
						//	var_dump($doctrn_data);exit;
						
							
						}else{	
							#paralavi
							$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 200);
							$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή '.$doctrn_data['barcode_scan'] .' +παραλήφθηκε με status [200] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							#prepei na broume an exei oloklirwthei to master group
							if ($doctrn_data['topshop_pl1'])
							{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group'],1);
							}else{
								$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($doctrn_data['track_id_group']);
							}
							//var_dump($check_completed);exit;
							if ($check_completed == true )
							{
								#an nai tote oloklirwthike
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 200 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΟΛΟΚΛΗΡΩΘΗΚΕ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								#an oxi tote Merikws ektelesmeni
								$this->tracking->insertMasterHistory($doctrn_data['track_id_group'], 150 , $detail_trans_id);
								$json['success'] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
							}
						
							$json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
						}
						//var_dump($doctrn_data);exit;
					}elseif($this->customer->getGroupId() == 4){
						if ($doctrn_data['no_api']=='1' && strpos($doctrn_data["voucher_courier"], 'TR-') !== false && $doctrn_data["track_status_id"]==34)
						{
							$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό δελτίο του mega voucher '.$doctrn_data['barcode_scan'] .'  δεν μπορεί να γίνει.</br> Θα πρέπει να παραλάβετε το   '.$doctrn_data['voucher_courier'].' πρώτα <span style="color:red"> <strong>5.Άρνηση παραλαβής [120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							 $json['doctrn_id'] = $doctrn_data['barcode_scan'];
						}else{
							$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 40);
							$json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή στο '.$doctrn_data['barcode_scan'] .' παραλήφθηκε με status [40]+ παραλαβή απο HUB με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
					}
					else
					{
						//var_dump($doctrn_data);exit;
						#arnisi
						$detail_trans_id = $this->tracking->insertDetailHistory($doctrn_data['track_id'], $doctrn_data['track_id_group'], 120);
						$json['success'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή στο '.$doctrn_data['barcode_scan'] .' καταχωρήθηκε με  <span style="color:red"> <strong>άρνηση παραλαβής+[120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						 $json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
					}
				}else{
					if($last_status <= 10 ){
						$json['error'] = '
						<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $doctrn_data['track_id'] . ' έχει status 10 (Σε εκκρεμότητα- Δεν έχει εκτυπωθεί)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
						;
					}
					if($last_status == 40 ){
						$json['error'] = '
						<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $doctrn_data['track_id'] . ' έχει status 40 και δεν μπορεί να ξαναπαραληφθεί<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
						;
					}
					 if($last_status == 200){
						$json['error'] = '
						<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $doctrn_data['track_id'] . ' έχει ήδη status 200 (Ολοκληρωμένο)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
						;
					}
				}
			}else{ //ola ta pak
				#gemizoume ta arrays me minimata
				
				foreach ($pak_lists as $pak)
				{
					$last_status = $this->tracking->getDetailCurrentStatus($pak['track_id']);
					if ($last_status != 200 && $last_status > 10)
					{
						
						if ($pak['customer_id_to'] == $this->customer->getId())
						{
							
							#paralavi
							$detail_trans_id = $this->tracking->insertDetailHistory($pak['track_id'], $pak['track_id_group'], 200);
							$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή για το παραστατικό ΠΑΚ '.$pak['barcode_scan'] .' του ΠΛ1 '.$pak['topshop_pl1'].' |παραλήφθηκε με status [200] με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							
							#prepei na broume an exei oloklirwthei to master group
							$check_completed = $this->tracking->checkDetailsStatusOloklirwthike($pak['track_id_group'],1);
							//var_dump($check_completed);exit;
							if ($check_completed == true )
							{
								#an nai tote oloklirwthike
								$this->tracking->insertMasterHistory($pak['track_id_group'], 200 , $detail_trans_id);
								$json['pak_success'][] .= '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΟΛΟΚΛΗΡΩΘΗΚΕ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							}else{
								#an oxi tote Merikws ektelesmeni
								$this->tracking->insertMasterHistory($pak['track_id_group'], 150 , $detail_trans_id);
								$json['pak_success'][] .= '<div class="alert alert-info alert-dismissible fade show" role="alert"> <strong> ΑΛΛΑΓΗ STATUS MASTER ΣΕ ΜΕΡΙΚΩΣ ΕΚΤΕΛΕΣΜΕΝΗ</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"> </button></div>';
							}
							
							$json['pak_doctrn_id'][] = $pak['barcode_scan'];
							//var_dump($doctrn_data);exit;
						}elseif($this->customer->getGroupId() == 4){
							$detail_trans_id = $this->tracking->insertDetailHistory($pak['track_id'], $pak['track_id_group'], 40);
							$json['pak_success'][] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Η παραλαβή του παραστατικό ΠΑΚ '.$pak['barcode_scan'] .' του ΠΛ1 '.$pak['topshop_pl1'].'  παραλήφθηκε με status [40]- παραλαβή απο HUB με detail_trans_id : '.$detail_trans_id. '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
						}
						else{
							#arnisi
							$detail_trans_id = $this->tracking->insertDetailHistory($pak['track_id'], $pak['track_id_group'], 120);
							$json['pak_success'][] = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Η παραλαβή του παραστατικό ΠΑΚ '.$pak['barcode_scan'] .' του ΠΛ1 '.$pak['topshop_pl1'].' καταχωρήθηκε με  <span style="color:red"> <strong>άρνηση παραλαβής-[120] </strong></span> με detail_trans_id : '.$detail_trans_id .'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
							 $json['doctrn_id'] = $pak['barcode_scan'];
						}
					}else{
						if($last_status <= 10 ){
							$json['pak_errors'][] = '
							<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $pak['barcode_scan'] . ' έχει status 10 (Σε εκκρεμότητα- Δεν έχει εκτυπωθεί)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
							;
						}
						 if($last_status == 200){
							$json['pak_errors'][] = '
							<div class="alert alert-danger alert-dismissible fade show" role="alert">Το δελτίο #' . $pak['barcode_scan'] . ' έχει ήδη status 200 (Ολοκληρωμένο)<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
							;
						}
					}
				}
			}
			
			
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
?>