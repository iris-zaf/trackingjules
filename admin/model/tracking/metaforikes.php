<?php
class ModelTrackingMetaforikes extends Model {
	
	 public function addOrderStatus($data) {
        $this->db->query("INSERT INTO " . DB_PREFIX . "track_param_metaforeas 
                          SET name = '" . $this->db->escape($data['order_status']['name']) . "',
						  track_url = '" . $this->db->escape($data['order_status']['track_url']) . "',
						  type = '" . (int)$data['order_status']['type'] . "',
							status = '" . (int)$data['order_status']['status'] . "',
							sort_order = '" . (int)$data['order_status']['sort_order'] . "'");
        $metaforeas_id = $this->db->getLastId();
        $this->cache->delete('order_status');
        return $metaforeas_id;
    }

	public function editOrderStatus($metaforeas_id, $data) {
    $this->db->query("UPDATE " . DB_PREFIX . "track_param_metaforeas
        SET name = '" . $this->db->escape($data['order_status']['name']) . "',
            track_url = '" . $this->db->escape($data['order_status']['track_url']) . "',
            type = '" . (int)$data['order_status']['type'] . "',
            status = '" . (int)$data['order_status']['status'] . "',
			sort_order = '" . (int)$data['order_status']['sort_order'] . "'
        WHERE metaforeas_id = '" . (int)$metaforeas_id . "'");

		$this->cache->delete('order_status');
	}

	
	public function deleteOrderStatus($metaforeas_id) {
		$this->db->query("DELETE FROM " . DB_PREFIX . "track_param_metaforeas WHERE metaforeas_id = '" . (int)$metaforeas_id . "'");

		$this->cache->delete('order_status');
	}
	
	public function getOrderStatus($metaforeas_id) {
        $query = $this->db->query("SELECT metaforeas_id, name,track_url,type,status,sort_order 
                                   FROM " . DB_PREFIX . "track_param_metaforeas
                                   WHERE metaforeas_id = '" . (int)$metaforeas_id . "' LIMIT 1");
        return $query->row;
    }

	public function getOrderStatuses($data = array()) {
        $sql = "SELECT metaforeas_id, name,track_url,type,status,sort_order
            FROM " . DB_PREFIX . "track_param_metaforeas
            WHERE 1=1";
				
		$sort_data = array(
			'metaforeas_id',
			'name',
			'type',
			'status',
			'sort_order'
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY name";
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
	  public function getOrderStatusDescriptions($metaforeas_id) {
        $q = $this->db->query("SELECT name 
                               FROM " . DB_PREFIX . "track_param_metaforeas
                               WHERE metaforeas_id = '" . (int)$metaforeas_id . "' LIMIT 1");
        return array('name' => ($q->num_rows ? $q->row['name'] : ''));
    }

	public function getTotalOrderStatuses() {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "track_param_metaforeas ");

		return $query->row['total'];
	}
	
}