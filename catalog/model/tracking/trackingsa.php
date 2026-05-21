<?php
class ModelTrackingTrackingsa extends Model {
	public function getTrackingDetail($track_id) {
		if ($track_id)
		{
			$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						td.* 
						FROM `oc_track_details` td ";
			
			$sql .= " 	INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
						INNER JOIN oc_customer c1 ON c1.customer_id=td.customer_id_to ";
						
			$sql .= " WHERE 1=1 ";
			$sql .= " AND td.track_id=".(int)$track_id;
		
			$query = $this->db->query($sql);

			return $query->row;
		} else {
			return array();
		}
	}
	
	public function getTrackingDetails($data = array()) {
	
		$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_from, 
						concat(c2.firstname,' ',c2.lastname) as customer_to, 
						concat(c3.firstname,' ',c3.lastname) as mega_customer_hub_to, 
						tpds.track_status_name AS track_status_name ,
						tpms.track_group_status_name AS track_group_status_name ,
						tdt.detail_trans_id,
						tm.*,
						tmet.*,tmet.name as metaforeas_name,
						td.* ,
						tta.*,
						td.voucher_courier as new_courier_voucher,
						c1.topshop_store_id as topshop_store_id,
						td.date_added
						FROM `oc_track_details` td ";
		
		$sql .= " 	LEFT JOIN oc_track_details_trans tdt ON tdt.track_id = td.track_id
					LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					LEFT JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to 
					LEFT JOIN oc_customer c3 ON c3.customer_id=tm.mega_hub_id_to 
					LEFT JOIN oc_track_topshop_apostoles tta ON tta.doctrn_id = td.barcode_scan
					";
						
		$sql .= " WHERE 1=1 AND tm.track_id_group >=".COUNTER." ";
		
	
		#Εαν ειναι οδηγοι και hube δείχνει μονο 30
		if ($this->customer->getGroupId()==2)
		{
			$sql .= "AND EXISTS ( SELECT 1 FROM oc_track_details_trans a WHERE a.track_id = td.track_id AND a.track_status_id = '30' ) ";
			
			$sql .= " AND td.track_status_id > '0' ";
		}elseif ($this->customer->getGroupId()==4) //HUB μονο 40
		{
			$customer_id = (int)$this->customer->getId();
			$sql .= "AND EXISTS ( SELECT 2 FROM oc_track_details_trans a WHERE a.track_id = td.track_id AND a.track_status_id >= 10 )  ";
			//kaname comment giati ithele o xristos na ta vlepei ola kai afta pou den ton aforoun
			//$sql .= " AND (tm.customer_id_from = '" . (int)$customer_id . "' OR td.customer_id_to = '" . (int)$customer_id . "' OR tm.mega_hub_id_to = '" . (int)$customer_id . "') ";
			
			$sql .= " AND td.track_status_id > '0'";
		}else{
			#Εαν ειναι κατάστημα δείχνει μονο απο και προς τα δικά του που τον αφορούν
			$topshop_store_id = $this->customer->isKatastima();
			//var_dump($topshop_store_id);exit;
			$customer_id = (int)$this->customer->getId();
			if ($topshop_store_id )
			{
				if ((int)$topshop_store_id==2)//spata
				{
					$sql .= " AND (tm.customer_id_from = '" . (int)$customer_id . "' OR c1.topshop_store_id = '" . (int)$topshop_store_id . "')";
				}else{
					$sql .= " AND (tm.customer_id_from = '" . (int)$customer_id . "' OR td.customer_id_to = '" . (int)$customer_id . "')";
				}
			}
			if (!empty($data['filter_gl_problimatikes'])) {
			$sql .= " AND td.topshop_doctrn_id = td.voucher_courier AND (td.voucher_zakcret NOT LIKE 'ZAK-%' AND td.voucher_zakcret NOT LIKE 'ZKC-%')";
			}
			if (!empty($data['filter_track_status_id'])  )
			{
				if (is_array($data['filter_track_status_id']))
				{
					$implode = array();
			
					foreach ($data['filter_track_status_id'] as $track_status_id) {
						#$implode[] = "td.track_status_id = '" . (int)$track_status_id . "'";
						$implode[] = " EXISTS ( SELECT 1 from oc_track_details_trans a WHERE a.track_id=td.track_id and a.track_status_id = '" . (int)$track_status_id . "')";
					}

					if ($implode) {
						$sql .= " AND (" . implode(" OR ", $implode) . ")";
					}
				
				}else{
					if ($data['filter_track_status_id'] != '' )
					{
						//$sql .= " AND td.track_status_id = '" . (int)$data['track_status_id'] . "'";
						$sql .= " AND EXISTS ( SELECT 1 from oc_track_details_trans a WHERE a.track_id=td.track_id and a.track_status_id = '" . (int)$data['filter_track_status_id'] . "' ) ";
						
					}
				}
			} else {
				$sql .= " AND td.track_status_id > '0'";
			}
		}
		
		if (!empty($data['filter_track_group_status_id'])  )
		{
			if (is_array($data['filter_track_group_status_id']))
			{
				$implode = array();
		
				foreach ($data['filter_track_group_status_id'] as $track_group_status_id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$track_group_status_id . "'";
				}

				if ($implode) {
					$sql .= " AND (" . implode(" OR ", $implode) . ")";
				}
			
			}else{
				if ($data['filter_track_group_status_id'] != '' )
				{
					$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
				}
			}
		} 
		elseif (!empty($data['filter_track_status_id_final'])) {
			$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id_final'] . "'";
		}else {
			$sql .= " AND tm.track_group_status_id > '0'";
		}

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) ."' OR 
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) ."' OR 
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR 
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) ."%' OR 
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) ."')";
			
			
		}
		
		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}
		if ($this->customer->getGroupId()==6)
		{
			if (!empty($data['filter_gl_problimatikes'])) {
			$sql .= " AND td.topshop_doctrn_id = td.voucher_courier AND (td.voucher_zakcret NOT LIKE 'ZAK-%' AND td.voucher_zakcret NOT LIKE 'ZKC-%')";
			}
		}
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}
		if (isset($data['filter_topshop_doctrn_id']) && $data['filter_topshop_doctrn_id'] != '') {
			$sql .= " AND td.topshop_doctrn_id = '" . (int)$data['filter_topshop_doctrn_id'] . "'";
		} 

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}
		
		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}
		if (!empty($data['filter_date_modified'])) {
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}
		

		$sort_data = array(
			'td.track_id',
			'td.track_id_group',
			'td.track_status_id',
			'tm.customer_id_from',
			'td.customer_id_to',
			'td.voucher_courier',
			'td.topshop_doctrn_id',
			'tmet.name',
			'td.date_added',

		);
		$sql .= " GROUP BY td.track_id";
		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY track_id";
		}

		if (isset($data['order']) && ($data['order'] == 'DESC')) {
			$sql .= " DESC";
		} else {
			$sql .= " ASC";
		}

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}
		
		if (isset($this->request->get['sql']))
		{
			echo $sql;
		}
		//echo $sql;exit;
		$query = $this->db->query($sql);
		
		return $query->rows;
	}
	
	public function getTrackingDetailsPacklist($data = array()) {
	
		$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_from, 
						concat(c2.firstname,' ',c2.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						tpms.track_group_status_name AS track_group_status_name ,
						
						tm.*,
						tmet.*,tmet.name as metaforeas_name,
						td.* 
						FROM `oc_track_details` td ";
		
		$sql .= " 	LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					LEFT JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to ";
						
		$sql .= " WHERE 1=1 LIMIT 1";
		$query = $this->db->query($sql);

		return $query->row;
		
	}
	
	public function getTrackingDetailTrans($track_id) {
		
		$sql = "SELECT
					concat(c.firstname,' ',c.lastname) as customer_added,
					tpds.track_status_name AS track_status_name ,
					tdt.* 
				FROM
					`oc_track_details_trans` tdt
					
				INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = tdt.track_status_id
				LEFT JOIN oc_customer c ON c.customer_id=tdt.customer_id_added ";
		$sql .= " WHERE 1=1 AND tdt.track_id >=".COUNTER;
		$sql .=	"	AND	track_id ='" . (int)$track_id . "' ORDER BY tdt.detail_trans_id DESC";
		if ($track_id == 52742)
		{
			//var_dump('edw',$sql);
		}
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getTrackingDetailTransBarcodeScan($barcode_scan) {
		
		$sql = "SELECT
					concat(c.firstname,' ',c.lastname) as customer_added,
					concat(c2.firstname,' ',c2.lastname) as customer_to,
					tpds.track_status_name AS track_status_name ,
					tdt.* ,
					td.barcode_scan,
					td.voucher_courier
				FROM
					`oc_track_details_trans` tdt
				LEFT JOIN oc_track_details td ON td.track_id = 	tdt.track_id
				INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = tdt.track_status_id
				INNER JOIN oc_customer c ON c.customer_id=tdt.customer_id_added
				LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to 
				";
		$sql .= "	WHERE 1=1 ";
		$sql .=	"	AND	barcode_scan ='" . (int)$barcode_scan . "' ORDER BY tdt.detail_trans_id ASC";
		//echo $sql;
		$query = $this->db->query($sql);
		return $query->rows;
	}
	
	public function getTotalPendingDetail() {
		$sql = "SELECT COUNT(*) AS total_detail_pending
            FROM oc_track_details td
            LEFT JOIN oc_track_param_details_status tpds
              ON tpds.track_status_id = td.track_status_id
            WHERE tpds.track_status_id IN (10,20)";
		return (int)$this->db->query($sql)->row['total_detail_pending'];
	}
	public function getTotalPendingDetailCC() {
		$sql = "SELECT COUNT(*) AS total_detail_pending_cc
            FROM oc_track_details td
            LEFT JOIN oc_track_param_details_status tpds
              ON tpds.track_status_id = td.track_status_id
            WHERE tpds.track_status_id IN (33)";
		return (int)$this->db->query($sql)->row['total_detail_pending_cc'];
	}
	public function getTotalPendingDetailGC() {
		$sql = "SELECT COUNT(*) AS total_detail_pending_cc
            FROM oc_track_details td
            LEFT JOIN oc_track_param_details_status tpds
              ON tpds.track_status_id = td.track_status_id
            WHERE tpds.track_status_id IN (32)";
		return (int)$this->db->query($sql)->row['total_detail_pending_cc'];
	}
	public function getTotalPendingDetailGL() {
		$sql = "SELECT COUNT(*) AS total_detail_pending_cc
            FROM oc_track_details td
            LEFT JOIN oc_track_param_details_status tpds
              ON tpds.track_status_id = td.track_status_id
            WHERE tpds.track_status_id IN (31)";
		return (int)$this->db->query($sql)->row['total_detail_pending_cc'];
	}
	public function getTotalPendingDetailZC() {
		$sql = "SELECT COUNT(*) AS total_detail_pending_cc
            FROM oc_track_details td
            LEFT JOIN oc_track_param_details_status tpds
              ON tpds.track_status_id = td.track_status_id
            WHERE tpds.track_status_id IN (30)";
		return (int)$this->db->query($sql)->row['total_detail_pending_cc'];
	}
	public function getTotalCompletedDetail() {
		$sql = "SELECT COUNT(*) AS total_detail_completed
			FROM oc_track_details td
			LEFT JOIN oc_track_param_details_status tpds
			  ON tpds.track_status_id = td.track_status_id
			WHERE tpds.track_status_id IN (200)";
		return (int)$this->db->query($sql)->row['total_detail_completed'];
	}
	
	
	public function getTotalTrackingDetails($data = array()) {
			
		$sql = "SELECT COUNT(*) AS total FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				";
		
		$sql .= " WHERE 1=1 AND td.track_id_group >=".COUNTER." ";
		
		#Εαν ειναι οδηγοι και hube δείχνει μονο 30
		if ($this->customer->getGroupId()==2)
		{
			$sql .= "AND EXISTS ( SELECT 3 FROM oc_track_details_trans a WHERE a.track_id = td.track_id AND a.track_status_id = '30' ) ";
			
			$sql .= " AND td.track_status_id > '0' ";
		}elseif ($this->customer->getGroupId()==4) //HUB μονο 40
		{
		//στο φιλτρο customer id from έφερνε μονο αυτα με status 40... 
			//$sql .= "AND EXISTS ( SELECT 4 FROM oc_track_details_trans a WHERE a.track_id = td.track_id AND a.track_status_id = '40' ) ";
			//$sql .= " AND tm.customer_id_from = 46 OR td.customer_id_to =46";
			
			$sql .= " AND td.track_status_id > '0'";
		}else{
			#Εαν ειναι κατάστημα δείχνει μονο απο και προς τα δικά του που τον αφορούν
			$topshop_store_id = $this->customer->isKatastima();
			//var_dump($topshop_store_id);exit;
			$customer_id = (int)$this->customer->getId();
			if ($topshop_store_id )
			{
				$sql .= " AND (tm.customer_id_from = '" . (int)$customer_id . "' OR td.customer_id_to = '" . (int)$customer_id . "')";
			}
			if (!empty($data['filter_gl_problimatikes'])) {
				$sql .= " AND td.topshop_doctrn_id = td.voucher_courier AND (td.voucher_zakcret NOT LIKE 'ZAK-%' AND td.voucher_zakcret NOT LIKE 'ZKC-%')";
			}
			if (!empty($data['filter_track_status_id'])  )
			{
				if (is_array($data['filter_track_status_id']))
				{
					$implode = array();
			
					foreach ($data['filter_track_status_id'] as $track_status_id) {
						#$implode[] = "td.track_status_id = '" . (int)$track_status_id . "'";
						$implode[] = " EXISTS ( SELECT 1 from oc_track_details_trans a WHERE a.track_id=td.track_id and a.track_status_id = '" . (int)$track_status_id . "')";
					}

					if ($implode) {
						$sql .= " AND (" . implode(" OR ", $implode) . ")";
					}
				
				}else{
					if ($data['filter_track_status_id'] != '' )
					{
						//$sql .= " AND td.track_status_id = '" . (int)$data['track_status_id'] . "'";
						$sql .= " AND EXISTS ( SELECT 1 from oc_track_details_trans a WHERE a.track_id=td.track_id and a.track_status_id = '" . (int)$data['filter_track_status_id'] . "' ) ";
						
					}
				}
			} else {
				$sql .= " AND td.track_status_id > '0'";
			}
		}
		
		if (!empty($data['filter_track_group_status_id'])  )
		{
			if (is_array($data['filter_track_group_status_id']))
			{
				$implode = array();
		
				foreach ($data['filter_track_group_status_id'] as $track_group_status_id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$track_group_status_id . "'";
				}

				if ($implode) {
					$sql .= " AND (" . implode(" OR ", $implode) . ")";
				}
			
			}else{
				if ($data['filter_track_group_status_id'] != '' )
				{
					$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
				}
			}
		} 
		elseif (!empty($data['filter_track_status_id_final'])) {
			$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id_final'] . "'";
		}else {
			$sql .= " AND tm.track_group_status_id > '0'";
		}

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( 	td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) ."' OR 
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) ."' OR 
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR 
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) ."%' OR 
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) ."')";
			
			
		}
		
		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}
		if ($this->customer->getGroupId()==6)
		{
			if (!empty($data['filter_gl_problimatikes'])) {
				$sql .= " AND td.topshop_doctrn_id = td.voucher_courier AND (td.voucher_zakcret NOT LIKE 'ZAK-%' AND td.voucher_zakcret NOT LIKE 'ZKC-%')";
			}
		}
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}
		if (isset($data['filter_topshop_doctrn_id']) && $data['filter_topshop_doctrn_id'] != '') {
			$sql .= " AND td.topshop_doctrn_id = '" . (int)$data['filter_topshop_doctrn_id'] . "'";
		} 

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}
		
		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}
		if (!empty($data['filter_date_modified'])) {
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}
		

		$sort_data = array(
			'td.track_id',
			'td.track_id_group',
			'td.track_status_id',
			'tm.customer_id_from',
			'td.customer_id_to',
			'td.voucher_courier',
			'td.topshop_doctrn_id',
			'tmet.name',
			'td.date_added',

		);
		//$sql .= " GROUP BY td.track_id";
	
		
		if (isset($this->request->get['sql']))
		{
			echo $sql;
		}
		
		$query = $this->db->query($sql);

		return (isset($query->row['total']) ? $query->row['total'] : 0);
	}
	
	public function getTotalTrackingMasters($data = array()) {
			
		$sql = "SELECT COUNT(*) AS total FROM oc_track_master tm
				LEFT JOIN oc_track_detail td ON td.track_id_group = tm.track_id_group
				";
		
		$sql .= " WHERE 1=1 AND tm.track_id_group >=".COUNTER;
	
		//var_dump('edw',$data['filter_track_status_id']);
		if (!empty($data['filter_track_group_status_id'])  )
		{
			if (is_array($data['filter_track_group_status_id']))
			{
				$implode = array();
		
				foreach ($data['filter_track_group_status_id'] as $filter_track_group_status_id) {
					$implode[] = "tm.filter_track_group_status_id = '" . (int)$filter_track_group_status_id . "'";
				}

				if ($implode) {
					$sql .= " AND (" . implode(" OR ", $implode) . ")";
				}
			
			}else{
				if ($data['filter_track_group_status_id'] != '' )
				{
					$sql .= " AND tm.track_group_status_id = '" . (int)$data['track_group_status_id'] . "'";
				}
			}
		} else {
			$sql .= " AND tm.track_group_status_id > '0'";
		}
		
		if (!empty($data['filter_track_id_group'])) 
		{
			$sql .= " AND ( tm.track_id_group = '" . $this->db->escape($data['filter_track_id_group']) . ")";
			
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}
		
		if (!empty($data['filter_track_id_group'])) {
			$sql .= " AND tm.track_id_group = '" . (int)$data['filter_track_id_group'] . "'";
		}
		
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		
		if (!empty($data['filter_customer_id_from'])) {
			$sql .=  " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		
		if (isset($data['filter_topshop_doctrn_id']) && $data['filter_topshop_doctrn_id'] != '') {
			$sql .= " AND td.topshop_doctrn_id = '" . (int)$data['filter_topshop_doctrn_id'] . "'";
		} 

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND tm.date_added >= '" . $this->db->escape($data['filter_date_added']) . " 00:00:00'";
		}
	
		if (isset($this->request->get['sql']))
		{
			echo $sql;
		}
		
		$query = $this->db->query($sql);

		return $query->row['total'];
	}
		
	public function getAllTrackingMaster($data = array()) {
			
		$sql = "SELECT COUNT(*) AS total FROM oc_track_master";

		$query = $this->db->query($sql);

		return $query->row['total'];
	}
	public function getTrackingFullInfo($track_id_group) {
		$sql = "SELECT 	tm.*,td.* ,ts.digital_signature,
						concat(c1.firstname,' ',c1.lastname) as customer_from, 
						concat(c2.firstname,' ',c2.lastname) as customer_to, 
						concat(c3.firstname,' ',c3.lastname) as mega_customer_hub_to, 
						tpds.track_status_name AS track_status_name ,
						tm.track_group_status_id as last_track_group_status_id,
						tpms.track_group_status_name AS track_group_status_name ,
						tmet.name as metaforeas_name,
						tmet.track_url as metaforeas_track_url,
						tta.ap_xwros_to,
						tta.ap_xwros_to_descr
						FROM `oc_track_master` tm ";
		
		$sql .= " 	LEFT JOIN oc_track_details td ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
					LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to 
					LEFT JOIN oc_customer c3 ON c3.customer_id = tm.mega_hub_id_to 
					LEFT JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					LEFT JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id
					LEFT JOIN oc_track_signature ts ON ts.id = tm.track_id_group
					LEFT JOIN oc_track_topshop_apostoles tta ON tta.doctrn_id = td.barcode_scan
				 ";
						
		$sql .= " WHERE 1=1 AND tm.track_id_group >=".COUNTER;

		$sql .= " AND tm.track_id_group = '" . (int)$track_id_group . "'";
		
		
		//var_dump('mesa1',$sql);exit;
		
		$results = $this->db->query($sql)->rows;
		
		$deltio = array();
		if ($results)
		{
			
			$deltio['master'] = array(
								'date_added' 			=> date($this->language->get('datetime_format'), strtotime($results[0]['date_added'])),
								'track_id_group' 		=> $results[0]['track_id_group'],
								'track_group_status_id' => $results[0]['track_group_status_id'],
								'track_group_status_name' => $results[0]['track_group_status_name'],
								'customer_id_added' 	=> $results[0]['customer_id_added'],
								'customer_id_modified' 	=> $results[0]['customer_id_modified'],
								'customer_id_from' 		=> $results[0]['customer_id_from'],
								'customer_from' 		=> $results[0]['customer_from'],
								'ypeuthinos_name' 		=> $results[0]['ypeuthinos_name'],
								'ip_address' 			=> $results[0]['ip_address'],
								'digital_signature' 	=> $results[0]['digital_signature'],
								'metaforeas_id' 		=> $results[0]['metaforeas_id'],
								'metaforeas_voucher' 	=> $results[0]['metaforeas_voucher'],
								'metaforeas_name' 		=> $results[0]['metaforeas_name'],
								'mega_hub_id_to' 		=> $results[0]['mega_hub_id_to'],
								'mega_customer_hub_to' 	=> $results[0]['mega_customer_hub_to'],
								'mega_hub_id_name_selected' 	=> $results[0]['mega_hub_id_name_selected'],
								'mega_voucher' 			=> $results[0]['mega_voucher'],
								'metaforeas_track_url' 	=> $results[0]['metaforeas_track_url'],
								'sxolia' 				=> nl2br($results[0]['sxolia']),
								'mega_voucher_sxolia' 				=> nl2br($results[0]['mega_voucher_sxolia']),
						
								
							);
							
			foreach ($results as $index=>$result)
			{
				
				$trans_rows = $this->getTrackingDetailTrans($result['track_id']);
				if ($result['track_id']=='52742')
				{
					//var_dump('trans_rows',$trans_rows);exit;
				}
				$trans_details = array();
				if (!empty($trans_rows)) {
					foreach ($trans_rows as $row) {
						$trans_details[] = array(
							'detail_trans_id'   => $row['detail_trans_id'],
							'date_added'        => $row['date_added'],
							'customer_added'    => $row['customer_added'],
							'track_status_id'   => $row['track_status_id'],
							'track_status_name' => $row['track_status_name'],
							'ip_address'        => isset($row['ip_address']) ? $row['ip_address'] : '',
						);
					}
				}
				$deltio['details'][]=array(	
									'track_id' 			=> $result['track_id'],
									'track_status_id' 	=> $result['track_status_id'],
									'voucher_courier' 	=> $result['voucher_courier'],
									'voucher_zakcret' 	=> $result['voucher_zakcret'],
									'track_status_name' => $result['track_status_name'],
									'voucher_url'		=> $results[0]['metaforeas_track_url'].$result['voucher_courier'],
									'topshop_doctrn_id'	=> $result['topshop_doctrn_id'],
									'barcode_scan'		=> $result['barcode_scan'],
									'topshop_pl1'		=> $result['topshop_pl1'],
									'packlist_of_pl1'	=> $result['packlist_of_pl1'],
									'no_api'			=> $result['no_api'],
									'customer_id_to' 	=> $result['customer_id_to'],
									'customer_to' 		=> $result['customer_to'],
									'ap_xwros_to' 		=> $result['ap_xwros_to'],
									'ap_xwros_to_descr' => $result['ap_xwros_to_descr'],
									'trans' 			=> $trans_details,
									'print_track_pdf_url' => $this->url->link('tracking/trackingsa/printrackpdf','track_id='.$result['track_id'],true)
									);							
				}
		}
		//var_dump($deltio);exit;
		return $deltio;
	}
	
	public function getTrackingFullInfoPacklist($track_id_group) {
		$sql = "SELECT 	tm.*,td.* ,ts.digital_signature,
						concat(c1.firstname,' ',c1.lastname) as customer_from, 
						concat(c2.firstname,' ',c2.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						tm.track_group_status_id as last_track_group_status_id,
						tpms.track_group_status_name AS track_group_status_name ,
						tmet.name as metaforeas_name,
						tmet.track_url as metaforeas_track_url
						FROM `oc_track_master` tm ";
		
		$sql .= " 	LEFT JOIN oc_track_details td ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
					LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to 
					LEFT JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					LEFT JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id
					LEFT JOIN oc_track_signature ts ON ts.id = tm.track_id_group
				 ";
						
		$sql .= " WHERE 1=1 ";

		$sql .= " AND tm.track_id_group = '" . (int)$track_id_group . "' LIMIT 1";

		//echo $sql;
		$results = $this->db->query($sql)->rows;
		//var_dump($results);
		$deltiopacklist = array();
		if ($results)
		{
			
			$deltiopacklist['master'] = array(
								'date_added' 			=> date($this->language->get('datetime_format'), strtotime($results[0]['date_added'])),
								'track_id_group' 		=> $results[0]['track_id_group'],
								'track_group_status_id' => $results[0]['track_group_status_id'],
								'track_group_status_name' => $results[0]['track_group_status_name'],
								'customer_id_added' 	=> $results[0]['customer_id_added'],
								'customer_id_modified' 	=> $results[0]['customer_id_modified'],
								'customer_id_from' 		=> $results[0]['customer_id_from'],
								'customer_from' 		=> $results[0]['customer_from'],
								'ypeuthinos_name' 		=> $results[0]['ypeuthinos_name'],
								'ip_address' 			=> $results[0]['ip_address'],
								'digital_signature' 	=> $results[0]['digital_signature'],
								'metaforeas_id' 		=> $results[0]['metaforeas_id'],
								'metaforeas_voucher' 	=> $results[0]['metaforeas_voucher'],
								'metaforeas_name' 		=> $results[0]['metaforeas_name'],
								'metaforeas_track_url' 	=> $results[0]['metaforeas_track_url'],
								'sxolia' 				=> nl2br($results[0]['sxolia']),
								
							);
							
			foreach ($results as $index=>$result)
			{
				
				$trans_rows = $this->getTrackingDetailTrans($result['track_id']);

				$trans_details = array();
				if (!empty($trans_rows)) {
					foreach ($trans_rows as $row) {
						$trans_details[] = array(
							'detail_trans_id'   => $row['detail_trans_id'],
							'date_added'        => $row['date_added'],
							'customer_added'    => $row['customer_added'],
							'track_status_id'   => $row['track_status_id'],
							'track_status_name' => $row['track_status_name'],
							'ip_address'        => isset($row['ip_address']) ? $row['ip_address'] : '',
						);
					}
				}
				$deltiopacklist['details'][]=array(	
									'track_id' 			=> $result['track_id'],
									'track_status_id' 	=> $result['track_status_id'],
									'voucher_courier' 	=> $result['voucher_courier'],
									'track_status_name' => $result['track_status_name'],
									'voucher_url'		=> $results[0]['metaforeas_track_url'].$result['voucher_courier'],
									'topshop_doctrn_id'	=> $result['topshop_doctrn_id'],
									'barcode_scan'		=> $result['barcode_scan'],
									'packlist_of_pl1'=> $result['packlist_of_pl1'],
									'no_api'			=> $result['no_api'],
									'customer_id_to' 	=> $result['customer_id_to'],
									'customer_to' 		=> $result['customer_to'],
									'trans' 			=> $trans_details,
									'print_track_pdf_url' => $this->url->link('tracking/trackingsa/printrackpdf','track_id='.$result['track_id'],true)
									);							
				}
		}
		return $deltiopacklist;
	}
	
	public function countDetailsByGroup($track_id_group)
	{
	
		$sql = "SELECT COUNT(*) AS total FROM oc_track_details WHERE track_id_group = " . $track_id_group;
		$query = $this->db->query($sql);

		return $query->row['total']; 
	}

	/*public function updateStateDetailTrack($track_id,$track_id_group) 
	{
		
		if ($track_id && $track_id_group)
		{
			$sql_state = "SELECT count(*) as total FROM `oc_track_details` td WHERE 1=1 AND td.track_status_id=1 AND td.track_id=".(int)$track_id;
			$result = $this->db->query($sql_state)->row();
			if ($result['total']) 
			{
				
				$sql = "SELECT COUNT(*) AS total FROM oc_track_details";
				$result = $this->db->query($sql)->row();
				if ($result['total']==0)
				{
					$this->db->query("DELETE FROM `oc_track_master` WHERE track_status_id=1 AND track_id_group=".(int)$track_id_group);
					if ($this->db->countAffected() > 0) 
					{
						$sql_delete = "DELETE FROM `oc_track_master_trans` WHERE track_id_group=".(int)$track_id_group;
					}
				}
				return true;
			}else{
				return false;
			}
		} else {
			return false;
		}
	}*/
	public function removeDetailTrack($track_id) {
		if (!$track_id) {
			return false;
		}

		// find the group id
		$sql = "SELECT track_id_group 
				FROM `oc_track_details` 
				WHERE track_id = " . (int)$track_id;
		$result = $this->db->query($sql)->row;

		if (!isset($result['track_id_group']) || empty($result['track_id_group'])) {
			return false;
		}

		$track_id_group = (int)$result['track_id_group'];

		$this->db->query("DELETE FROM `oc_track_details_trans`   WHERE track_status_id = 10	AND track_id = " . (int)$track_id);

		if ($this->db->countAffected() <= 0) { 
			return false;
		}

		$this->db->query("DELETE FROM `oc_track_details`   WHERE track_status_id = 10 	AND track_id = " . (int)$track_id);

		$sql = "SELECT COUNT(*) AS remaining FROM `oc_track_details` WHERE track_id_group = " . $track_id_group;
		$result = $this->db->query($sql)->row;
		$remaining_details = (int)$result['remaining'];

		if ($remaining_details == 0) {
			$this->db->query("DELETE FROM `oc_track_master_trans`  WHERE track_group_status_id = 10	AND track_id_group = " . $track_id_group);

			if ($this->db->countAffected() > 0) {
				$this->db->query("DELETE FROM `oc_track_master`  WHERE track_group_status_id = 10	AND track_id_group = " . $track_id_group);
			}
		}

		return true;
	}
	
		
	public function trackingFromHub($data = array()) {
		$sql = "SELECT td.*,
					concat(c1.firstname,' ',c1.lastname) as customer_from, 
					concat(c2.firstname,' ',c2.lastname) as customer_to,
					tmet.*,tmet.name as metaforeas_name
				FROM oc_track_details td
					LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id	
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to
				WHERE 1=1
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (40)
				  )";

		if (!empty($data['track_id_group'])) {
			$sql .= " AND td.track_id_group = " . (int)$data['track_id_group'];
		}

		// ADD THIS - filter by current status
		if (!empty($data['filter_track_status_id'])) {
			$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}
		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}
		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		$sql .= " ORDER BY td.track_id DESC";

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) $data['start'] = 0;
			if ($data['limit'] < 1) $data['limit'] = 20;
			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);
		return $query->rows;
	}
	
	public function trackingFromGL($data = array()) {
		$sql = "SELECT td.*,
					concat(c1.firstname,' ',c1.lastname) as customer_from, 
					concat(c2.firstname,' ',c2.lastname) as customer_to,
					tmet.*,tmet.name as metaforeas_name
				FROM oc_track_details td
					LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id	
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to
				WHERE 1=1
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (35)
				  )";

		if (!empty($data['track_id_group'])) {
			$sql .= " AND td.track_id_group = " . (int)$data['track_id_group'];
		}

		// ADD THIS - filter by current status
		if (!empty($data['filter_track_status_id'])) {
			$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}
		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}
		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		$sql .= " ORDER BY td.track_id DESC";

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) $data['start'] = 0;
			if ($data['limit'] < 1) $data['limit'] = 20;
			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);
		return $query->rows;
	}
	public function getTotalTrackingFromHub($data = array()) {

		$sql = "SELECT COUNT(*) AS total
				FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				WHERE 1=1
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (40)
				  )";

		if (!empty($data['track_id_group'])) {
			$sql .= " AND td.track_id_group = " . (int)$data['track_id_group'];
		}

		$query = $this->db->query($sql);
		
		return $query->row['total'];
	}
	
	public function getTrackingFromHubChartData($data = array()) {
		$sql = "SELECT 
					td.track_status_id,
					tds.track_status_name,
					COUNT(*) AS total
				FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				LEFT JOIN oc_track_param_details_status tds ON tds.track_status_id = td.track_status_id
				WHERE 1=1
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (40)
				  )";

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) . "%' OR
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) . "')";
		}

		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}

		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}

		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_track_group_status_id'])) {
			if (is_array($data['filter_track_group_status_id'])) {
				$implode = array();
				foreach ($data['filter_track_group_status_id'] as $id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$id . "'";
				}
				$sql .= " AND (" . implode(" OR ", $implode) . ")";
			} else {
				$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
			}
		}

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}

		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		if (!empty($data['filter_date_modified'])) {
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}

		$sql .= " GROUP BY td.track_status_id, tds.track_status_name ORDER BY total DESC";
		
		$query = $this->db->query($sql);
		return $query->rows;
	}
	
	public function getTrackingFromGLPostChartData($data = array()) {
		$sql = "SELECT 
					td.track_status_id,
					tds.track_status_name,
					COUNT(*) AS total
				FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				LEFT JOIN oc_track_param_details_status tds ON tds.track_status_id = td.track_status_id
				WHERE 1=1
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (35)
				  )";

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) . "%' OR
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) . "')";
		}

		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}

		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}

		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_track_group_status_id'])) {
			if (is_array($data['filter_track_group_status_id'])) {
				$implode = array();
				foreach ($data['filter_track_group_status_id'] as $id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$id . "'";
				}
				$sql .= " AND (" . implode(" OR ", $implode) . ")";
			} else {
				$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
			}
		}

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}

		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		if (!empty($data['filter_date_modified'])) {
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}

		$sql .= " GROUP BY td.track_status_id, tds.track_status_name ORDER BY total DESC";
		//var_dump($sql);exit;
		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function getTrackingHubHistoryChartData($data = array()) {
		$sql = "SELECT
					td.track_status_id,
					tds.track_status_name,
					COUNT(*) AS total,
					IF(tm_new_shb.track_id_group IS NOT NULL, 'SUPERHB', IF(tm_new_hb.track_id_group IS NOT NULL, 'HB', 'NONE')) as mega_type
				FROM oc_track_details td
				LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
				LEFT JOIN oc_track_param_details_status tds ON tds.track_status_id = td.track_status_id
				LEFT JOIN oc_track_master tm_new_hb ON tm_new_hb.mega_voucher = CONCAT('HB-', td.track_id_group)
				LEFT JOIN oc_track_master tm_new_shb ON tm_new_shb.mega_voucher = CONCAT('SUPERHB-', td.track_id_group)
				WHERE 1=1 AND tm.track_id_group >=". (defined('COUNTER') ? COUNTER : 0) ."
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (40)
				  )";

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) . "%' OR
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) . "')";
		}

		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}

		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}

		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_track_group_status_id'])) {
			if (is_array($data['filter_track_group_status_id'])) {
				$implode = array();
				foreach ($data['filter_track_group_status_id'] as $id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$id . "'";
				}
				$sql .= " AND (" . implode(" OR ", $implode) . ")";
			} else {
				$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
			}
		}

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}

		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		if (!empty($data['filter_date_modified'])) {
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}

		$sql .= " GROUP BY mega_type, td.track_status_id, tds.track_status_name ORDER BY total DESC";

		$query = $this->db->query($sql);
		return $query->rows;
	}

	public function trackingHubHistory($data = array()) {
		$sql = "SELECT td.*,
					concat(c1.firstname,' ',c1.lastname) as customer_from,
					concat(c2.firstname,' ',c2.lastname) as customer_to,
					tmet.*,tmet.name as metaforeas_name,
					COALESCE(tm_new_shb.mega_voucher, tm_new_hb.mega_voucher) as next_stage_voucher,
					COALESCE(tm_new_shb.track_id_group, tm_new_hb.track_id_group) as next_stage_group_id
				FROM oc_track_details td
					LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
					LEFT JOIN oc_track_param_metaforeas tmet ON tmet.metaforeas_id = tm.metaforeas_id
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to
					LEFT JOIN oc_track_master tm_new_hb ON tm_new_hb.mega_voucher = CONCAT('HB-', td.track_id_group)
					LEFT JOIN oc_track_master tm_new_shb ON tm_new_shb.mega_voucher = CONCAT('SUPERHB-', td.track_id_group)
				WHERE 1=1 AND tm.track_id_group >=". (defined('COUNTER') ? COUNTER : 0) ."
				  AND EXISTS (
						SELECT 1
						FROM oc_track_details_trans tdt
						WHERE tdt.track_id = td.track_id
						  AND tdt.track_status_id IN (40)
				  )";

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND ( td.track_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.barcode_scan = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.topshop_doctrn_id = '" . $this->db->escape($data['filter_track_id']) . "' OR
							CAST(td.aberon_wms_id AS CHAR) = '" . $this->db->escape($data['filter_track_id']) . "' OR
							td.voucher_courier LIKE '" . $this->db->escape($data['filter_track_id']) . "%' OR
							td.voucher_zakcret = '" . $this->db->escape($data['filter_track_id']) . "')";
		}

		if (!empty($data['filter_track_group_id'])) {
			$sql .= " AND td.track_id_group = '" . (int)$data['filter_track_group_id'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
		}
		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_track_group_status_id'])) {
			if (is_array($data['filter_track_group_status_id'])) {
				$implode = array();
				foreach ($data['filter_track_group_status_id'] as $id) {
					$implode[] = "tm.track_group_status_id = '" . (int)$id . "'";
				}
				$sql .= " AND (" . implode(" OR ", $implode) . ")";
			} else {
				$sql .= " AND tm.track_group_status_id = '" . (int)$data['filter_track_group_status_id'] . "'";
			}
		}

		if (!empty($data['filter_date_added_from'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added_from']) . " 00:00:00'";
		}
		if (!empty($data['filter_date_added_to'])) {
			$sql .= " AND td.date_added <= '" . $this->db->escape($data['filter_date_added_to']) . " 23:59:59'";
		}

		$sql .= " GROUP BY td.track_id ORDER BY td.track_id DESC";

		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) $data['start'] = 0;
			if ($data['limit'] < 1) $data['limit'] = 20;
			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);
		return $query->rows;
	}
	
	public function checkDoubles() {
	$sql = "
		SELECT t.*
		FROM oc_track_details t
		JOIN (
			SELECT barcode_scan
			FROM oc_track_details
			WHERE track_id_group >= 0
			GROUP BY barcode_scan
			HAVING COUNT(*) > 1
		) d ON t.barcode_scan = d.barcode_scan
		WHERE t.track_id_group >= 50000
		  AND (t.voucher_courier IS NULL OR t.voucher_courier <> t.barcode_scan)
		ORDER BY t.barcode_scan
		";

		return $this->db->query($sql)->rows;
	}

	public function checkNoVoucher() {
		
		$sql = "
			SELECT
				t.metaforeas_id,
				td.barcode_scan,
				td.track_id,
				td.track_id_group,
				td.date_added AS detail_date_added,
				c1.firstname AS from_firstname,
				c1.lastname  AS from_lastname,
				c2.firstname AS to_firstname,
				c2.lastname  AS to_lastname,
				a.branch_id_to       AS swsto_branch_id_to,
				a.branch_id_to_descr AS swsto_branch_id_to_descr
			FROM oc_track_master t
			LEFT JOIN oc_customer c1 ON c1.customer_id = t.customer_id_from
			INNER JOIN oc_track_details td ON td.track_id_group = t.track_id_group
			LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
			INNER JOIN oc_track_topshop_apostoles a ON a.doctrn_id = td.barcode_scan
			WHERE t.date_added >= '2026-02-1 00:00:00'
			  AND a.voucher_courier = ''
			  AND t.metaforeas_id IN (3,5)
			  AND td.track_id >= 50000
			ORDER BY td.track_id
		";

		return $this->db->query($sql)->rows;
	}

	public function checkSpecialChars() {
		$regex = '[<!@#$%^&*()>]';
		$sql_a = "
			SELECT *
			FROM oc_track_topshop_apostoles
			WHERE voucher_courier REGEXP '" . $this->db->escape($regex) . "'
		";

		$sql_b = "
			SELECT *
			FROM oc_track_details
			WHERE voucher_courier REGEXP '" . $this->db->escape($regex) . "'
		";

		return [
			'topshop_apostoles' => $this->db->query($sql_a)->rows,
			'track_details'     => $this->db->query($sql_b)->rows,
		];
	}

	
}
