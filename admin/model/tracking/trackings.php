<?php
class ModelTrackingTrackings extends Model {
	public function getTrackingMaster($track_id_group) {
		if ($track_id_group)
		{
			$sql = "SELECT 	
						concat(c1.firstname,' ',c1.lastname) as customer_from, 
						concat(c2.firstname,' ',c2.lastname) as customer_added, 
						concat(c3.firstname,' ',c3.lastname) as customer_modified, 
						tpm.name as metaforeas_name,
						tpms.track_group_status_name AS track_group_status_name ,
						ts.digital_signature,
						tm.* 
						FROM `oc_track_master` tm ";
			
			$sql .= " 	INNER JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
						LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
						LEFT JOIN oc_customer c2 ON c2.customer_id=tm.customer_id_added 
						LEFT JOIN oc_customer c3 ON c3.customer_id=tm.customer_id_modified
						LEFT JOIN oc_track_param_metaforeas tpm ON tpm.metaforeas_id=tm.metaforeas_id 
						LEFT JOIN oc_track_signature ts ON ts.id=tm.track_id_group ";
			$sql .= " WHERE 1=1 ";
			$sql .= " AND tm.track_id_group=".(int)$track_id_group;
		
			$query = $this->db->query($sql);

			return $query->row;
		} else {
			return array();
		}
	}

	public function getTrackingMasters($data = array()) {
		$sql = "SELECT 	
					concat(c1.firstname,' ',c1.lastname) as customer_from, 
					concat(c2.firstname,' ',c2.lastname) as customer_added, 
					concat(c3.firstname,' ',c3.lastname) as customer_modified, 
					tpm.name as metaforeas_name,
					tpms.track_group_status_name AS track_group_status_name ,
					ts.digital_signature,
					tm.* 
					FROM `oc_track_master` tm ";
		
		$sql .= " 	INNER JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
					LEFT JOIN oc_customer c1 ON c1.customer_id=tm.customer_id_from 
					LEFT JOIN oc_customer c2 ON c2.customer_id=tm.customer_id_added 
					LEFT JOIN oc_customer c3 ON c3.customer_id=tm.customer_id_modified
					LEFT JOIN oc_track_param_metaforeas tpm ON tpm.metaforeas_id=tm.metaforeas_id 
					LEFT JOIN oc_track_signature ts ON ts.id=tm.track_id_group ";
		$sql .= " WHERE 1=1 ";
		
		//var_dump('edw',$data['filter_track_group_status_id']);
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
					$sql .= " AND tm.track_group_status_id = '" . (int)$data['track_group_status_id'] . "'";
				}
			}
		} else {
			$sql .= " AND tm.track_group_status_id > '0'";
		}
		
		if (isset($data['filter_state_id']) && $data['filter_state_id'] != '') {
			$sql .= " AND tm.state = '" . (int)$data['filter_state_id'] . "'";
		} else {
			$sql .= " AND tm.state >= 0 ";
		}

		if (!empty($data['filter_track_id_group'])) {
			$sql .= " AND tm.track_id_group = '" . (int)$data['filter_track_id_group'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
			//$sql .= " AND CONCAT(o.firstname, ' ', o.lastname) LIKE '%" . $this->db->escape($data['filter_customer_id_from']) . "%'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND tm.date_added >= '" . $this->db->escape($data['filter_date_added']) . " 00:00:00'";
		}

		if (!empty($data['filter_date_modified'])) {
			//$sql .= " AND DATE(o.date_modified) = DATE('" . $this->db->escape($data['filter_date_modified']) . "')";
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}

		$sort_data = array(
			'track_id_group',   
			'customer_id_from',
			'metaforeas_id',
			'track_group_status_id',
			'state_id',
			'metaforeas_id',
			'metaforeas_voucher',
			'date_added',
			'customer_added',
			'date_modified',
			'customer_modified',
		);

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY track_id_group";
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
		//echo $sql;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	

	public function getTrackingMasterTrans($track_id_group) {
		
		$sql = "SELECT
					concat(c.firstname,' ',c.lastname) as customer_from,
					tpms.track_group_status_name AS track_group_status_name ,
					td.voucher_courier,
					td.topshop_doctrn_id,
					tmt.* 
				FROM
					`oc_track_master_trans` tmt
					
				INNER JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tmt.track_group_status_id
				INNER JOIN oc_customer c ON c.customer_id=tmt.customer_id 
				LEFT JOIN oc_track_details_trans tdt ON tdt.detail_trans_id =tmt.detail_trans_id 
				LEFT JOIN oc_track_details td ON td.track_id =tdt.track_id ";
		$sql .= "	WHERE 1=1 ";
		$sql .=	"	AND	tmt.track_id_group ='" . (int)$track_id_group . "' ORDER BY tmt.master_trans_id DESC";
		//echo $sql;
		$query = $this->db->query($sql);

		return $query->rows;
	}

	public function getOrderOptions($order_id, $order_product_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_option WHERE order_id = '" . (int)$order_id . "' AND order_product_id = '" . (int)$order_product_id . "'");

		return $query->rows;
	}

	public function getOrderVouchers($order_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_voucher WHERE order_id = '" . (int)$order_id . "'");

		return $query->rows;
	}

	public function getOrderVoucherByVoucherId($voucher_id) {
		$query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "order_voucher` WHERE voucher_id = '" . (int)$voucher_id . "'");

		return $query->row;
	}

	public function getOrderTotals($order_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_total WHERE order_id = '" . (int)$order_id . "' ORDER BY sort_order");

		return $query->rows;
	}
	
	public function getTotalTrackingMasters($data = array()) {
			
		$sql = "SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "track_master` tm";
		
		$sql .= " WHERE 1=1 ";
		
		//var_dump('edw',$data['filter_track_group_status_id']);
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
					$sql .= " AND tm.track_group_status_id = '" . (int)$data['track_group_status_id'] . "'";
				}
			}
		} else {
			$sql .= " AND tm.track_group_status_id > '0'";
		}
		
		if (isset($data['filter_state_id']) && $data['filter_state_id'] != '') {
			$sql .= " AND tm.state = '" . (int)$data['filter_state_id'] . "'";
		} else {
			$sql .= " AND tm.state >= 0 ";
		}

		if (!empty($data['filter_track_id_group'])) {
			$sql .= " AND tm.track_id_group = '" . (int)$data['filter_track_id_group'] . "'";
		}

		if (!empty($data['filter_customer_id_from'])) {
			$sql .= " AND tm.customer_id_from = '" . (int)$data['filter_customer_id_from'] . "'";
			//$sql .= " AND CONCAT(o.firstname, ' ', o.lastname) LIKE '%" . $this->db->escape($data['filter_customer_id_from']) . "%'";
		}
		if (!empty($data['filter_metaforeas_id'])) {
			$sql .= " AND tm.metaforeas_id = '" . (int)$data['filter_metaforeas_id'] . "'";
		}

		if (!empty($data['filter_date_added'])) {
			$sql .= " AND tm.date_added >= '" . $this->db->escape($data['filter_date_added']) . " 00:00:00'";
		}

		if (!empty($data['filter_date_modified'])) {
			//$sql .= " AND DATE(o.date_modified) = DATE('" . $this->db->escape($data['filter_date_modified']) . "')";
			$sql .= " AND tm.date_modified >= '" . $this->db->escape($data['filter_date_modified']) . " 00:00:00'";
		}

		//echo $sql;exit;
		$query = $this->db->query($sql);

		return $query->row['total'];
	}

	public function getTotalOrdersByStoreId($store_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE store_id = '" . (int)$store_id . "'");

		return $query->row['total'];
	}

	public function getTotalOrdersByOrderStatusId($order_status_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE order_status_id = '" . (int)$order_status_id . "' AND order_status_id > '0'");

		return $query->row['total'];
	}

	public function getTotalOrdersByProcessingStatus() {
		$implode = array();

		$order_statuses = $this->config->get('config_processing_status');

		foreach ($order_statuses as $order_status_id) {
			$implode[] = "order_status_id = '" . (int)$order_status_id . "'";
		}

		if ($implode) {
			$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE " . implode(" OR ", $implode));

			return $query->row['total'];
		} else {
			return 0;
		}
	}

	public function getTotalOrdersByCompleteStatus() {
		$implode = array();

		$order_statuses = $this->config->get('config_complete_status');

		foreach ($order_statuses as $order_status_id) {
			$implode[] = "order_status_id = '" . (int)$order_status_id . "'";
		}

		if ($implode) {
			$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE " . implode(" OR ", $implode) . "");

			return $query->row['total'];
		} else {
			return 0;
		}
	}

	public function getTotalOrdersByLanguageId($language_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE language_id = '" . (int)$language_id . "' AND order_status_id > '0'");

		return $query->row['total'];
	}

	public function getTotalOrdersByCurrencyId($currency_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order` WHERE currency_id = '" . (int)$currency_id . "' AND order_status_id > '0'");

		return $query->row['total'];
	}
		
	public function createInvoiceNo($order_id) {
		$order_info = $this->getOrder($order_id);

		if ($order_info && !$order_info['invoice_no']) {
			$query = $this->db->query("SELECT MAX(invoice_no) AS invoice_no FROM `" . DB_PREFIX . "order` WHERE invoice_prefix = '" . $this->db->escape($order_info['invoice_prefix']) . "'");

			if ($query->row['invoice_no']) {
				$invoice_no = $query->row['invoice_no'] + 1;
			} else {
				$invoice_no = 1;
			}

			$this->db->query("UPDATE `" . DB_PREFIX . "order` SET invoice_no = '" . (int)$invoice_no . "', invoice_prefix = '" . $this->db->escape($order_info['invoice_prefix']) . "' WHERE order_id = '" . (int)$order_id . "'");

			return $order_info['invoice_prefix'] . $invoice_no;
		}
	}

	public function getOrderHistories($order_id, $start = 0, $limit = 10) {
		if ($start < 0) {
			$start = 0;
		}

		if ($limit < 1) {
			$limit = 10;
		}

		$query = $this->db->query("SELECT oh.date_added, os.name AS status, oh.comment, oh.notify FROM " . DB_PREFIX . "order_history oh LEFT JOIN " . DB_PREFIX . "order_status os ON oh.order_status_id = os.order_status_id WHERE oh.order_id = '" . (int)$order_id . "' AND os.language_id = '" . (int)$this->config->get('config_language_id') . "' ORDER BY oh.date_added DESC LIMIT " . (int)$start . "," . (int)$limit);

		return $query->rows;
	}

	public function getTotalOrderHistories($order_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "order_history WHERE order_id = '" . (int)$order_id . "'");

		return $query->row['total'];
	}

	public function getTotalOrderHistoriesByOrderStatusId($order_status_id) {
		$query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "order_history WHERE order_status_id = '" . (int)$order_status_id . "'");

		return $query->row['total'];
	}
	
	public function getEmailsByProductsOrdered($products, $start, $end) {
		$implode = array();

		foreach ($products as $product_id) {
			$implode[] = "op.product_id = '" . (int)$product_id . "'";
		}

		$query = $this->db->query("SELECT DISTINCT email FROM `" . DB_PREFIX . "order` o LEFT JOIN " . DB_PREFIX . "order_product op ON (o.order_id = op.order_id) WHERE (" . implode(" OR ", $implode) . ") AND o.order_status_id <> '0' LIMIT " . (int)$start . "," . (int)$end);

		return $query->rows;
	}

	public function getTotalEmailsByProductsOrdered($products) {
		$implode = array();

		foreach ($products as $product_id) {
			$implode[] = "op.product_id = '" . (int)$product_id . "'";
		}

		$query = $this->db->query("SELECT COUNT(DISTINCT email) AS total FROM `" . DB_PREFIX . "order` o LEFT JOIN " . DB_PREFIX . "order_product op ON (o.order_id = op.order_id) WHERE (" . implode(" OR ", $implode) . ") AND o.order_status_id <> '0'");

		return $query->row['total'];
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
	
	public function getStates() 
	{
		
		$track_states_data = $this->cache->get('track_states');

		if (!$track_states_data) {
			
			$track_states_data[0] = array( 'id'=>	1,	'name'	=>	'Active');
			$track_states_data[1] = array( 'id'=>	2,	'name'	=>	'Archive');	
			$track_states_data[2] = array( 'id'=>	0,	'name'	=>	'Deleted');
			$track_states_data[3] = array( 'id'=>	-1,	'name'	=>	'Trashed');			
			

			$this->cache->set('track_states', $track_states_data);
		}
	
		return $track_states_data;
		
	}
	
}
