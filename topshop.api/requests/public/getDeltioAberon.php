<?php
#http://localhost/topshop.api/requests/public/getDeltioAberon.php?id=1142656
#http://localhost/topshop.api/requests/public/getDeltioAberon.php?id=210357
require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

	$configs = require __DIR__ . '/../config/database.php';
	$dbType = 'sqlserver_openquery';

	$capsule = new Capsule;
	$capsule->addConnection($configs[$dbType], $dbType);
	$capsule->setAsGlobal();
	$capsule->bootEloquent();
	
	$id = (isset($_GET['id']) ? $_GET['id'] : 0);



	
	
	$json=array();
	if ($id)
	{	
		/*$sql = <<<SQL
					SELECT
						  *,(select BranchID from WHLOCATION WHERE CodeID=SUBSTRING(wms.aberon_whlocation_to, 2, LEN(wms.aberon_whlocation_to))) as apostoli_to
						FROM
						  [PIKSERV2].[ts_zakcret_ae].[dbo].doctrn dtr
						  
						  INNER JOIN (SELECT * FROM OPENQUERY (WMS, 'SELECT DocumentNo,Inb1.Undef1 as aberon_whlocation_from ,  Inb1.Undef3 as aberon_whlocation_to FROM Inbounds Inb1 
						  
						   WHERE 1=1 AND Inb1.DocumentNo = ''$id'' ') ) AS wms ON wms.DocumentNo COLLATE Greek_CI_AS = CAST (dtr.id AS NVARCHAR) COLLATE Greek_CI_AS
						 

						WHERE
						 dtr.ID = $id
					  
					SQL;*/
					
		$sql = <<<SQL
				SELECT wms.*,(SELECT BranchID from WHLOCATION WHERE CodeID=wms.ABERON_WHLOCATION_TO) as apostoli_to 
							FROM OPENQUERY (WMS, 'SELECT DocumentNo,Inb1.Undef1 as aberon_whlocation_from ,  Inb1.Undef3 as aberon_whlocation_to FROM Inbounds Inb1 
						   WHERE 1=1 AND Inb1.INBOUNDID = $id  ') wms
						INNER JOIN  [PIKSERV2].[ts_zakcret_ae].[dbo].doctrn dtr ON dtr.ID=wms.DocumentNo
							
				SQL;
		try {
			$row = $capsule->connection($dbType)->select($sql);
		} catch (Exception $e) {
			echo '<pre style=\"color:red\">SQL Error: ' . $e->getMessage() . '</pre>';
			//http_response_code(500);
			exit;
		}

		
		//var_dump($row);exit;
	/*array(1) {
	  [0]=>
	  object(stdClass)#13 (4) {
		["DOCUMENTNO"]=>
		string(15) "1142656        "
		["ABERON_WHLOCATION_FROM"]=>
		string(4) "Σ78"
		["ABERON_WHLOCATION_TO"]=>
		string(1) "8"
		["apostoli_to"]=>
		string(1) "6"
	  }
	}*/
		if ($row[0]) {
			//echo "Found record:\n";
			$json = array(	'id'				=> $id ,
							'doctrnid'			=> trim($row[0]->DOCUMENTNO) ,
							'apostoli_from'		=> $row[0]->ABERON_WHLOCATION_FROM ,
							'apostoli_to'		=> $row[0]->ABERON_WHLOCATION_TO ,
							'topshop_store_id'	=> $row[0]->apostoli_to,
							'message'			=> 'Found record' ,
					);
			/* output in necessary format */
			http_response_code(200);
			header('Content-type: application/json');
			echo json_encode($json,JSON_UNESCAPED_UNICODE );
		} else {
			http_response_code(404);
			
			//echo "No record found with ID: $id\n";
			$json = array(	'id'				=> $id ,
							'apostoli_to'		=> null ,
							'topshop_store_id'	=> null,
							'message'			=> 'No record found with ID:'. $id ,
					);
			echo json_encode($json,JSON_UNESCAPED_UNICODE );
		}
	}else{
		
		header('Content-type: application/json');
		echo json_encode($json);	
	}
       /* $data = $oraData;
      
        echo "<h2>$dbType: InbDets</h2>";
        echo "<table id='tbl' class='display'><thead><tr>";
        if (count($data)) foreach ($data[0] as $k => $v) echo "<th>$k</th>";
        echo "</tr></thead><tbody>";
        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $v) echo "<td>" . htmlspecialchars($v) . "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";*/
      
       

?>
