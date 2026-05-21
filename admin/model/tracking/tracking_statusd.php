<?php
class ModelTrackingTrackingStatusD extends Model {

  
	public function addOrderStatus($data) {

		$this->db->query("INSERT INTO " . DB_PREFIX . "track_param_details_status 
							SET track_status_name = '" . $this->db->escape($data['order_status']['track_status_name']) . "',track_status_id_previous = '" . (int)$data['order_status']['track_status_id_previous'] . "',sort_order = '" . (int)$data['order_status']['sort_order'] . "'");

		$id = $this->db->getLastId();
		return $id;
	}
	public function editOrderStatus($track_status_id, $data) {

	$this->db->query("UPDATE " . DB_PREFIX . "track_param_details_status
                          SET track_status_name = '" . $this->db->escape($data['order_status']['track_status_name']) . "',track_status_id_previous = '" . (int)$data['order_status']['track_status_id_previous'] . "',
							sort_order = '" . (int)$data['order_status']['sort_order'] . "'
                         WHERE track_status_id = '" . (int)$track_status_id . "'");

	}
   

    public function deleteOrderStatus($track_status_id) {
        $this->db->query("DELETE FROM " . DB_PREFIX . "track_param_details_status 
                          WHERE track_status_id = '" . (int)$track_status_id . "'");
        $this->cache->delete('order_status');
    }

    public function getOrderStatus($track_status_id) {
        $query = $this->db->query("SELECT track_status_id, track_status_name,track_status_id,track_status_id_previous,sort_order 
                                   FROM " . DB_PREFIX . "track_param_details_status
                                   WHERE track_status_id = '" . (int)$track_status_id . "' LIMIT 1");
        return $query->row;
    }
	public function getOrderStatuses($data = array()) {
        $sql = "SELECT track_status_id,
                   track_status_name,
                   track_status_id_previous,
                   sort_order
            FROM " . DB_PREFIX . "track_param_details_status
            WHERE 1=1";
				
		$sort_data = array(
			'track_status_id',
			'track_status_name',
			'track_status_id_previous',
			'sort_order'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY track_status_name";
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

        $query = $this->db->query($sql);
        return $query->rows;
    }
    

	public function getOrderStatusDescriptions($track_status_id) {
		$sql ="SELECT track_status_name 
						   FROM " . DB_PREFIX . "track_param_details_status
						   WHERE track_status_id = '" . (int)$track_status_id . "' LIMIT 1";
						   
		$query = $this->db->query($sql);
		return $query->rows;   
	}
    public function getTotalOrderStatuses() {
        $query = $this->db->query("SELECT COUNT(*) AS total 
                                   FROM " . DB_PREFIX . "track_param_details_status");
        return $query->row['total'];
    }
}
