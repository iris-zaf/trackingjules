<?php
class ModelTrackingIstorikotita extends Model {

    public function getTrackIstorikotita($barcode_scan) {
        $sql = "
            SELECT
                td.barcode_scan,
                td.topshop_doctrn_id,
                td.aberon_wms_id,
                td.voucher_courier,
                td.voucher_zakcret,
                td.topshop_pl1,
                td.packlist_of_pl1,
                tdt.detail_trans_id,
                tdt.track_id AS track_id,
                tdt.track_status_id AS track_status_id_scanned,
                tdt.date_added AS date_barcode_scanned,
                CONCAT(c.firstname, ' ', c.lastname)   AS customer_added,
                CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to,
                tpds.track_status_name  AS track_status_name,
                tm.track_group_status_id,
                tm.metaforeas_id,
                tm.date_added AS date_master,
                tm.mega_hub_id_to,
                tm.mega_voucher_sxolia,
                tm.mega_voucher,
                tm.mega_hub_id_name_selected
            FROM oc_track_details_trans tdt
            LEFT  JOIN oc_track_details td ON td.track_id = tdt.track_id
            INNER JOIN oc_track_master tm ON td.track_id_group  = tm.track_id_group
            INNER JOIN oc_track_param_details_status tpds ON tpds.track_status_id = tdt.track_status_id
            INNER JOIN oc_customer c ON c.customer_id = tdt.customer_id_added
            LEFT  JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to
            WHERE td.barcode_scan = '" . $this->db->escape($barcode_scan) . "'
            ORDER BY tdt.date_added ASC, tdt.track_id ASC
        ";

        $query = $this->db->query($sql);
        return $query->rows;
    }
}
?>