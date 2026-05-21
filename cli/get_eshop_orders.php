<?php
ini_set('display_errors', 'On');
error_reporting(E_ALL);

/**
 * Run:
 * php cli/fetch_eshop_orders.php
 */

// ---- autoload DB like your other script ----
function library($class) {
	$file = DIR_SYSTEM . 'library/' . str_replace('\\', '/', strtolower($class)) . '.php';

	if (is_file($file)) {
		include_once($file);
		return true;
	} else {
		return false;
	}
}

spl_autoload_register('library');
spl_autoload_extensions('.php');
$insert_eshop_orders = new GetEshopOrders();
echo 'Script GET ESHOP ORDERS end';
class GetEshopOrders {
   
    public $db;

    public function __construct() {
	
       if (file_exists('../config.php')) {
			require_once('../config.php');
		}
		$this->db = new DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
		
		
		
		$sites[0] ='zakcret.gr';
		$sites[1] ='sneakercage.gr';
		$sites[2] ='outletcenter.gr';
		$sites[3] ='district75.gr';
					
						
		foreach ($sites as $index=>$site) 
		{
			$url  = 'https://www.'.$site.'/index.php?route=information/eshoporders';
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_VERBOSE, 1);
			curl_setopt($ch, CURLINFO_HEADER_OUT, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0); 
			curl_setopt($ch, CURLOPT_TIMEOUT, 30); //timeout in seconds

			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$api_response = curl_exec($ch);
			
			$check_orders = $api_response;
			//var_dump($check_orders);exit;
			$orders = json_decode($check_orders);
			//εδω το close γιατι κανω foreach
			curl_close($ch);
			//var_dump($orders);exit;
			if(is_array($orders) && !empty($orders)){
				foreach ($orders as $order) {

					$insert_sql  = 'INSERT IGNORE INTO `oc_track_eshop_orders` (`order_id`, `order_crc_id`, `telephone`, `site`, `date_added`,`shipping_code`,`shipping_method`,`payment_code`) VALUES ';
					$insert_sql .= '(' . (int)$order->order_id . ',';
					$insert_sql .= '"' . $this->db->escape($order->order_crc_id) . '",';
					$insert_sql .= '"' . $this->db->escape($order->telephone) . '",';
					$insert_sql .= '"' . $this->db->escape($site) . '",';
					$insert_sql .= '"' . $this->db->escape($order->date_added) . '",';
					$insert_sql .= '"' . $this->db->escape($order->shipping_code) . '",';
					$insert_sql .= '"' . $this->db->escape($order->shipping_method) . '",';
					$insert_sql .= '"' . $this->db->escape($order->payment_code) . '")';
					$this->db->query($insert_sql);
					//echo $insert_sql;exit;
					echo 'Orders | order_id:' . (int)$order->order_id . ' order_crc_id:' . $this->db->escape($order->order_crc_id) . ' telephone:' . $this->db->escape($order->telephone) . ' site:' . $this->db->escape($site) .'<br>';
				}
			}
		
			
		 } 
		 
	} 
}

