<?php
// 20220405: αλλαγή , 'CustomerCode' => str_replace("'", "", $this->oVoucher['Name']) γιατί δεν έπαιρνε τα quotes, φάκελος 1941546946
require_once 'config.php';

ini_set('max_execution_time', 60);

class TaxydromikiOrders {
	
    private $url = "http://mobile.megafrost.gr/api/CustomerDetails/InsertPartnerCourierTransaction";
	public $oVoucher;
	public $voucherNo;
    private $debug = false;

	public function Databind($doctrn_id) {


		$sql = "
			SELECT 
				td.*,
				tm.customer_id_from,
				tm.metaforeas_id,
				CONCAT(c1.firstname, ' ', c1.lastname) AS customer_from_name,
				CONCAT(c2.firstname, ' ', c2.lastname) AS customer_to_name,
				tpd.track_status_name as status_name
			FROM oc_track_details td
			LEFT JOIN oc_track_master tm ON tm.track_id_group = td.track_id_group
			LEFT JOIN oc_customer c1 ON c1.customer_id = tm.customer_id_from
			LEFT JOIN oc_customer c2 ON c2.customer_id = td.customer_id_to 
			LEFT JOIN oc_track_param_details_status tpd ON tpd.track_status_id = td.track_status_id 
			WHERE td.barcode_scan = '" . $this->db->escape($doctrn_id) . "' LIMIT 1
		";
		 $row = $this->db->query($sql)->row;
		 $this->oVoucher = $row;

        return $this->oVoucher;
		
	}
	
	public function CreateJob($doctrn_id) {
		
		$oVoucher = $this->oVoucher;
		
		$reqArr = array(
		  'Barcode' => $doctrn_id
		, 'TransactionStatusCode' => 1000
		, 'CompanyLocationCode' => 'GL001'
		, 'DocumentNo' => $this->oVoucher['OrderId']
		, 'DocumentDescription' => 'ΠΩΛΗΣΗ'
		, 'TotalPackages' => 1
		, 'TotalCollectionValue' => $this->oVoucher['CodAmount']
		, 'TotalTransactionCost' => 0
		, 'DocumentValue1' => 0
		, 'DocumentValue2' => 0
		, 'DocumentValue3' => 0
		, 'DocumentValue4' => 0
		, 'DocumentValue5' => 0
		, 'PartnerLocationCode' => 'ZAC001'
		, 'PickupDatefrom' => date("d-m-Y")
		, 'PickupDateto' => date("d-m-Y")
		, 'PickupTimefrom' => "01-01-1900 07:00:00"
		, 'PickupTimeto' => "01-01-1900 23:00:00"
		, 'DeliveryDatefrom' => date("d-m-Y")
		, 'DeliveryDateto' => date("d-m-Y")
		, 'DeliveryTimefrom' => "01-01-1900 08:00:00"
		, 'DeliveryTimeTo' => "01-01-1900 19:00:00"
		, 'DeliveryInstructions' => 'NA'
		, 'DeliveryComments' => $this->oVoucher['Comments']
		, 'CustomerCode' => str_replace("'", " ", $this->oVoucher['Name'])
		, 'CustomerName' => str_replace("'", " ", $this->oVoucher['Name'])
		, 'CustomerAddress' => str_replace("'", " ", $this->oVoucher['Address'])
		, 'CustomerAddressNumber' => "0"
		, 'CustomerCity' => $this->oVoucher['City']
		, 'CustomerState' => "ΑΤΤΙΚΗ"
		, 'CustomerCountry' => "ΕΛΛΑΔΑ"
		, 'CustomerPost' => $this->oVoucher['Zip']
		, 'CustomerMobile' => $this->oVoucher['Telephone']
		, 'CustomerPhone' => $this->oVoucher['Telephone']
		, 'CustomerFloor' => 0
		, 'CustomerGender' => null
		, 'CustomerEmail' => '@'
		, 'RouteGroup' => null
		, 'RouteGroupOrder' => null
	
		, 'Detail' => array
			(
				array(
					  'Barcode' => $trndocid
					, 'Packages' => 1
					, 'TransactionCost' => 0
					, 'Length' => 0
					, 'Height' => 0
					, 'Width' => 0
					, 'DocumentValue1' => 0
					, 'DocumentValue2' => 0
					, 'DocumentValue3' => 0
					, 'DocumentValue4' => 0
					, 'DocumentValue5' => 0
					, 'TransactionStatusCode' => 1000
					, 'CompanyLocationCode' => 'GL001'	
				)
			)
	);
	
	$postJson = json_encode($reqArr);
	
	
	//echo $postJson;
	
	$postHeaders = array(
		  'Content-Type: application/json'
		, 'APIkey: 1ZFVeu04nsORtc5kD2u8Gkk4rWRNsE1NVY2'
		, 'PartnerCode: ZAK'
		, 'PartnerSubscriptionKey: NMpnJVceMNtkPrE7nEjcCNO8wfaHH4Iq6Ci'
	);
	
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $this->url);
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS, $postJson);  //Post Fields
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $postHeaders);
	$server_output = curl_exec($ch);
	curl_close($ch);
	
	return  $server_output ;
	
}


	
	public function TrackAndTrace($orderId) {
		$xml = array(
			'sAuthKey' => $this->AuthKey,
			'voucherNo' => $orderId,
			'language' => 'el'
		);
		
		$oResult = $this->soap->TrackAndTrace($xml);
		
		return $oResult;
	}
	
	public function getTrackAndTrace($voucherNo) {
		$url = $this->targetEndpoint . '/GetVoucherPdf?authKey='.urlencode($this->AuthKey).'&voucherNo='.$voucherNo.'&format=Sticker&extraInfoFormat=None';
		$url = $this->targetEndpoint . '/TrackAndTrace?authKey='.urlencode($this->AuthKey).'&voucherNo='.$voucherNo.'&language=en';
		
		//echo $url;
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_VERBOSE, 1);
		
		curl_setopt($ch, CURLOPT_URL, $url);
		
		curl_setopt($ch, CURLOPT_TIMEOUT, 300);
		$ch_result = curl_exec($ch);
		
		//$outputfile = 'c:\\adcon\\helpers\\\voucherpdf\\'.$voucherNo.'.pdf';
		//$fp = fopen($outputfile, 'w+');
        //fputs ($fp, $ch_result);
		
		//var_dump($ch_result);
		
		curl_close($ch);
		
		return $ch_result;
	}
	
}
?>