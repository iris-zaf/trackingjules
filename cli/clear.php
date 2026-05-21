<?php
ini_set('display_errors', 'On');
ini_set('max_execution_time', '0');


error_reporting(E_ALL);
//http://localhost/tracking.gr/cli/clear.php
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


exit;
$updated = new Clear();

echo 'Script Sync updated';

class Clear
{
	public $db;

	public function __construct()
	{
		if (file_exists('../config.php')) {
			require_once('../config.php');
		}
		$this->db = new DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE,DB_PORT);
		$tables =  array(
	
				'oc_order',
				'oc_order_history',
				'oc_order_option',
				'oc_order_product',
				'oc_order_recurring',
				'oc_order_recurring_transaction',
				'oc_order_shipment',
				'oc_order_total',
				'oc_order_voucher',
				'oc_coupon',
				'oc_coupon_history',
				'oc_customer_wishlist',
				'oc_session',
				'oc_cart',
				'oc_banner',
				'oc_banner_image',
				'oc_product',
				'oc_product_description',
				'oc_seo_url',
				
				
		);
		//var_export($tables);exit;
		foreach ($tables as $table)
		{
			$truncate_sql = "TRUNCATE TABLE $table";
			$truncate_table = $this->db->query($truncate_sql);
			echo $table.' has been truncated</br>';
		}
		
	}
}

?>