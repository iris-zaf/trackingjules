<?php
ini_set('display_errors', 'On');
ini_set('max_execution_time', '0');
error_reporting(E_ALL);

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

$updated = new FixCustomerIdTo();
echo 'Script FixCustomerIdTo finished';

class FixCustomerIdTo
{
    public $db;

    public function __construct()
    {
        if (file_exists('../config.php')) {
            require_once('../config.php');
        }

        $this->db = new DB(DB_DRIVER, DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT);
		
		//to having gia na min fernei ta swsto_customer_id = null
        $result = $this->db->query("
				select  track_id,track_id_group,customer_id_to,barcode_scan,CASE WHEN customer_id_to=0 THEN (select (SELECT
						customer_id 
					FROM
						oc_customer 
					WHERE
						branch_id_to = topshop_store_id 
					)  from oc_track_topshop_apostoles where (doctrn_id=barcode_scan or extrastring1=barcode_scan) ) END AS swsto_customer_id from oc_track_details where customer_id_to=0 and track_id_group>50508 and track_status_id>10
					HAVING swsto_customer_id IS NOT NULL
			")->rows;
		//var_dump($result);exit;
        if (!empty($result)) {

			foreach ($result as $row) {
				if (!empty($row['swsto_customer_id'])) 
				{
					$this->db->query("
						UPDATE oc_track_details  td
						INNER JOIN oc_track_topshop_apostoles tta 
							ON (tta.doctrn_id = td.barcode_scan OR tta.extrastring1 = td.barcode_scan)
						INNER JOIN oc_customer c 
							ON c.topshop_store_id = tta.branch_id_to
						SET customer_id_to = '" . $row['swsto_customer_id'] . "'
						WHERE track_id = '" . $row['track_id'] . "'
						  AND customer_id_to = 0 
						  AND td.track_id_group > 50508
						  AND td.track_status_id > 10
					");

					echo 'ok:  track_id=' . $row['track_id'] . ' track_id_group=' . $row['track_id_group']
					   . ' customer_id_to=' . $row['swsto_customer_id '];
				}else{
					echo 'Δεν βρέθηκε πελάτης για διόρθωση.';
				}
				
			}
		}
        echo 'Telos';
    }
}
?>