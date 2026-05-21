<?php
class ModelTrackingDashboard extends Model {
	
	
	public function getTrackingDetails($data = array()) {
		$sql = "SELECT 	
					tpds.track_status_name AS track_status_name,
					COUNT(td.track_status_id) AS total_details
				FROM `oc_track_details` td ";
		
		$sql .= " 	INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = td.track_status_id
					INNER JOIN oc_customer c1 ON c1.customer_id=td.customer_id_to ";
						
		$sql .= " WHERE 1=1 GROUP BY td.track_status_id, tpds.track_status_name";

		//echo $sql;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	
	public function getTotalTrackingMasters($data = array()) {
			
		$sql = "SELECT 
					tpms.track_group_status_name AS track_group_status_name,
					COUNT(tm.track_group_status_id) AS total_master
					FROM oc_track_master tm";
		$sql .= " 	INNER JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id";
		$sql .= " WHERE 1=1 GROUP BY tm.track_group_status_id,tpms.track_group_status_name";
	
		//echo $sql;exit;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getLatestTrackGroups($limit = 5) {
		$limit = (int)$limit;

		$sql = "
			SELECT
				tm.track_id_group,
				tm.date_added,
				tpms.track_group_status_name,
				tpm.name AS metaforeas_name,
				CONCAT(cf.firstname, ' ', cf.lastname) AS customer_from,
				CONCAT(ct.firstname, ' ', ct.lastname) AS customer_to
			FROM oc_track_master tm
			INNER JOIN oc_track_param_master_status tpms ON tpms.track_group_status_id = tm.track_group_status_id
			LEFT JOIN oc_customer cf ON cf.customer_id = tm.customer_id_from
			LEFT JOIN oc_track_param_metaforeas tpm ON tpm.metaforeas_id = tm.metaforeas_id
			LEFT JOIN (
				SELECT td1.track_id_group, td1.customer_id_to
				FROM oc_track_details td1
				JOIN (
					SELECT track_id_group, MAX(date_added) AS maxd
					FROM oc_track_details
					GROUP BY track_id_group
				) t2
				  ON t2.track_id_group = td1.track_id_group
				 AND t2.maxd = td1.date_added
			) lastd
				ON lastd.track_id_group = tm.track_id_group
			LEFT JOIN oc_customer ct
				ON ct.customer_id = lastd.customer_id_to
			WHERE tm.state >= 0
			ORDER BY tm.date_added DESC
			LIMIT {$limit}";
			
		return $this->db->query($sql)->rows;
	}
	public function getNewToday() {
    $sql = "SELECT COUNT(*) AS c
            FROM oc_track_master
            WHERE date_added >= CURDATE()
              AND date_added <  CURDATE() + INTERVAL 1 DAY
              AND state >= 0";
		return (int)$this->db->query($sql)->row['c'];
	}
	public function getCompletedThisMonth() {
    $sql = "SELECT COUNT(*) AS c
            FROM oc_track_master tm
            LEFT JOIN oc_track_param_master_status tpms
              ON tpms.track_group_status_id = tm.track_group_status_id
            WHERE tpms.track_group_status_id = 200
              AND tm.date_modified >= DATE_FORMAT(CURDATE(), '%Y-%m-01 00:00:00')
              AND tm.state >= 0";
		return (int)$this->db->query($sql)->row['c'];
	}
	public function getPendingThisMonth() {
		$sql = "SELECT COUNT(*) AS c
            FROM oc_track_master tm
            LEFT JOIN oc_track_param_master_status tpms
              ON tpms.track_group_status_id = tm.track_group_status_id
            WHERE tpms.track_group_status_id IN (10 , 20 )
              AND tm.date_modified >= DATE_FORMAT(CURDATE(), '%Y-%m-01 00:00:00')
              AND tm.state >= 0";
		return (int)$this->db->query($sql)->row['c'];
	}
	public function getProblematicShipments() {
    $sql = "SELECT COUNT(*) AS c
            FROM oc_track_master tm
            JOIN oc_track_param_master_status s ON s.track_group_status_id = tm.track_group_status_id
            WHERE s.track_group_status_name IN (110, 120)
              AND tm.state >= 0";
    return (int)$this->db->query($sql)->row['c'];
}
}
?>