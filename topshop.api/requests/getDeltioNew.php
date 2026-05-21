<?php
//http://192.168.8.7/topshop.api/requests/getDeltioNew.php?id=1140182
//http://192.168.8.7/topshop.api/requests/getDeltioNew.php?id=2789116993&eshop_prepaid=2243082&site=zakcret.gr&dev=1
    $ipaddress = '';
	if (getenv('HTTP_CLIENT_IP'))
		$ipaddress = getenv('HTTP_CLIENT_IP');
	else if(getenv('HTTP_X_FORWARDED_FOR'))
		$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
	else if(getenv('HTTP_X_FORWARDED'))
		$ipaddress = getenv('HTTP_X_FORWARDED');
	else if(getenv('HTTP_FORWARDED_FOR'))
		$ipaddress = getenv('HTTP_FORWARDED_FOR');
	else if(getenv('HTTP_FORWARDED'))
		$ipaddress = getenv('HTTP_FORWARDED');
	else if(getenv('REMOTE_ADDR'))
		$ipaddress = getenv('REMOTE_ADDR');
	else
		$ipaddress = 'UNKNOWN';
	
	$accepted_addresses = array('::1','83.235.18.221',
									'79.129.37.96',
									'62.103.204.2',
									'62.103.30.240',
									'79.129.49.154',
									'62.103.53.90',
									'94.70.173.128',
									'94.70.173.127',
									'94.70.173.137',
									'94.70.173.132',
									'87.203.126.203',
									'94.70.248.173',
									'94.70.165.126',
									'79.129.68.46',
									'80.107.88.216',
									'62.103.215.54',
									'94.70.173.124',
									'80.106.194.40',
									'85.72.62.208',
									'80.106.182.250',
									'85.72.43.39',
									'94.70.129.62',
									'94.70.156.85',
									'94.70.244.70',
									'94.71.117.166',
									'94.70.130.1',
									'79.129.12.33',
									'212.205.232.192',
									'62.103.201.69',
									'85.72.46.68',
									'94.70.228.138',
									'85.72.60.16',
									'94.71.117.213',
									'62.103.215.54',
									'62.103.237.83',
									'80.106.230.124',
									'31.177.63.248',

					);
	//var_dump($ipaddress);exit;
	//if (in_array($ipaddress,$accepted_addresses) || like_match('%192.168%',$ipaddress)== true )
	if (isset($_GET['id']) && (in_array($ipaddress,$accepted_addresses) || like_match('%192.168%',$ipaddress)== true ))
	{
		

	
		/* connect to the db */

		//$serverName = "(local)";
		$serverName = "192.168.8.2";
		//$serverName = "(local)\WEBDEVPC";
		//$serverName = ".";

		/* Get UID and PWD from application-specific files.  */
		$uid = "sa";
		$pwd = "zakcretsa!";
		//$pwd = "zakcret123!@#";
		
		
		$connectionInfo = array( "UID"=>$uid, "PWD"=>$pwd, "Database"=>"ts_zakcret_ae","CharacterSet" => "UTF-8" );

		/* Connect using SQL Server Authentication. */
		$conn = sqlsrv_connect( $serverName, $connectionInfo);
		if( $conn === false )
		{
			 echo "Unable to connect.</br>";
			 die( print_r( sqlsrv_errors(), true));
		}
	
		
		
		// The ID you want to query
		$id = $_GET['id'];
		
		$linked_server = '';
		if (isset($_GET['eshop_prepaid']) && !empty($_GET['eshop_prepaid']) ) //eshop
		{
			$_GET['br'] = 'BR98';
			$_GET['db'] = 'eshop';
			
		}
		//$linked_server_aigalew = '[BR05].[ts_aigaleo_new].';
		//http://192.168.8.7/topshop.api/requests/getDeltio.php?id=80774367&br=BR05&db=ts_aigaleo_new
		if (isset($_GET['br']) && !empty($_GET['br']) && isset($_GET['db']) && !empty($_GET['db'])) //call LINKSERVER
		{
			$linked_server = '['.$_GET['br'].'].['.$_GET['db'].'].';
		
			/* [BR05].[ts_aigaleo_new] */
			/*$sql = "select * from [dbo].[doctrn] dtr WHERE 1=1 ";*/
			$sql = "SELECT DISTINCT dtr.ID as doctrn_id, 
							dtr.ExtraString1 as extrastring1,
							dtr.ExtraString3 as extrastring3,
							dtp.WHLCodeIDFrom as ap_xwros_from, 
							wh_from.Descr as ap_xwros_from_descr, 
							dtp.WHLCodeIDto as ap_xwros_to, 
							wh_to.Descr as ap_xwros_to_descr, 
							wh_br_from.CodeId as branch_id_from,
							wh_br_from.Description as branch_id_from_descr,
							wh_br_to.CodeId as branch_id_to,
							wh_br_to.Description as branch_id_to_descr ,
							dtr.adc_courier_number as voucher_courier,
							met.code as voucher_courier_code,
							met.Descr as voucher_courier_name,
							dtp.Ship_amID,
							dtp.TransID,
							dtr.doccode,
							dtr.Upd as doccode_status,
							dtr.Number AS doccode_number,
							'' AS packlist_of_pl1 
						  
					FROM ".$linked_server."[dbo].[doctrn] dtr with (NOLOCK)
							  INNER JOIN ".$linked_server."[dbo].[doctrnplus] dtp ON dtp.trndocid=dtr.id 
							  INNER JOIN ".$linked_server."[dbo].[itemtrn] itr ON itr.trndocid=dtr.id 
							  LEFT JOIN WHLOCATION wh_from ON wh_from.CodeID=dtp.WHLCodeIDFrom 
							  LEFT JOIN WHLOCATION wh_to ON wh_to.CodeID=dtp.WHLCodeIDto 
							  LEFT JOIN BRANCH wh_br_from ON wh_br_from.CodeID=wh_from.BranchID 
							  LEFT JOIN BRANCH wh_br_to ON wh_br_to.CodeID=wh_to.BranchID 
							  LEFT JOIN TRANSPORTER met  ON met.ID = dtp.TransID

					WHERE 1=1 
						AND dtr.docdate >= DATEADD(DAY, -30, GETDATE()) ";
					
						   
			$wms_id = 0;
			if (isset($_GET['eshop_prepaid']) && !empty($_GET['eshop_prepaid']) ) //eshop
			{
				#argouse poly apo tis arxes me search to extrasting
				
				$sql .=" AND dtr.ExtraString3= CAST(? AS VARCHAR) ";
				$order_id = $_GET['eshop_prepaid'];
				$wms_id = $id;
				//var_dump($order_id);exit;
				$params = [(int)$order_id];
				
				// Execute query
				$stmt = sqlsrv_query($conn, $sql, $params);
				//var_dump($stmt);exit;
				if ($stmt === false) {
					//eskase to sql
					if (isset($_GET['dev']) ) //dev
					{
						die(print_r(sqlsrv_errors(), true));
					}
					http_response_code(400);
					exit;
				}

				// Fetch the row
				$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
				
				$json = array();
				
				
				if ($row) {
					//echo "Found record:\n";
					
					if (!empty($row["Ship_amID"]) ) 
					{
						
						$finalsql = "SELECT DISTINCT
										  dtr.ID AS doctrn_id,
										  dtr.ExtraString1 AS extrastring1,
										  dtr.ExtraString3 AS extrastring3,
										  dtp.WHLCodeIDFrom AS ap_xwros_from,
										  wh_from.Descr AS ap_xwros_from_descr,
										  dtr.ExtraString3 AS ap_xwros_to,
										  wh_to.Descr AS ap_xwros_to_descr,
										  wh_br_from.CodeId AS branch_id_from,
										  wh_br_from.Description AS branch_id_from_descr,
										  wh_br_to.CodeId AS branch_id_to,
										  wh_br_to.Description AS branch_id_to_descr,
										  dtr.adc_courier_number AS voucher_courier,
										  met.code AS voucher_courier_code,
										  met.Descr AS voucher_courier_name,
										  dtp.Ship_amID,
										  dtp.TransID,
										  dtr.doccode,
										  dtr.Upd AS doccode_status,
										  dtr.Number AS doccode_number,
										  '' AS packlist_of_pl1
										FROM
										  [BR98].[eshop].[dbo].[doctrn] dtr WITH (NOLOCK)
										  INNER JOIN [BR98].[eshop].[dbo].[doctrnplus] dtp ON dtp.trndocid= dtr.id
										  INNER JOIN [BR98].[eshop].[dbo].[itemtrn] itr ON itr.trndocid= dtr.id
										  LEFT JOIN WHLOCATION wh_from ON wh_from.CodeID= dtp.WHLCodeIDFrom
										  LEFT JOIN WHLOCATION wh_to ON wh_to.BranchID = dtr.ExtraString3 and wh_to.Descr like '%Δεσμευμένα%'
										  LEFT JOIN BRANCH wh_br_from ON wh_br_from.CodeID= wh_from.BranchID
										  LEFT JOIN BRANCH wh_br_to ON wh_br_to.CodeID= dtr.ExtraString3 
										  LEFT JOIN TRANSPORTER met ON met.ID = dtp.TransID
						  
					

								WHERE 1=1 
									AND dtr.docdate >= DATEADD(DAY, -30, GETDATE()) AND dtr.doccode IN ('ΛΑΔ','ΛΑΣ','ΛΑΟ','ΛΔΔ') ";
						$finalsql .=" AND dtr.ExtraString3 != CAST(? AS VARCHAR) ";
						$finalsql .="  AND dtp.Ship_amID= ? ";
						$sql = $finalsql;
						$order_id = $_GET['eshop_prepaid'];
						$Ship_amID = $row["Ship_amID"];
						$wms_id = $id;
						//var_dump($order_id,$Ship_amID);exit;
						$params = [(int)$order_id,$Ship_amID];
						
						
					}	
				}
			}else{
				
				$sql .=" AND dtr.doccode='ΔΕΣ' AND itr.id>0  AND  itr.trndocid= ?";
				$params = [$id];
			}
			

		}else{
		
			$sql = "SELECT DISTINCT dtr.ID as doctrn_id, 
							dtr.ExtraString1 as extrastring1,
							dtp.WHLCodeIDFrom as ap_xwros_from, 
							wh_from.Descr as ap_xwros_from_descr, 
							dtp.WHLCodeIDto as ap_xwros_to, 
							wh_to.Descr as ap_xwros_to_descr, 
							wh_br_from.CodeId as branch_id_from,
							wh_br_from.Description as branch_id_from_descr,
							wh_br_to.CodeId as branch_id_to,
							wh_br_to.Description as branch_id_to_descr ,
							dtr.adc_courier_number as voucher_courier,
							met.code as voucher_courier_code,
							met.Descr as voucher_courier_name,
							dtp.Ship_amID,
							dtp.TransID,
							dtr.doccode,
							dtr.Upd as doccode_status,
							dtr.Number AS doccode_number,
							-- Subquery to get the unique, comma-separated DocTrnIDSource values
							  STUFF((
								SELECT DISTINCT ',' + CAST(tr.DocTrnIDSource AS VARCHAR)
								FROM TRANSFORMITEM tr
								WHERE tr.DocTrnIDTarget = dtr.ID
								FOR XML PATH('')
							  ), 1, 1, '') AS packlist_of_pl1
							
							
						  
					FROM doctrn dtr with (NOLOCK)
							  INNER JOIN doctrnplus dtp ON dtp.trndocid=dtr.id 
							  INNER JOIN itemtrn itr ON itr.trndocid=dtr.id 
							  LEFT JOIN TRANSFORMITEM tr ON tr.DocTrnIDSource = dtp.trndocid
							  INNER JOIN WHLOCATION wh_from ON wh_from.CodeID=dtp.WHLCodeIDFrom 
							  LEFT JOIN WHLOCATION wh_to ON wh_to.CodeID=dtp.WHLCodeIDto 
							  INNER JOIN BRANCH wh_br_from ON wh_br_from.CodeID=wh_from.BranchID 
							  LEFT JOIN BRANCH wh_br_to ON wh_br_to.CodeID=wh_to.BranchID 
							  LEFT JOIN TRANSPORTER met  ON met.ID = dtp.TransID

					WHERE 1=1 
					AND dtr.docdate >= DATEADD(DAY, -30, GETDATE()) 
					AND itr.id>0 ";
						   
				   
		
			$wms_id = 0;
			if (isset($_GET['wms']) ) //aberon
			{
				#argouse poly apo tis arxes me search to extrasting
				// var_dump('mesa');exit;
				
				$sql .=" AND dtr.doccode='ΔΕΣ'";
				//$sql .=" AND  dtr.ExtraString1= CAST(? AS VARCHAR) ";
				
				//periptosi xwroy 53 na diavazei to id kai oxi to extrastring gt ekei einia null
				 $sql .= " AND (
                CASE 
                    WHEN dtp.WHLCodeIDFrom = 53 THEN CAST(dtr.id AS VARCHAR(50))
                    ELSE dtr.ExtraString1
                END
              ) = CAST(? AS VARCHAR(50))";
				$wms_id = $id;
				$params = [(int)$wms_id];
			}
			else{
				#τα ΠΛ1 ειναι μονο από αποθήκη Α
				$sql .=" AND dtr.doccode in ('ΔΕΣ','ΠΛ1','ΠΑΚ') AND  itr.trndocid= ?";
				$params = [$id];
			}
		}
		// Prepare parameters array
		//var_dump($params);exit;
		
		if (isset($_GET['dev']) ) //dev
		{
			if (isset($_GET['wms']) && !isset($_GET['eshop_prepaid']) ) //aberon
			{
				$debug_sql_wms = $sql;
				foreach ($params as $param) {
					$value = is_numeric($param) ? $param : "'$param'";
					$debug_sql_wms = preg_replace('/\?/', $value, $debug_sql_wms, 1);
				}

				echo "<pre>Query WMS:\n" . $debug_sql_wms . "</pre>";
				
			}elseif (isset($_GET['eshop_prepaid']) ) //dev
			{
				$debug_sql = $finalsql;
				foreach ($params as $param) {
					$value = is_numeric($param) ? $param : "'$param'";
					$debug_sql = preg_replace('/\?/', $value, $debug_sql, 1);
				}

				echo "<pre>Prepaid Query:\n" . $debug_sql . "</pre>";
			}
			
			else{
				echo str_replace('?',$id,$sql);
				$debug_sql_des = $sql;
				foreach ($params as $param) {
					$value = is_numeric($param) ? $param : "'$param'";
					$debug_sql_des = preg_replace('/\?/', $value, $debug_sql_des, 1);
				}

				echo "<pre>Query DES:\n" . $debug_sql_des . "</pre>";
			}
			//exit;
		}
		// Execute query
		$stmt = sqlsrv_query($conn, $sql, $params);
		//var_dump($stmt);exit;
		if ($stmt === false) {
			//eskase to sql
			if (isset($_GET['dev']) ) //dev
			{
				die(print_r(sqlsrv_errors(), true));
			}
			http_response_code(400);
			exit;
		}

		// Fetch the row
		$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
		
		$json = array();
		if (isset($_GET['dev']) ) //dev
		{
			if ($row) {
				echo "Found record:\n";
				//var_dump($row["apostoli_to"]);exit;
			} else {
				echo "No record found with ID: $id\n";
			}
		}
		if (isset($_GET['dev']) ) //dev
		{
			var_dump($row);exit;
		}
	
		if ($row) {
			//echo "Found record:\n";
			#Στην Geniki to pedio TransID ηταν άδειο
			if (!empty($row["voucher_courier"]) && empty($row["voucher_courier_code"]) &&  empty($row["TransID"]) ) 
			{
				$row["voucher_courier_code"] = '11';
				$row["voucher_courier_name"] = 'Geniki';
			}
			
			if ($row["doccode"]=='ΔΕΣ')
			{
				$row["packlist_of_pl1"] = 0;
			}
			if (isset($_GET['eshop_prepaid']) && !empty($_GET['eshop_prepaid']) && empty($row["extrastring1"]) )
			{
				$row["extrastring1"] = $id;
				$row["branch_id_to"] = $row["extrastring3"];
			}
			$json = array(	'search_id'				=> $id,
							'doctrn_id'				=> ($wms_id > 0 ? $row["doctrn_id"] : $id) ,
							'wms_id'				=> $wms_id,
							'extrastring1'			=> $row["extrastring1"] ,
							'ap_xwros_from'			=> (int)$row["ap_xwros_from"] ,
							'ap_xwros_from_descr'	=> $row["ap_xwros_from_descr"] ,
							'ap_xwros_to'			=> (int)$row["ap_xwros_to"] ,
							'ap_xwros_to_descr'		=> $row["ap_xwros_to_descr"] ,
							'branch_id_from'		=> (int)$row["branch_id_from"] ,
							'branch_id_from_descr'	=> $row["branch_id_from_descr"] ,
							'branch_id_to'			=> (int)$row["branch_id_to"] ,
							'branch_id_to_descr'	=> $row["branch_id_to_descr"] ,
							'voucher_courier'		=> $row["voucher_courier"] ,
							'voucher_courier_code'	=> $row["voucher_courier_code"] ,
							'voucher_courier_name'	=> $row["voucher_courier_name"] ,
							'doccode'				=> $row["doccode"] ,
							'doccode_status'		=> $row["doccode_status"] ,
							'doccode_number'		=> $row["doccode_number"] ,
							'packlist_of_pl1'		=> $row["packlist_of_pl1"] ,
							
							'message'				=> 'Record Found' ,
					);
			/* output in necessary format */
			http_response_code(200);
			header('Content-type: application/json');
			echo json_encode($json,JSON_UNESCAPED_UNICODE );
		} else {
			http_response_code(404);
			//echo "No record found with ID: $id\n";
			$json = array(	'search_id'				=> $id,
							'doctrn_id'				=> 0 ,
							'wms_id'				=> $wms_id,
							'extrastring1'			=> null,
							'ap_xwros_from'			=> 0 ,
							'ap_xwros_from_descr'	=> null ,
							'ap_xwros_to'			=> 0 ,
							'ap_xwros_to_descr'		=> null ,
							'branch_id_from'		=> 0 ,
							'branch_id_from_descr'	=> null,
							'branch_id_to'			=> 0 ,
							'branch_id_to_descr'	=> null ,
							'voucher_courier'		=> null ,
							'voucher_courier_code'	=> null ,
							'voucher_courier_name'	=> null ,
							'doccode'				=> null ,
							'doccode_status'		=> 0 ,
							'doccode_number'		=> 0 ,
							'packlist_of_pl1'		=> 0,
							'message'				=> 'Record Not Found with ID:'. $id ,
				);
			echo json_encode($json,JSON_UNESCAPED_UNICODE );
		}
		
		// Free statement and close connection
		sqlsrv_free_stmt($stmt);
		sqlsrv_close($conn);

	}else{
		
		$json=array();
		header('Content-type: application/json');
		echo json_encode($json);
	}

	
	
	function like_match($pattern, $subject)
	{
		$pattern = str_replace('%', '.*', preg_quote($pattern, '/'));
		return (bool) preg_match("/^{$pattern}$/i", $subject);
	}
	function getNumberFilter($str) {
		$number = filter_var($str, FILTER_SANITIZE_NUMBER_INT);
		return !empty($number) ? (int)$number : null;
	}
	
?>  

