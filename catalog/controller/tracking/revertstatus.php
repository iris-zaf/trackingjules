<?php
class ControllerTrackingRevertStatus extends Controller {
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
			'href' => $this->url->link('tracking/home', '', true)
		);
		
		$data['heading_title'] = 'Προηγούμενο status';
		
		$this->document->setTitle('Προηγούμενο status');
		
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
		$this->response->setOutput($this->load->view('tracking/revertstatus', $data));
	
	}


	public function epistrofiStatusAjax() {
    $json = array();
    
    if (isset($this->request->post['barcode_scan']) && !empty($this->request->post['barcode_scan'])) {
        
        $barcode_scan = $this->request->post['barcode_scan'];
        
        if (mb_strlen($barcode_scan, 'UTF-8') == 0) {
            $json['error'] = 'Προσοχή έχετε βάλει λίγους χαρακτήρες.';
        }

        if (empty($json)) {
            $doctrn_data = $this->tracking->getTrackDetail($barcode_scan);
            if (empty($doctrn_data)) {
                $json['error'] = '<div class="alert alert-danger alert-dismissible fade show" role="alert"> <strong>Το doctrn δεν βρέθηκε στο σύστημα.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
            }
        }
    } else {
        $json['error'] = 'Δεν έχετε δώσει τον κωδικό παραλαβής barcode_scan.';
    }
    
    // Revert
    if (empty($json)) {
        $track_id = $doctrn_data['track_id'];
        $track_id_group = $doctrn_data['track_id_group'];
       
        // tora status sto trans
        $sql_current_status = "SELECT track_status_id FROM oc_track_details_trans 
                               WHERE track_id = '" . (int)$track_id . "' 
                               ORDER BY detail_trans_id DESC
                               LIMIT 1";
		
        $current_status_row = $this->db->query($sql_current_status)->row;
		
        $old_status = $current_status_row['track_status_id'];
        
        //delete teleftaio trans detail
        $this->db->query("DELETE FROM oc_track_details_trans 
                          WHERE detail_trans_id = (
                              SELECT * FROM (
                                  SELECT detail_trans_id 
                                  FROM oc_track_details_trans 
                                  WHERE track_id = '" . (int)$track_id . "'
								  ORDER BY detail_trans_id DESC
                                  LIMIT 1
                              ) as temp
                          )");
        
		//select - update detail status
        $sql_new_status = "SELECT track_status_id FROM oc_track_details_trans 
                           WHERE track_id = '" . (int)$track_id . "' 
						   ORDER BY detail_trans_id DESC
                           LIMIT 1";
        $new_status_row = $this->db->query($sql_new_status)->row;
        $new_status = $new_status_row['track_status_id'];
        
       
        $this->db->query("UPDATE oc_track_details 
                          SET track_status_id = '" . (int)$new_status . "' 
                          WHERE track_id = '" . (int)$track_id . "'");
        
        // if  details  have the same status
        $results_by_status = $this->tracking->getDetailsStatusCount($track_id_group);
        $sql_total = "SELECT COUNT(*) as total 
                      FROM oc_track_details td 
					 
                      WHERE td.track_id_group = '" . (int)$track_id_group . "'";
        $total_details = $this->db->query($sql_total)->row;
        
        $flag_all_same = false;
        $group_status = 0;
        
        foreach ($results_by_status as $result) {
            // If all details have the same status
            if ($result['count'] == $total_details['total']) {
                $flag_all_same = true;
                $group_status = $result['track_status_id']; 
                break;
            }
        }
        
        // an ola details exoun allaksei
        if ($flag_all_same) {
            // tora to master_trans status
            $sql_current_master = "SELECT track_group_status_id FROM oc_track_master_trans 
                                   WHERE track_id_group = '" . (int)$track_id_group . "' 
                                   ORDER BY master_trans_id DESC
                                   LIMIT 1";
            $current_master_row = $this->db->query($sql_current_master)->row;
            
            // DELETE the last status from oc_track_master_trans
            $this->db->query("DELETE FROM oc_track_master_trans 
                              WHERE master_trans_id = (
                                  SELECT * FROM (
                                      SELECT master_trans_id 
                                      FROM oc_track_master_trans 
                                      WHERE track_id_group = '" . (int)$track_id_group . "' 
                                      ORDER BY master_trans_id DESC 
                                      LIMIT 1
                                  ) as temp
                              )");
            
            // select - update master status 
            $sql_new_master = "SELECT track_group_status_id FROM oc_track_master_trans 
                               WHERE track_id_group = '" . (int)$track_id_group . "' 
                               ORDER BY master_trans_id DESC
                               LIMIT 1";
            $new_master_row = $this->db->query($sql_new_master)->row;
            $new_master_status =  $new_master_row['track_group_status_id'];
            
         
            $this->db->query("UPDATE oc_track_master 
                              SET track_group_status_id = '" . (int)$new_master_status . "' 
                              WHERE track_id_group = '" . (int)$track_id_group . "'");
            
            $json['success'] = '<div class="alert alert-success alert-dismissible fade show" role="alert"> <strong>Επιτυχής επαναφορά!</strong> Το detail status άλλαξε από [' . $old_status . '] σε [' . $new_status . ']. Το master status ενημερώθηκε επίσης σε [' . $new_master_status . '].<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        } else {
            $json['success'] = '<div class="alert alert-warning alert-dismissible fade show" role="alert"> <strong>Επιτυχής επαναφορά!</strong> Το detail status άλλαξε από [' . $old_status . '] σε [' . $new_status . ']. Το master ΔΕΝ ενημερώθηκε γιατί τα details έχουν διαφορετικά status.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        
        $json['doctrn_id'] = $doctrn_data['topshop_doctrn_id'];
        $json['track_id'] = $doctrn_data['track_id'];
        $json['track_id_group'] = $doctrn_data['track_id_group'];
        $json['customer_from_name'] = $doctrn_data['customer_from_name'];
        $json['customer_to_name'] = $doctrn_data['customer_to_name'];
        $json['old_status'] = $old_status;
        $json['new_status'] = $new_status;
        $json['status_name'] = $this->tracking->getDetailStatusNameById($new_status);
        $json['master_updated'] = $flag_all_same;
    }

		$this->response->addHeader('Content-Type: application/json; charset=utf-8');
		$this->response->setOutput(json_encode($json, JSON_UNESCAPED_UNICODE));
	}
	
}
?>
