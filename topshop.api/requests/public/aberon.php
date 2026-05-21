<?php
#http://localhost/topshop.api/requests/public/aberon.php?id=1142656
require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

	$configs = require __DIR__ . '/../config/database.php';
	$dbType = $_GET['db'] ?? 'oracle';
	$id = (isset($_GET['id']) ? $_GET['id'] : 0);



	if ($dbType === 'oracle' && isset($cfg['tns'])) {
		$cfg['host'] = null;
		$cfg['database'] = $cfg['tns'];
	}


	$cfg = $configs[$dbType];
	$oracle = new PDO("oci:dbname={$cfg['tns']};charset=AL32UTF8", $cfg['username'], $cfg['password'], [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
	]);
	
	if ($oracle === false) {
		//eskase to sql
		//die(print_r(sqlsrv_errors(), true));
		http_response_code(400);
		exit;
	}
	$json=array();
	if ($id)
	{
		$sql = "SELECT 
			Inb1.DocumentNo,
			Ibd.InbDetId,
			Ibd.ItemId,
			Itm1.ItemCode,
			Itm1.Descr1 AS Item_Descr1,
			Itm1_Var1.VariationCode,
			Itm1_Var1.Descr1 AS Var_Descr1,
			Sst1.StockStatusCode,
			Sst1.Descr1 AS Stock_Descr1,
			Ibd.TotalQty,
			Ibd.AnalQty,
			Ibd.Undef4,
			Itm1.Lu1Barcode
		FROM 
			ABERONWMS.InbDets Ibd
			LEFT JOIN ABERONWMS.Inbounds Inb1 ON Ibd.OwnerId = Inb1.OwnerId AND Ibd.InboundId = Inb1.InboundId
			LEFT JOIN ABERONWMS.Items Itm1 ON Ibd.OwnerId = Itm1.OwnerId AND Ibd.ItemId = Itm1.ItemId
			LEFT JOIN ABERONWMS.StockStatus Sst1 ON Ibd.StockStatusId = Sst1.StockStatusId
			LEFT JOIN ABERONWMS.Variations Itm1_Var1 ON Itm1.OwnerId = Itm1_Var1.OwnerId AND Itm1.VariationId = Itm1_Var1.VariationId
		WHERE TRIM(Inb1.DocumentNo) = :DocumentNo ";
		$params[':DocumentNo'] = '1142656';
		$stmt = $oracle->prepare($sql);
		$stmt->execute($params);

		
		
		if ($stmt === false) {
			//eskase to sql
			//die(print_r(sqlsrv_errors(), true));
			http_response_code(400);
			exit;
		}

		// Fetch the row
		$row = $stmt->fetchAll(PDO::FETCH_ASSOC);
		var_dump($row);exit;
		if ($row) {
			//echo "Found record:\n";
			$json = array(	'id'				=> $id ,
							'apostoli_to'		=> $row["whlocation"] ,
							'topshop_store_id'	=> getNumberFilter($row["apostoli_to"]),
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
      
       
}
?>
