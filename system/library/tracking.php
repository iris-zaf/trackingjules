<?php
class Tracking {
	
	private $db;
	private $load;
	private $request;
	private $cache;
	private $session;
    private $url;
    private $config;
    private $log;
    private $customer;
    private $currency;
    private $registry;
	
	
	public function __construct($registry) {
	
		$this->session = $registry->get('session');
        $this->url = $registry->get('url');
		$this->db = $registry->get('db');	
        $this->config = $registry->get('config');
		// Log to new file
		$log = new Log('tracking.log');
		$registry->set('log', $log);
		//$log = new \Log('tracking.log');
        $this->log = $registry->get('log');
		$this->load = $registry->get('load');
		$this->request  = $registry->get('request');
		$this->cache  = $registry->get('cache');
        $this->customer = $registry->get('customer');
        $this->currency = $registry->get('currency');
        $this->registry = $registry;
		
	}
	
	public function insertMaster($data,$new_status=10) {
	
		$ip_address     = !empty($this->request->server['REMOTE_ADDR']) ? $this->request->server['REMOTE_ADDR'] : '';
		
		if (empty($this->customer->getId()))
		{
			#tote admin 
			$customer_id_added       = 38;     
		}else{
			$customer_id_added = (int)$this->customer->getId();
		}
		
		$sql = "
			INSERT INTO oc_track_master SET
				track_group_status_id = '" . (int)$new_status . "',
				customer_id_from      = '" . (int)$data['customer_id_from'] . "',
				metaforeas_id         = '" . (int)$data['metaforeas_id'] . "',
				customer_id_added     = '" . (int)$customer_id_added  . "',
				sxolia                = '" . $this->db->escape($data['sxolia']) . "',
				ypeuthinos_name       = '" . $this->db->escape($data['ypeuthinos_name']) . "',
				ip_address            = '" . $this->db->escape($ip_address) . "',
				
				metaforeas_voucher    = '" . $this->db->escape($data['metaforeas_voucher'] ?? '') ."',
				state                 = 1,
				date_added            = NOW()
			
		";
		
		$this->db->query($sql);
		$track_id_group = (int)$this->db->getLastId();
		
		return $track_id_group;
	}
	

	public function insertMasterHistory($track_id_group, $new_status , $detail_trans_id = 0 ) {
		
		$ip_address     = !empty($this->request->server['REMOTE_ADDR']) ? $this->request->server['REMOTE_ADDR'] : '';
		//sleep(1);
		//$date = date('Y-m-d H:i:s');
		// add 20 sec to now
		/*if ($new_status==1)
		{
			$duration = 0;
		}else{
			$duration = 0;
		}
		$date = date("Y-m-d H:i:s", strtotime("+$duration sec"));
		*/
		
		$sql = "
			INSERT INTO oc_track_master_trans SET
				track_id_group         = '" . (int)$track_id_group . "',
				customer_id            = '" . (int)$this->customer->getId() . "',
				track_group_status_id  = '" . $new_status  . "',
				ip_address             = '" . $this->db->escape($ip_address) . "',
				detail_trans_id  	   = '" . $detail_trans_id  . "',
				date_added             = NOW();
		";
		$this->db->query($sql);
		
		//update oc_track_master
		$this->db->query("
			UPDATE oc_track_master
			SET track_group_status_id = " . $new_status . ", 
				date_modified = NOW(),
				customer_id_modified     = '" . (int)$this->customer->getId() . "'
			WHERE track_id_group = " . (int)$track_id_group . "
		");
    
		$this->log->write('Tracking Master History: ' . (int)$track_id_group);
	}
	
	public function oristikopoisi_kai_apostoli_Voucher($track_id_group) 
	{
	
		// master history 
		$this->insertMasterHistory($track_id_group, 20 );
		
		$track_details = $this->getDetailsFromTrackIdGroup($track_id_group);
		//var_dump($track_details);exit;
		//detail history update
		foreach ($track_details as $detail) {
			$this->insertDetailHistory($detail['track_id'],$track_id_group, 20 );
		}
		
	}

	public function getTrackDetail($barcode_scan) 
	{
		if (strpos($barcode_scan, 'HB-') !== false )
		{
			$sql = "SELECT
						tm.mega_voucher as voucher_courier,
						tm.customer_id_from,
						tm.metaforeas_id,
						tm.track_id_group,
						td.*,
						(SELECT group_concat(barcode_scan)  FROM `oc_track_details` where track_id_group =tm.track_id_group ) as packlist_of_pl1,
						CONCAT( c1.firstname, ' ', c1.lastname ) AS customer_from_name,
						CONCAT( c2.firstname, ' ', c2.lastname ) AS customer_to_name,
						c2.topshop_store_id AS topshop_store_id,
						tpd.track_group_status_name AS status_name,
						tm.track_group_status_id AS track_status_id,
						tm.mega_hub_id_to ,
						td.customer_id_to,
						tm.date_added,
						2 as no_api,
						0 as wms_id,
						tm.mega_voucher as voucher_courier_code,
						'zakcret-hub' as voucher_courier_name
						
						
					FROM
						oc_track_master tm
						LEFT JOIN oc_track_details td  ON td.track_id_group = tm.track_id_group
						LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
						LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
						LEFT JOIN oc_track_param_master_status tpd ON tpd.track_group_status_id = tm.track_group_status_id 
					WHERE tm.mega_voucher = '" . $this->db->escape($barcode_scan) . "' 
					ORDER BY tm.track_id_group DESC LIMIT 1
			";
			
		}else{
			
			$sql = "SELECT 
					td.*,
					tm.customer_id_from,
					tm.metaforeas_id,
					CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
					
					CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
					c2.topshop_store_id as topshop_store_id,
					tpd.track_status_name as status_name,
					tta.ap_xwros_to
				FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
				LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to 
				LEFT JOIN oc_track_param_details_status tpd ON tpd.track_status_id = td.track_status_id
				LEFT JOIN oc_track_topshop_apostoles tta ON tta.doctrn_id = td.barcode_scan
				WHERE 
					(td.barcode_scan = '" . $this->db->escape($barcode_scan) . "' OR td.aberon_wms_id='" . $this->db->escape($barcode_scan) . "') 
				ORDER BY track_id DESC LIMIT 1
			";
		}
		//echo $sql;exit;
		$query = $this->db->query($sql);
		return $query->row;
	}
	
	public function getMegaCourier($barcode_scan) {
	$sql = "SELECT 
				td.*,
				tm.customer_id_from,
				tm.metaforeas_id,
				CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
				
				CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
				c2.topshop_store_id as topshop_store_id,
				tpd.track_status_name as status_name,
				tta.ap_xwros_to
			FROM oc_track_details td
			LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
			LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
			LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to 
			LEFT JOIN oc_track_param_details_status tpd ON tpd.track_status_id = td.track_status_id
			LEFT JOIN oc_track_topshop_apostoles tta ON tta.doctrn_id = td.barcode_scan
			WHERE td.voucher_courier = '" . $this->db->escape($barcode_scan) . "'
			LIMIT 1
		";
	
		$query = $this->db->query($sql);
		return $query->rows;
	}
	
	public function getDetailStatusNameById($status_id) {
		$sql = "SELECT track_status_name 
				FROM oc_track_param_details_status 
				WHERE track_status_id = '" . (int)$status_id . "'";
		
		$query = $this->db->query($sql);
		
		return $query->row['track_status_name'];
	}
	
	public function getMasterStatusNameById($status_id) {
		$sql = "SELECT track_group_status_name 
				FROM oc_track_param_master_status 
				WHERE track_group_status_id = '" . (int)$status_id . "'";
		
		$query = $this->db->query($sql);
		
		return $query->row['track_group_status_name'];
	}
	
	
	public function getDetailsStatusCount($track_id_group) {
		
	
		$sql = "SELECT
						td.track_status_id,
						td.track_id_group,
						tpds.track_status_name AS track_status_name ,
						count(*) as count
					FROM
						`oc_track_details` td
						INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					WHERE
						1 = 1 
						AND td.track_id_group = '".(int)$track_id_group ."'
						GROUP BY td.track_status_id 
						ORDER BY tpds.track_status_id";
				
		return $this->db->query($sql)->rows;
	}
	
	public function checkDetailsStatusOloklirwthikeMegaVoucher($track_id_group) {
		
		$results_by_status = $this->getDetailsStatusCount($track_id_group );
		//var_dump($results_by_status);exit;
		$sql_total = "SELECT count(*)  as total 
						FROM `oc_track_details` td 
						WHERE td.track_id_group = '".(int)$track_id_group ."'";
						
		$total_details = $this->db->query($sql_total)->row;
		$flag_completed = false;
		
		foreach ($results_by_status as $result)
		{
			//var_dump($result);
			if (($result['track_status_id'] == 40 || $result['track_status_id'] == 200 || $result['track_status_id'] == 40) && $result['count'] == $total_details['total'] )
			{
				//var_dump('mesa');exit;
				$flag_completed = true;
				break;
			}
			
		}
		//var_dump('flag_completed)',$flag_completed);exit;
		return $flag_completed;
	}
	
	public function checkDetailsStatusOloklirwthike($track_id_group,$topshop_pl1=0) {
		
		$results_by_status = $this->getDetailsStatusCount($track_id_group, $topshop_pl1 );
		$sql_total = "SELECT count(*) - $topshop_pl1 as total 
						FROM `oc_track_details` td 
						WHERE td.track_id_group = '".(int)$track_id_group ."'";
						
		$total_details = $this->db->query($sql_total)->row;
	
		$flag_completed = false;
		//var_dump($results_by_status);exit;
		foreach ($results_by_status as $result)
		{
			//var_dump($result);
		if (($result['track_status_id'] == 200 || $result['track_status_id'] == 40 ||  $result['track_status_id'] == 50) && $result['count'] == $total_details['total'] )
			{
				//var_dump('mesa');exit;
				$flag_completed = true;
				break;
			}
			
		}
		//var_dump('flag_completed)',$flag_completed);exit;
		return $flag_completed;
	}
	
	public function checkDetailsStatusAkyrothike($track_id_group) {
		
		$results_by_status = $this->getDetailsStatusCount($track_id_group);

		$sql_total = "SELECT count(*) as total 
						FROM `oc_track_details` td 
						WHERE td.track_id_group = '".(int)$track_id_group ."'";
						
		$total_details = $this->db->query($sql_total)->row;
		//var_dump($total_details);
		$flag_completed = false;
		
		foreach ($results_by_status as $result)
		{
			//var_dump($result);
			if ($result['track_status_id'] == 120 && $result['count'] == $total_details['total'] )
			{
				//var_dump('mesa');exit;
				$flag_completed = true;
				break;
			}
			
		}
		//var_dump('flag_completed)',$flag_completed);exit;
		return $flag_completed;
	}
	public function checkDetailsStatusParalifthike($track_id_group) {
		
		$results_by_status = $this->getDetailsStatusCount($track_id_group);

		$sql_total = "SELECT count(*) as total 
						FROM `oc_track_details` td 
						WHERE td.track_id_group = '".(int)$track_id_group ."'";
						
		$total_details = $this->db->query($sql_total)->row;
		//var_dump($total_details);exit;
		$flag_completed = false;
		
		foreach ($results_by_status as $result)
		{
			
			if ($result['track_status_id'] == 100  && $result['count'] == $total_details['total'] )
			{
				
				$flag_completed = true;
				break;
			}
			
		}
		//var_dump('flag_completed)',$flag_completed);exit;
		return $flag_completed;
	}
	public function checkDetailsStatusParalifthikeAfter($track_id_group) {
	
	$results_by_status = $this->getDetailsStatusCount($track_id_group);

	$sql_total = "SELECT count(*) as total 
					FROM `oc_track_details` td 
					WHERE td.track_id_group = '".(int)$track_id_group ."'";
					
	$total_details = $this->db->query($sql_total)->row;
	//var_dump($total_details);exit;
	$flag_completed = false;
	
	foreach ($results_by_status as $result)
	{
		
		if ($result['track_status_id'] == 200  && $result['count'] == $total_details['total'] )
		{
			
			$flag_completed = true;
			break;
		}
		
	}
	//var_dump('flag_completed)',$flag_completed);exit;
	return $flag_completed;
	}
	
	public function getPendingDetails($track_id_group) {
    $sql = "SELECT 	* FROM oc_track_details           
            WHERE track_id_group = ".$track_id_group."
            AND track_status_id != 200
            ORDER BY track_id";
            
		return $this->db->query($sql)->rows;
	}
	
	public function getDetailsFromTrackIdGroup($track_id_group) {
		
		$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						td.* 
						FROM `oc_track_details` td ";
			
		$sql .= " 	INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					INNER JOIN oc_customer c1 ON c1.customer_id=td.customer_id_to ";
					
		$sql .= " WHERE 1=1 ";
		$sql .= " AND td.track_id_group = ".(int)$track_id_group;
		//echo $sql;exit;
		
		return $this->db->query($sql)->rows;

	}
	
	// UPDATED: Now accepts index parameter to get correct customer_id from array
	public function insertDetail($track_id_group, $docid, $data, $new_status=10, $index=0) {
	
		$check = $this->db->query("SELECT branch_id_to,(SELECT customer_id FROM oc_customer WHERE topshop_store_id = a.branch_id_to LIMIT 1) as check_customer_id_to_swsto FROM oc_track_topshop_apostoles a WHERE a.doctrn_id ='".$docid ."' and a.packlist_of_pl1=0 and a.wms_id =0")->row;
	
		if (isset($check['branch_id_to']) && !empty($check['branch_id_to']) && $check['check_customer_id_to_swsto'] != $data['customer_id_to'][$index])
		{
			$customer_id_to = $check['check_customer_id_to_swsto'];
			//var_dump('1',$customer_id_to);exit;
		}else{
			$customer_id_to = isset($data['customer_id_to'][$index]) ? (int)$data['customer_id_to'][$index] : 0;
			//var_dump('2',$customer_id_to);exit;
		}
			
		$voucher_courier = isset($data['voucher_courier'][$index]) ? $data['voucher_courier'][$index] : null;
		$packlist_of_pl1 = isset($data['packlist_of_pl1'][$index]) ? $data['packlist_of_pl1'][$index] : null;
		$no_api = isset($data['no_api']) ? $data['no_api'] : 0;
		# ΑΝ ΕΙΝΑΙ Ο ΧΡΗΣΤΗΣ ΑΠΟΘΗΚΗ Γ , ΨΑΧΝΕΙ ΜΕ ABERON
		if ( (int)$this->customer->getGroupId() == 5 || (int)$this->customer->getGroupId() == 4 )
		{
			//periptosi pollaplo HB
			if (strpos($docid, 'HB-') !== false ){
				$aberon_wms_id 		= $docid;
				$result = $this->db->query("SELECT * FROM oc_track_topshop_apostoles a WHERE a.extrastring1 ='".trim($docid) ."' and a.wms_id >0")->row;
				//var_dump( $result);exit;
				$topshop_doctrn_id 	= $docid;
				$barcode_scan 	= $result['doctrn_id'];
			}
			//mono deltio
			else{
				$aberon_wms_id 	= 0;
				$topshop_doctrn_id 	= $barcode_scan = $docid;
			}
		}else{
			$aberon_wms_id 	= 0;
			$topshop_doctrn_id 	= $barcode_scan = $docid;
		}
		
		$topshop_pl1 = 0;
		
		if ( (int)$this->customer->getGroupId() == 4 && empty($voucher_courier) && $new_status == 10)
		{
			$voucher_courier = 'HB-';
		}
		
		if (empty($packlist_of_pl1))
		{
			$sql = "
				INSERT INTO oc_track_details SET
					track_id_group    	= '" . (int)$track_id_group . "',
					track_status_id   	= '" . (int)$new_status . "',
					customer_id_to   	= '" . $customer_id_to . "',
					barcode_scan  		= '" . $this->db->escape(trim($barcode_scan)) . "',
					voucher_courier  	= '" . $this->db->escape($voucher_courier) . "',
					topshop_doctrn_id 	= '" . $topshop_doctrn_id . "',
					aberon_wms_id 		= '" . $aberon_wms_id . "',
					no_api 				= '" . (int)$no_api . "',
					topshop_pl1 		= '" . (int)$topshop_pl1 . "',
					packlist_of_pl1 	= null,
					date_added        	= NOW()
			";
			$this->db->query($sql);
			//var_dump($sql);exit;
			$detail_track_id = (int)$this->db->getLastId();
			$this->insertDetailHistory($detail_track_id, $track_id_group,  10);
		}
		
		if (!empty($packlist_of_pl1))
		{
			$topshop_pl1 = $barcode_scan;
			#periptwsi MEGA HB
			if ( (int)$this->customer->getGroupId() == 4 &&  $new_status==10)
			{
				 $barcode_scan = $voucher_courier;
				 $no_api = 3;
			}
			//var_dump($no_api);exit;
			$sql = "
				INSERT INTO oc_track_details SET
					track_id_group    	= '" . (int)$track_id_group . "',
					track_status_id   	= '" . (int)$new_status . "',
					customer_id_to   	= '" . $customer_id_to . "',
					barcode_scan  		= '" . $this->db->escape(trim($barcode_scan)) . "',
					voucher_courier  	= '" . $this->db->escape($voucher_courier) . "',
					topshop_doctrn_id 	= '" . $topshop_doctrn_id . "',
					aberon_wms_id 		= '" . $aberon_wms_id . "',
					no_api 				= '" . (int)$no_api . "',
					topshop_pl1 		= '" . $this->db->escape($topshop_pl1) . "',
					packlist_of_pl1  	= '" . $this->db->escape($packlist_of_pl1) . "',
					date_added        	= NOW()
			";
			//echo $sql;exit;
			$this->db->query($sql);
			$detail_track_id = (int)$this->db->getLastId();
			$this->insertDetailHistory($detail_track_id, $track_id_group,  10);
			
			$packlists_ids = explode(",",$packlist_of_pl1);
			foreach ($packlists_ids as $pack_id)
			{
				$sql = "INSERT INTO oc_track_details SET
							track_id_group    	= '" . (int)$track_id_group . "',
							track_status_id   	= '" . (int)$new_status . "',
							customer_id_to   	= '" . $customer_id_to . "',
							barcode_scan  		= '" . $this->db->escape(trim($pack_id)) . "',
							voucher_courier  	= '" . $this->db->escape($voucher_courier) . "',
							topshop_doctrn_id 	= '" . $topshop_doctrn_id . "',
							aberon_wms_id 		= '" . $aberon_wms_id . "',
							no_api 				= '" . (int)$no_api . "',
							topshop_pl1 		= '" . $this->db->escape($topshop_pl1) . "',
							packlist_of_pl1  	= null,
							date_added        	= NOW()
				";
				$this->db->query($sql);
				$detail_track_id = (int)$this->db->getLastId();
				$this->insertDetailHistory($detail_track_id, $track_id_group,  10);
				
			}
		}
		return $detail_track_id;
	}
	

	public function insertDetailHistory($detail_track_id, $track_id_group, $new_status,$date_added=null) {

		// initial history row as created=1
		$ip_address     			= !empty($this->request->server['REMOTE_ADDR']) ? $this->request->server['REMOTE_ADDR'] : '';
		$customer_id_added        = 0;
		$customer_group_id_added  = 0;
		if (isset($this->customer) && $this->customer->isLogged()) {
			$customer_id_added       = (int)$this->customer->getId();
			$customer_group_id_added = (int)$this->customer->getGroupId();
		} elseif (isset($this->user) && $this->user->isLogged()) {
			$customer_id_added       = (int)$this->user->getId();     
			$customer_group_id_added = 6 ;                            
		}
		if ($customer_id_added==0)
		{
			#tote admin 
			$customer_id_added       = 38;     
			$customer_group_id_added = 6 ;    
		}

		/*$sql = "
			INSERT INTO oc_track_details_trans SET
				track_id          			= '" . (int)$detail_track_id . "',
				track_id_group    			= '" . (int)$track_id_group . "',
				track_status_id   			= '" . $new_status . "',
				customer_id_added    		= '" .  $customer_id_added . "',
				customer_group_id_added    	= '" .  $customer_group_id_added . "',
				ip_address        			= '" . $this->db->escape($ip_address) . "',
				date_added        			= NOW()
		";*/
		
		/*ALTER TABLE `trackingzakcret_trackingdb`.`oc_track_details_trans` 
ADD UNIQUE INDEX `unique_trans`(`track_id`, `track_id_group`, `track_status_id`, `customer_id_added`, `customer_group_id_added`, `ip_address`);*/
		if (empty($date_added))
		{
			$sql = "INSERT INTO oc_track_details_trans SET
				track_id                    = '" . (int)$detail_track_id . "',
				track_id_group              = '" . (int)$track_id_group . "',
				track_status_id             = '" . (int)$new_status . "',
				customer_id_added           = '" . (int)$customer_id_added . "',
				customer_group_id_added     = '" . (int)$customer_group_id_added . "',
				ip_address                  = '" . $this->db->escape($ip_address) . "',
				date_added                  = NOW()
			ON DUPLICATE KEY UPDATE
				track_status_id             = '" . (int)$new_status . "',
				customer_id_added           = '" . (int)$customer_id_added . "',
				customer_group_id_added     = '" . (int)$customer_group_id_added . "',
				ip_address                  = '" . $this->db->escape($ip_address) . "'";
		}else{ #case GL COURIER
			$sql = "INSERT INTO oc_track_details_trans SET
				track_id                    = '" . (int)$detail_track_id . "',
				track_id_group              = '" . (int)$track_id_group . "',
				track_status_id             = '" . (int)$new_status . "',
				customer_id_added           = '" . (int)$customer_id_added . "',
				customer_group_id_added     = '" . (int)$customer_group_id_added . "',
				ip_address                  = '" . $this->db->escape($ip_address) . "',
				date_added                  = '" . $this->db->escape($date_added) . "'
			ON DUPLICATE KEY UPDATE
				track_status_id             = '" . (int)$new_status . "',
				customer_id_added           = '" . (int)$customer_id_added . "',
				customer_group_id_added     = '" . (int)$customer_group_id_added . "',
				ip_address                  = '" . $this->db->escape($ip_address) . "'";
			
		}
		//var_dump($sql);exit;
		$this->db->query($sql);
		$detail_trans_id = $this->db->getLastId();
        //update oc_track_details
        $this->db->query("
            UPDATE oc_track_details
					SET track_status_id = '" . $new_status . "',
					date_modified = NOW()
					WHERE 
						track_id = " . (int)$detail_track_id . " 
						AND track_id_group = '" . (int)$track_id_group . "'
        ");
		
		$this->log->write('Tracking Detail History: ' . (int)$detail_track_id.' detail_trans_id:'.$detail_trans_id);
		
		
		$sql_arxiko_master_voucher = "select voucher_courier as master_voucher_courier,barcode_scan from oc_track_details where track_id = " . (int)$detail_track_id . " AND track_id_group = '" . (int)$track_id_group . "' AND no_api=2 and voucher_courier like 'HB-%.%'";
		$found_master_voucher = $this->db->query($sql_arxiko_master_voucher)->row;
		if (isset($found_master_voucher) && !empty($found_master_voucher))
		{
			$found_master_voucher_arxiko = explode('.',$found_master_voucher['master_voucher_courier']);
			if (isset($found_master_voucher_arxiko[1]) && !empty($found_master_voucher_arxiko[1]))
			{
				$arxiko_master_voucher = $found_master_voucher_arxiko[1];
				$arxiko_barcode_scan = $found_master_voucher['barcode_scan'];
			
				$sql_gia_arxiko_master_voucher = "SELECT track_id,track_id_group FROM oc_track_details WHERE no_api=1 AND voucher_courier='".$arxiko_master_voucher."' AND barcode_scan='".$arxiko_barcode_scan."' AND track_status_id=40";
				
				if(isset($sql_gia_arxiko_master_voucher['track_id']) && !empty($sql_gia_arxiko_master_voucher['track_id']))
				{

					$found_arxiko_master_voucher = $this->db->query($sql_gia_arxiko_master_voucher)->row;			
					$sql = "
						INSERT INTO oc_track_details_trans SET
							track_id          			= '" . (int)$found_arxiko_master_voucher['track_id'] . "',
							track_id_group    			= '" . (int)$found_arxiko_master_voucher['track_id_group'] . "',
							track_status_id   			= '" . $new_status . "',
							customer_id_added    		= '" .  $customer_id_added . "',
							customer_group_id_added    	= '" .  $customer_group_id_added . "',
							ip_address        			= '" . $this->db->escape($ip_address) . "',
							date_added        			= NOW()
					";
				
					$this->db->query($sql);
					$detail_trans_id = $this->db->getLastId();
					//update oc_track_details
					if ($new_status==200)
					{
						$this->db->query("
							UPDATE oc_track_details
									SET track_status_id = '" . $new_status . "',
									date_modified = NOW()
									WHERE 
										track_id = " . (int)$found_arxiko_master_voucher['track_id'] . " 
										AND track_id_group = '" . (int)$found_arxiko_master_voucher['track_id_group'] . "' AND track_status_id = 40 and no_api=1");
					}else{
						$this->db->query("
							UPDATE oc_track_details
									SET track_status_id = '" . $new_status . "',
									date_modified = NOW()
									WHERE 
										track_id = " . (int)$found_arxiko_master_voucher['track_id'] . " 
										AND track_id_group = '" . (int)$found_arxiko_master_voucher['track_id_group'] . "' AND track_status_id > 40 and no_api=1");
					}
						/*var_dump("UPDATE oc_track_details
								SET track_status_id = '" . $new_status . "',
								date_modified = NOW()
								WHERE 
									track_id = " . (int)$found_arxiko_master_voucher['track_id'] . " 
									AND track_id_group = '" . (int)$found_arxiko_master_voucher['track_id_group'] . "' AND track_status_id > 40");exit;*/
					$this->log->write('Tracking Master Voucher Detail History: ' . (int)$found_arxiko_master_voucher['track_id'].' detail_trans_id:'.$detail_trans_id);
					
					$check_completed = $this->checkDetailsStatusOloklirwthike($found_arxiko_master_voucher['track_id_group']);
							
					//var_dump($check_completed);exit;
					if ($check_completed == true )
					{
						#an nai tote oloklirwthike
						$this->insertMasterHistory($found_arxiko_master_voucher['track_id_group'], 200 , $detail_trans_id);
					
					}else{
						$this->insertMasterHistory($found_arxiko_master_voucher['track_id_group'], 150 , $detail_trans_id);
					}
				}else{
					$detail_trans_id =0;
				}
			}
			
		}
		
		return $detail_trans_id;
	}
	
	public function getTrackMasterStatuses() 
	{
		
		$track_group_status_data = $this->cache->get('track_group_statuses');

		if (!$track_group_status_data) {
			$query = $this->db->query("SELECT track_group_status_id, track_group_status_name FROM " . DB_PREFIX . "track_param_master_status WHERE 1=1 ORDER BY sort_order,track_group_status_id");

			$track_group_status_data = $query->rows;

			$this->cache->set('track_group_statuses', $track_group_status_data);
		}
		//var_dump($track_group_status_data);
		return $track_group_status_data;
		
	}
	

	public function getTrackDetailsStatuses() 
	{

		$track_detail_data = $this->cache->get('track_detail_statuses');

		if (!$track_detail_data) {
			$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "track_param_details_status WHERE 1=1 ORDER BY sort_order,track_status_id");

			$track_detail_data = $query->rows;

			$this->cache->set('track_detail_statuses', $track_detail_data);
		}
		//var_dump($track_detail_data);
		return $track_detail_data;
		
	}
	
	public function getMetaforeis() 
	{

		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "track_param_metaforeas WHERE status = 1 ");

		return $query->rows;
		
	}
	
	public function getCustomers() 
	{

		$customers_data = $this->cache->get('customers_data');

		if (!$customers_data) {
			$query = $this->db->query("SELECT customer_id,concat(firstname,' ',lastname) as name FROM " . DB_PREFIX . "customer WHERE 1=1 ORDER BY concat(firstname,' ',lastname)");

			$customers_data = $query->rows;

			$this->cache->set('customers_data', $customers_data);
		}
		//var_dump($track_detail_data);
		return $customers_data;
		
	}
	public function getCustomer($customer_id) 
	{
		$query = $this->db->query("SELECT *,concat(firstname,' ',lastname) as fullname FROM " . DB_PREFIX . "customer WHERE 1=1 and customer_id=".(int)$customer_id);

	
		//var_dump($track_detail_data);
		return $query->row;
		
	}
	public function getCustomerIdFromTopshopStoreId($topshop_store_id) {
		$sql = "SELECT * FROM " . DB_PREFIX . "customer 
				WHERE topshop_store_id = '" . $this->db->escape($topshop_store_id) . "'
				";
		
		$query = $this->db->query($sql);
		
		return $query->row;
	}
	
	public function like_match($pattern, $subject)
	{
		$pattern = str_replace('%', '.*', preg_quote($pattern, '/'));
		return (bool) preg_match("/^{$pattern}$/i", $subject);
	}
	
	
	public function callApi($url='', $request_type='GET', $data=array(), $custom_headers=array(), $encode_type='json')
	{
		if (empty($custom_headers)) {
			$headers = array(
				'Accept: application/json',
				'Content-Type: application/json',
				'cache-control: no-cache'
			);
		} else {
			$headers = $custom_headers;
		}
		
		$ch = curl_init();
		


		$api_response = curl_exec($ch); //already decoded
		
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_VERBOSE, 1);
		curl_setopt($ch, CURLINFO_HEADER_OUT, true);
		//case we want to return as array
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 360); 
		//curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1); 
		curl_setopt($ch, CURLOPT_TIMEOUT, 360);
		
		if ($request_type != 'GET') {
			curl_setopt($ch, CURLOPT_POST, true);

			if ($request_type == 'PUT') {
				curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
			}
			
			if (!empty($data)) {
				if ($encode_type === 'form') {
					curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
				} else {
					curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
				}
			}
		}
	
		$api_response = curl_exec($ch);
		
		$http_code = '';
		if (!curl_errno($ch)) {
			$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		}
		
		$err = curl_error($ch);
		curl_close($ch);
		
		$this->addlog("cURL Call Url #:" . $url );
		$decodedData = json_decode(json_encode($data), true); // true for associative array
		$this->addlog("cURL Send Data #: " . json_encode($decodedData, JSON_UNESCAPED_UNICODE));
	
		if ($err) {
			$this->addlog("cURL Error #:" . $err);
		} else {
			$this->addlog("cURL Response Data #:". $api_response);
		}
//var_dump($api_response,$err);exit;
		$response_data = array(
			'http_code' => $http_code,
			'data'      => json_decode($api_response, true),
			'raw'       => $api_response,
		);
		
		return $response_data;
	}
	
	//GT 
    public function callGenikiMetaforiki($voucher_courier = '')
	{
		$return_data = [
			'voucher_courier'   	=> $voucher_courier,
			'delivered'   			=> 0,
			'http_code'   			=> 500,
			'status_text' 			=> '',
			'response'    			=> null,
		];
		//var_dump($return_data);exit;
		if ($voucher_courier =='') {
			$return_data['status_text'] = 'Empty voucher_courier number';
			return $return_data;
		}

		try {
			$soap = new \SoapClient('https://voucher.taxydromiki.gr/JobServices.asmx?wsdl', [
				'cache_wsdl' => WSDL_CACHE_NONE,
				'exceptions' => true,
			]);

			$auth = $soap->Authenticate([
				'sUsrName'       => 'zakpk',
				'sUsrPwd'        => 'kret$$076',
				'applicationKey' => '4C132754-5A8F-4A23-8E70-541ABE75F08F',
			]);

			$authKey = (string)$auth->AuthenticateResult->Key;

			// API call
			$url = 'https://voucher.taxydromiki.gr/JobServices.asmx/TrackAndTrace'
				 . '?authKey=' . urlencode($authKey)
				 . '&voucherNo=' . urlencode($voucher_courier)
				 . '&language=en';

			//$response_data = $this->callApi($url, 'GET');
			//$return_data['http_code'] = $response_data['http_code'];
			//$return_data['response']  = $response_data['raw'];
			//$xmlStr = isset($response_data['raw']) ? (string)$response_data['raw'] : '';
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Accept: application/xml, text/xml, */*'
			));

			$xmlStr = curl_exec($ch);
			$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
			curl_close($ch);

			$return_data['http_code'] = $http_code;
			$return_data['response'] = $xmlStr;
			 if (empty($xmlStr)) {
				$return_data['status_text'] = 'Empty response from API';
				return $return_data;
			}
			// --- SIMPLE XML HANDLING (no namespaces) ---
		
			$xml    = simplexml_load_string($xmlStr);
			if ($xml === false) {
				$return_data['status_text'] = 'Λάθος μορφή XML';
				return $return_data;
			}

			// Detect "Return to sender"
			$return_to_sender = false;
			if (isset($xml->Checkpoints)) {
				foreach ($xml->Checkpoints->Checkpoint ?? [] as $checkpoint) {
					if ((string)$checkpoint->Status === 'Return to sender') {
						$return_to_sender = true;
						break;
					}
				}
			}
			$departure_from_service = false;
			if (isset($xml->Checkpoints)) {
				foreach ($xml->Checkpoints->Checkpoint ?? [] as $checkpoint) {
					if ((string)$checkpoint->Status === 'Departure from Service Point') {
						$departure_from_service = true;
						break;
					}
				}
			}

			// Delivered flag
			$delivered = 0;
			if (isset($xml->Status) && (string)$xml->Status === 'DELIVERED' && $return_to_sender === false) {
				$delivered = 1; // delivered to customer

			}
			if (isset($xml->Status) && (string)$xml->Status === 'DELIVERED' && $return_to_sender === true) {
				$delivered = 2; // returned to sender
			}

			// Optional: show the latest checkpoint message/status, else show Status/Result
			$lastNote = '';
			if (isset($xml->Checkpoints)) {
				foreach ($xml->Checkpoints->Checkpoint ?? [] as $checkpoint) {
					$msg = trim((string)$checkpoint->Message);
					$st  = trim((string)$checkpoint->Status);
					if ($msg !== '')
					{
						$lastNote = $msg;
					}
					elseif ($st !== '')
					{
						$lastNote = $st;
					}
					
				}
			}
			
			$result = isset($xml->Result) ? (string)$xml->Result : '';
			//$this->log->write('result geniki taxydromiki' . $result);
			$status = isset($xml->Status) ? (string)$xml->Status : '';
			//var_dump($status);exit;
			$return_data['delivered']   			= $delivered;
			$return_data['departure_from_service']   = $departure_from_service;
			$return_data['status_text'] = $lastNote !== '' ? $lastNote : ('Status=' . $status . ', Result=' . $result);
			return $return_data;

		} catch (\Throwable $e)
		{
			 $return_data['status_text'] = 'Exception: ' . $e->getMessage();
			return $return_data;
		}
	}
	 // GL
	public function callGLMetaforiki($voucher_courier = '')
	{
		//$url = 'http://mobile.megafrost.gr/api/CustomerDetails/GetVouchersTrackingInfo';
		$url = 'https://courierapi.binarytree.gr/api/CustomerDetails/GetVouchersTrackingInfo';
		$metaforeas_id = $this->request->get['metaforeas_id'];
		if($metaforeas_id == 2 ){
			$headers = [
				
				'Content-Type: application/json',
				'CompanyAPIkey: 1ZFVeu04nsORtc5kD2u8Gkk4rWRNsE1NVY2',
				'PartnerSubscriptionKey: NMpnJVceMNtkPrE7nEjcCNO8wfaHH4Iq6Ci',
				'PartnerCode: ZAK',
				'Username: GLUser1',
				'Password: binary',
			];
		}
		elseif ( $metaforeas_id == 4 )
		{
			$headers = [
				
				'Content-Type: application/json',
				'CompanyAPIkey: ZTwsaKNdpnAznhqpu0kUohaN6SMCJZWT9ET',
				'PartnerSubscriptionKey: ZAkreqRepnJVceThR3nXtyWKgEymFGd7OFa',
				'PartnerCode: ZKC',
				'Username: GLUser1',
				'Password: binary',
			];
		}
		//var_dump($headers);exit;
		$request_data = [
			'VoucherNumber' => [$voucher_courier]
		];

		$return_data = [
			'delivered'   => 0,
			'http_code'   => 500,
			'response'    => 'Δεν έγινε κλήση GL',
			'status_text' => 'Δεν υπάρχει το voucher_number'
		];

		if (!empty($voucher_courier)) {
		
			$response_data = $this->callApi($url, 'POST', $request_data, $headers);
			$status_text = 'Δεν βρέθηκε status';
			$delivered   = 0;
			$data = $response_data['data'];
			//var_dump($response_data);exit;
			if (isset($data['voucherInfos']) && is_array($data['voucherInfos'])) 
			{
				foreach ($data['voucherInfos'] as $row)
				{
					$code = (string)($row['statuscode'] ?? '');
					$description = (string)($row['statusdescription'] ?? '');
					
					if (!empty($description))
					{
						$delivered   = 0;
						$status_text = $description;
					}
					if ($code === '4000')
					{
						$delivered   = 1;
						$status_text = 'ΠΑΡΑΔΟΣΗ ΣΕ ΠΕΛΑΤΗ';
						break;
					}
					
					
					if ($code === '8000') 
					{
						$delivered   = 2;
						$status_text = 'ΕΠΙΣΤΡΟΦΗ ΣΤΟΝ ΕΝΤΟΛΕΑ';
						break;
					}
					if ($code === '3100')
					{
						$delivered   = 3;
						$status_text = 'PICKING Δρομολόγησης';
						break;
					}
					if ($code === '1000')
					{
						$delivered   = 4;
						$status_text = 'ΕΝΤΟΛΗ ΠΑΡΑΛΑΒΗΣ';
						break;
					}
					if ($code === '2000')
					{
						$delivered   = 5;
						$status_text = 'ΠΑΡΑΛΑΒΗ ΑΠΟ ΣΥΝΕΡΓΑΤΗ';
						break;
					}
				}
			}
			$return_data = [
				'delivered'   => $delivered,
				'http_code'   => (int)$response_data['http_code'],
				'response'    => $data,
				'status_text' => $status_text
			];
		}
		//$this->log->write('return_data gl: ' . $return_data);
		return $return_data;
	}
	
	public function callCCMetaforiki($voucher_courier = '')
	{
		$url = 'https://platform.courier.gr/ccservice/api/Tracking';
		$headers = [
			'Accept: application/json',
			'Content-Type: application/x-www-form-urlencoded',		
		];
		
		$return_data = [
			'delivered'   => 0,
			'http_code'   => 500,
			'response'    => 'Δεν έγινε κλήση CC',
			'status_text' => 'Δεν υπάρχει το voucher_courier'
		];
		
		if (!empty($voucher_courier))
		{
			$response_data = $this->callApi($url, 'POST', ['Identifier' => $voucher_courier], $headers, 'form');	
		
			$delivered = 0;
			$status_text = 'Δεν βρέθηκε status';
			$data = $response_data['data'];
			
			if (isset($data['TrackingList']) && !empty($data['TrackingList'])) 
			{
				
				foreach ($data['TrackingList'] as $row) {
					$status = (int)($row['Status'] ?? 0);
					$note   = (string)($row['Note'] ?? '');
					$type   = (string)($row['Type'] ?? '');
					
					if (!empty($note)) {
						$status_text = $note;
					}
					
					if ($status == 29) {
						$delivered = 1;
						$status_text = 'Η αποστολή παραδόθηκε στον παραλήπτη';
						break; 
					}
					
					
					if ($type === 'PODFailure' || strpos($note, 'Επιστράφηκε στον αποστολέα') !== false) {
						$delivered = 2;
						$status_text = 'Επιστροφή στον αποστολέα';
						break;
					}
					
					if ($status == 8 || $status == 21 || $status == 1 || $status == 24 ) {
						$delivered = 3;
						$status_text = 'Η αποστολή παραδόθηκε την courier center.';
						break; 
					}
				}
			}
			//var_dump($response_data);exit;
			$return_data = [
				'delivered'   => $delivered,
				'http_code'   => (int)$response_data['http_code'],
				'response'    => $data,
				'status_text' => $status_text
			];
		}
		//$this->log->write('return_data cc: ' . print_r($return_data, true));
		
		return $return_data;
	}
	
	public function getDetailCurrentStatus($track_id) {

		$sql = "
			SELECT 
				td.track_status_id,
				tdt.detail_trans_id
			FROM oc_track_details td
			LEFT JOIN oc_track_details_trans tdt 
				ON tdt.track_id = td.track_id
			WHERE td.track_id = '" . (int)$track_id . "'
			ORDER BY tdt.detail_trans_id DESC
			LIMIT 1
		";

		$result = $this->db->query($sql);
		
		return [
			'track_status_id'  => isset($result->row['track_status_id']) ? (int)$result->row['track_status_id'] : 0,
			'detail_trans_id'  => isset($result->row['detail_trans_id']) ? (int)$result->row['detail_trans_id'] : 0
		];
	}

	public function getMasterCurrentStatus($track_id_group) {
		$sql = "SELECT track_group_status_id 
				FROM oc_track_master 
				WHERE track_id_group = '" . (int)$track_id_group . "'
				LIMIT 1";
		
		$result = $this->db->query($sql);

		return $result->row['track_group_status_id'];
	}
	//add error logs 
	public function getIpAddress(){
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP'))
			$ipaddress = getenv('HTTP_CLIENT_IP');
		else if(getenv('HTTP_X_FORWARDED_FOR')){
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
			if ($first_ip_in_list = stristr($ipaddress, ',', true)){
				$ipaddress = $first_ip_in_list;
			}
		}else if(getenv('HTTP_X_FORWARDED'))
			$ipaddress = getenv('HTTP_X_FORWARDED');
		else if(getenv('HTTP_FORWARDED_FOR'))
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		else if(getenv('HTTP_FORWARDED'))
			$ipaddress = getenv('HTTP_FORWARDED');
		else if(getenv('REMOTE_ADDR'))
			$ipaddress = getenv('REMOTE_ADDR');
		else
			$ipaddress = 'UNKNOWN';
		
		//in case something else is comma too...
		$iparray = explode(",", $ipaddress );
		if( isset($iparray[0]) && !empty($iparray[0]) ){
			$ipaddress = $iparray[0];
		}
		
		return $ipaddress;
	}
	public function addlog($text = ''){
		if (!file_exists(DIR_LOGS . 'api_logs')) {
		  mkdir(DIR_LOGS . 'api_logs', 0777, true);
		}

		$file = DIR_LOGS . 'api_logs/callapis.txt';

		if (file_exists($file)) {
			$size = filesize($file);
			if ($size > 5242880) {
				$handle = fopen($file, 'w+');
				fclose($handle);
			}
		}

		$fp = fopen($file, 'a');
		fwrite($fp, "\r\n" . date('d-M-Y G:i:s A') . ' - ' . $text);
		fclose($fp);
	}
	
	
	
}
?>