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



$updated = new ChangeTrackNotSent();

echo 'Script ChangeTrackNotSent updated';

class ChangeTrackNotSent
{
	public $db;

	public function __construct()
	{
		if (file_exists('../config.php')) {
			require_once('../config.php');
		}
		
		$this->db = new DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE,DB_PORT);
		//βλεπει ποιες αποστολες  ειναι οριστικοποιημενες και δεν εχει ερθει η μεταφορικη να τις παρει
		$error_status	= $this->db->query( "SELECT tm.date_added,tm.track_id_group,td.track_id,td.barcode_scan ,td.track_status_id FROM oc_track_details t
												LEFT JOIN oc_track_master tm ON tm.track_id_group = t.track_id_group 
												LEFT JOIN oc_track_details td ON tm.track_id_group = td.track_id_group 
											WHERE td.track_status_id = 20 
											AND tm.date_added >= '2026-03-01 00:00:00'
						 AND NOT exists (select 1 from oc_track_details where track_id= td.track_id and track_status_id=90)
												AND tm.date_added <= NOW() - INTERVAL 7 DAY
												GROUP BY track_id")->rows;
		foreach ($error_status as $row)
		{
			//var_dump($row);exit;
			if (!empty($row['track_id'] ))
			{
				
				$this->db->query("INSERT INTO `oc_track_details_trans`(`track_id`, `track_id_group`, `track_status_id`, `customer_id_added`, `customer_group_id_added`, `date_added`, `ip_address`) VALUES ( '" . $row['track_id'] . "','" . $row['track_id_group'] . "',90, 38, 6, NOW(), '31.177.63.246')");
				$detail_trans_id = (int)$this->db->getLastId();
				$this->db->query("UPDATE oc_track_details
									SET track_status_id = 90
								WHERE track_id = '" . $row['track_id'] . "'
								");
								
				/*$this->db->query("UPDATE oc_track_details_trans
									SET track_status_id = 90
								WHERE track_id = '" . $row['track_id'] . "'
								");*/
				
				$this->db->query("INSERT INTO `oc_track_master_trans`(`track_id_group`, `track_group_status_id`, `customer_id`, `date_added`, `ip_address`, `detail_trans_id`) VALUES ( '" . $row['track_id_group'] . "','150', 38, NOW(), '31.177.63.246',$detail_trans_id)");	
				
				$this->db->query("UPDATE oc_track_master
									SET track_group_status_id = 150
								WHERE track_id_group = '" . $row['track_id_group'] . "'
								");
								
				/*$this->db->query("UPDATE oc_track_master_trans
									SET track_group_status_id = 150
								WHERE track_id_group = '" . $row['track_id_group'] . "'
								");*/
				echo 'Updated track_id: ' . (int)$row['track_id'].'-track_id_group:'. (int)$row['track_id_group'] . '<br>';
			}
		}
	}
}

?>