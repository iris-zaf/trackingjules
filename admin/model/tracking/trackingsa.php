<?php
class ModelTrackingTrackingsa extends Model {
	public function getTrackingDetail($track_id_group) {
		if ($track_id_group)
		{
			
	

			$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						td.* 
						FROM `oc_track_details` td ";
			
			$sql .= " 	INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
						INNER JOIN oc_customer c1 ON c1.customer_id=td.customer_id_to ";
						
			$sql .= " WHERE 1=1 ";
			$sql .= " AND td.track_id=".(int)$track_id_group;
		
			$query = $this->db->query($sql);

			return $query->row;
		} else {
			return array();
		}
	}

	public function getTrackingDetails($data = array()) {
		$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_to, 
						tpds.track_status_name AS track_status_name ,
						td.* 
						FROM `oc_track_details` td ";
		
		$sql .= " 	INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					INNER JOIN oc_customer c1 ON c1.customer_id=td.customer_id_to ";
						
		$sql .= " WHERE 1=1 ";
		
		//var_dump('edw',$data['filter_track_status_id']);
		if (!empty($data['filter_track_status_id'])  )
		{
			if (is_array($data['filter_track_status_id']))
			{
				$implode = array();
		
				foreach ($data['filter_track_status_id'] as $track_status_id) {
					$implode[] = "td.track_status_id = '" . (int)$track_status_id . "'";
				}

				if ($implode) {
					$sql .= " AND (" . implode(" OR ", $implode) . ")";
				}
			
			}else{
				if ($data['filter_track_status_id'] != '' )
				{
					$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id'] . "'";
				}
			}
		} else {
			$sql .= " AND td.track_status_id > '0'";
		}
		
		

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND td.track_id = '" . (int)$data['filter_track_id'] . "'";
		}

		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
			//$sql .= " AND CONCAT(o.firstname, ' ', o.lastname) LIKE '%" . $this->db->escape($data['filter_customer_id_to']) . "%'";
		}
		if (!empty($data['filter_track_status_id_final'])) {
			$sql .= " AND EXISTS (
				SELECT 1
				FROM oc_track_details td_last
				WHERE td_last.track_id_group = td.track_id_group
				AND td_last.track_id = (
					SELECT MAX(td2.track_id)
					FROM oc_track_details td2
					WHERE td2.track_id_group = td.track_id_group
				)
				AND td_last.track_status_id = '" . (int)$data['filter_track_status_id_final'] . "'
			)";
		}
		if (!empty($data['filter_date_added'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added']) . " 00:00:00'";
		}

		$sort_data = array(
			'track_id',
			'track_group_id',
			'track_status_id',
			'customer_id_to',
			'barcode_scan',
			'topshop_doctrn_id',
			'date_added',

		);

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
		echo $sql;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	
	
	
	public function getTrackingDetailTrans($track_id) {
		
		$sql = "SELECT
					concat(c.firstname,' ',c.lastname) as customer_added,
					tpds.track_status_name AS track_status_name ,
					tdt.* 
				FROM
					`oc_track_details_trans` tdt
					
				INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = tdt.track_status_id
				INNER JOIN oc_customer c ON c.customer_id=tdt.customer_id_added ";
		$sql .= "	WHERE 1=1 ";
		$sql .=	"	AND	track_id ='" . (int)$track_id . "' ORDER BY tdt.detail_trans_id DESC";
		//echo $sql;
		$query = $this->db->query($sql);

		return $query->rows;
	}

	
	public function getTotalTrackingDetails($data = array()) {
			
		$sql = "SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "track_details` td";
		
		$sql .= " WHERE 1=1 ";
		
		//var_dump('edw',$data['filter_track_status_id']);
		if (!empty($data['filter_track_status_id'])  )
		{
			if (is_array($data['filter_track_status_id']))
			{
				$implode = array();
		
				foreach ($data['filter_track_status_id'] as $track_status_id) {
					$implode[] = "td.track_status_id = '" . (int)$track_status_id . "'";
				}

				if ($implode) {
					$sql .= " AND (" . implode(" OR ", $implode) . ")";
				}
			
			}else{
				if ($data['filter_track_status_id'] != '' )
				{
					$sql .= " AND td.track_status_id = '" . (int)$data['filter_track_status_id'] . "'";
				}
			}
		} else {
			$sql .= " AND td.track_status_id > '0'";
		}
		
		/*if (isset($data['filter_topshop_doctrn_id']) && $data['filter_topshop_doctrn_id'] != '') {
			$sql .= " AND tm.state = '" . (int)$data['filter_topshop_doctrn_id'] . "'";
		} else {
			$sql .= " AND tm.state >= 0 ";
		}*/

		if (!empty($data['filter_track_id'])) {
			$sql .= " AND td.track_id = '" . (int)$data['filter_track_id'] . "'";
		}

		if (!empty($data['filter_customer_id_to'])) {
			$sql .= " AND td.customer_id_to = '" . (int)$data['filter_customer_id_to'] . "'";
			//$sql .= " AND CONCAT(o.firstname, ' ', o.lastname) LIKE '%" . $this->db->escape($data['filter_customer_id_to']) . "%'";
		}
	

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND td.date_added >= '" . $this->db->escape($data['filter_date_added']) . " 00:00:00'";
		}

		

		//echo $sql;exit;
		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	
	public function getTrackDetailsStatuses() 
	{

		$track_detail_data = $this->cache->get('track_detail_statuses');

		if (!$track_detail_data) {
			$query = $this->db->query("SELECT track_status_id, track_status_name FROM " . DB_PREFIX . "track_param_details_status WHERE 1=1 ORDER BY sort_order,track_status_id");

			$track_detail_data = $query->rows;

			$this->cache->set('track_detail_statuses', $track_detail_data);
		}
		//var_dump($track_detail_data);
		return $track_detail_data;
		
	}
	
	
}
