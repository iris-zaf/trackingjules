<?php
ini_set('display_errors', 'On');
ini_set('max_execution_time', '0');


error_reporting(E_ALL);
//https://tracking.zakcret.gr/cli/change_track_notsent.php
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



$updated = new DebugTracking();

echo 'Script DebugTracking updated';

class DebugTracking
{
	public $db;

	public function __construct()
	{
		if (file_exists('../config.php')) {
			require_once('../config.php');
		}
		
		$this->db = new DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE,DB_PORT);
		
		$istorikotita	= $this->db->query( "SELECT
							td.barcode_scan,
							td.topshop_doctrn_id,
							td.aberon_wms_id,
							td.voucher_courier,
							td.voucher_zakcret,
							td.topshop_pl1,
							td.packlist_of_pl1,
							tdt.detail_trans_id,
							tdt.track_id as track_id,
							tdt.track_status_id as track_status_id_scanned,
							tdt.date_added as date_barcode_scanned,
						concat(c.firstname,'' '',c.lastname) as customer_added,
						concat(c2.firstname,'' '',c2.lastname) as customer_to,
						tpds.track_status_name AS track_status_name ,
         
							-- tdt.* 
						  tm.track_group_status_id,
						  tm.metaforeas_id,
						  tm.date_added as date_master,
						  tm.mega_hub_id_to,
						  tm.mega_voucher_sxolia,
						  tm.mega_voucher,
						  tm.mega_hub_id_name_selected
						FROM
					`oc_track_details_trans` tdt
					LEFT JOIN oc_track_details td ON td.track_id = 	tdt.track_id
				INNER JOIN oc_track_master tm ON td.track_id_group = 	tm.track_id_group
					INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = tdt.track_status_id
					INNER JOIN oc_customer c ON c.customer_id=tdt.customer_id_added
					LEFT JOIN oc_customer c2 ON c2.customer_id=td.customer_id_to 
				WHERE 1=1
				-- td.barcode_scan=0000077636
				ORDER BY tdt.date_added,tdt.track_id ASC")->rows;
	}
}

?>