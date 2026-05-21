<?php
class ModelTrackingOdigoi extends Model {

	public function oristikopoisi_kai_apostoli_Voucher_odigoi($track_id_group) 
	{
		// master history 
		$this->tracking->insertMasterHistory($track_id_group, 100 );
		
		$track_details = $this->tracking->getDetailsFromTrackIdGroup($track_id_group);
		//var_dump($track_details);exit;
		//detail history update
		foreach ($track_details as $detail) {
			$this->tracking->insertDetailHistory($detail['track_id'],$track_id_group, 100 );
		}
		
	}

	

	
}?>