<?php
class ModelTrackingApostoles extends Model {

	public function addApostoliTemp($post_data) {
		
		// master
		$track_id_group = $this->tracking->insertMaster($post_data,0);
		
		$this->db->query("REPLACE INTO oc_track_signature SET digital_signature = '" . $post_data['digital_signature'] . "' , id = '" . $track_id_group . "'");
		
		// master history 
		$this->tracking->insertMasterHistory($track_id_group, 10 );

		//detail history - pass index to match customer_id with doctrn_id
		//var_dump(array_unique($post_data['topshop_doctrnids']));exit;
		foreach (array_unique($post_data['topshop_doctrnids']) as $index => $docid) 
		{
			#mono an exei value
			if ($docid)
			{
				$detail_trans_id = $this->tracking->insertDetail($track_id_group, $docid, $post_data , 10, $index);
			}
		}

		return $track_id_group;
	}
	
	public function updateApostoliTemp($post_data, $track_id_group) {


		$old_group = (int)$track_id_group;
		/*echo ("DELETE FROM oc_track_details_trans WHERE track_id_group=".$old_group);exit;*/
		$this->db->query("DELETE FROM oc_track_details_trans WHERE track_id_group=".$old_group);
		$this->db->query("DELETE FROM oc_track_details       WHERE track_id_group=".$old_group);
		$this->db->query("DELETE FROM oc_track_master_trans  WHERE track_id_group=". $old_group);
		$this->db->query("DELETE FROM oc_track_master        WHERE track_id_group=". $old_group);
		$this->db->query("DELETE FROM oc_track_signature     WHERE id=". $old_group);

		// create NEW master
		$new_group = (int)$this->tracking->insertMaster($post_data, 0);
		
		$this->db->query("REPLACE INTO oc_track_signature SET digital_signature = '" . $post_data['digital_signature'] . "' , id = '" . $new_group . "'");
		
		$this->tracking->insertMasterHistory($new_group, 10);

		foreach ($post_data['topshop_doctrnids'] as $index => $docid) {
			$docid = trim((string)$docid);
			if ($docid === '') continue;

			$this->tracking->insertDetail($new_group, $docid, $post_data, 10, $index);
		}

		//echo $new_group;
		return $new_group;

	}

	
	public function oristikopoisi_apostolis($track_id_group) 
	{
		
		// master history 
		$this->tracking->insertMasterHistory($track_id_group, 20 );
		
		$track_details = $this->tracking->getDetailsFromTrackIdGroup($track_id_group);
		//var_dump($track_details);exit;
		//detail history update
		foreach ($track_details as $detail) {
			$this->tracking->insertDetailHistory($detail['track_id'],$track_id_group, 20 );
		}
		
	}
	public function getCustomersHubForDropdown($data=array()) {
		$sql = "SELECT customer_id,
					   TRIM(CONCAT(firstname, ' ', lastname)) AS name,
					   email
				FROM " . DB_PREFIX . "customer
				WHERE status = 1 and (customer_group_id in (4,5) or customer_id=48)";

		$sql .= " ORDER BY customer_id ASC";
		//echo $sql;exit;
		$query = $this->db->query($sql);
		return $query->rows;
	}
	

	public function getCustomersForDropdown($data=array()) {
		$sql = "SELECT customer_id,
					   TRIM(CONCAT(firstname, ' ', lastname)) AS name,
					   email
				FROM " . DB_PREFIX . "customer
				WHERE status = 1 ";

		$sql .= " ORDER BY name ASC";
		//echo $sql;exit;
		$query = $this->db->query($sql);
		return $query->rows;
	}
	public function getVouchers($data = array()) {
		$sql = "SELECT 	tm.*,
						tpms.track_group_status_id,
						tmt.track_group_status_id,
						tpm.metaforeas_id
						
				FROM " . DB_PREFIX . "track_master tm 
					LEFT JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id=tm.track_group_status_id
					LEFT JOIN oc_track_master_trans tmt ON tmt.track_id_group = tm.track_id_group 
					LEFT JOIN oc_track_param_metaforeas tpm ON tpm.metaforeas_id = tm.metaforeas_id 
					
				WHERE (customer_id = '" . (int)$this->customer->getId() . "')";
				
		if (isset($data['start']) || isset($data['limit'])) {
			if ($data['start'] < 0) {
				$data['start'] = 0;
			}

			if ($data['limit'] < 1) {
				$data['limit'] = 20;
			}
			
			$sql .= " GROUP BY track_id_group ";
			$sql .= " ORDER BY track_id_group DESC";
			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}
		if (isset($this->request->get['dev']))
		{
			echo($sql);
		}
		//echo($sql);exit;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getDocumentByDoctrnId($doctrn_id) {
		$sql = "SELECT 
					td.*,
					tm.track_id_group,
					tm.metaforeas_id,
					tm.customer_id_from,
					tm.track_group_status_id,
					tm.sxolia,
					tm.metaforeas_voucher,
					tpds.track_status_name,
					tpms.track_group_status_name,
					tpm.name as metaforeas_name,
					c_to.firstname as customer_to_firstname,
					c_to.lastname as customer_to_lastname,
					c_from.firstname as customer_from_firstname,
					c_from.lastname as customer_from_lastname
				FROM " . DB_PREFIX . "track_details td
				LEFT JOIN " . DB_PREFIX . "track_master tm ON tm.track_id_group = td.track_id_group
				LEFT JOIN " . DB_PREFIX . "track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
				LEFT JOIN " . DB_PREFIX . "track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
				LEFT JOIN " . DB_PREFIX . "track_param_metaforeas tpm ON tpm.metaforeas_id = tm.metaforeas_id
				LEFT JOIN " . DB_PREFIX . "customer c_to ON c_to.customer_id = td.customer_id_to
				LEFT JOIN " . DB_PREFIX . "customer c_from ON c_from.customer_id = tm.customer_id_from
				WHERE td.topshop_doctrn_id = '" . (int)$doctrn_id . "'
				LIMIT 1";
		
		$query = $this->db->query($sql);
		
		return $query->row;
	}

	public function getApostolesFromTopshop($doctrn_id) {
		$sql = "SELECT 
					ta.*,
					c_from.customer_id as customer_id_from,
					TRIM(CONCAT(c_from.firstname, ' ', c_from.lastname)) AS customer_name_from,
					c_from.email as email_from,
					c_to.customer_id as customer_id_to,
					TRIM(CONCAT(c_to.firstname, ' ', c_to.lastname)) AS customer_name_to,
					c_to.email as email_to
					
					
				FROM oc_track_topshop_apostoles ta
				
				LEFT JOIN oc_customer c_from ON c_from.topshop_store_id = ta.branch_id_from AND c_from.customer_id ='". $this->customer->getId(). "' AND c_from.status = 1 
				LEFT JOIN oc_customer c_to ON c_to.topshop_store_id = ta.branch_id_to AND c_to.status = 1 
				
				WHERE 1=1 ";
		
		if(strpos($doctrn_id, 'HB-') !== false){
			$sql .= " AND ta.wms_id = '" . $this->db->escape(str_replace('HB-','',$doctrn_id))."' OR ta.doctrn_id = '" . $this->db->escape(str_replace('HB-','',$doctrn_id))."' OR ta.extrastring1 = '" . $this->db->escape($doctrn_id)."'";
		}else{
			$sql .= " AND ta.wms_id = '" . $this->db->escape($doctrn_id)."' OR ta.doctrn_id = '" . $this->db->escape($doctrn_id)."' OR ta.extrastring1 = '" . $this->db->escape($doctrn_id)."'";
		}
		//echo $sql;exit;
		$query = $this->db->query($sql);
		
		return $query->row;
	}

	public function getAllApostoles($data = array()) {
		$sql = "SELECT * FROM oc_track_topshop_apostoles";
		
		
		//echo $sql;exit;
		//echo $sql;exit;
		$query = $this->db->query($sql);
		
		return $query->rows;
	}
	
	public function getMetaforeaNameById($metaforeas_id) {
		$result = $this->db->query("SELECT name FROM oc_track_param_metaforeas WHERE metaforeas_id = '" . (int)$metaforeas_id . "'")->row;
		
		return $result['name'];
	}

	
	
	public function getMetaforeas($data = array()) {
		$sql = "SELECT * FROM oc_track_param_metaforeas where status = 1 ORDER BY sort_order ASC";
	
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getMetaforeasByCourierCode($topshop_courier_id) {
		$query = $this->db->query("
			SELECT metaforeas_id
			FROM oc_track_param_metaforeas
			WHERE topshop_courier_id = '" . (int)$topshop_courier_id . "'
			LIMIT 1
		");
		
		return (isset($query->row['metaforeas_id']) ? $query->row['metaforeas_id'] : 0);
	}
	public function getTotalVouchers($data) {
		$sql = "SELECT * FROM oc_track_master ";
	
		$query = $this->db->query($sql);
		//echo $query;exit;
		return $query->rows;
	}

}?>