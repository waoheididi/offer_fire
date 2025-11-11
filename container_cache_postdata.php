<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
		$fid = "";
		$arraydata = $POST_['arraydata'];
		//echo $arraydata[0]['order_id'];
			
		$arr = array ();
		for ($i = 0; $i < count($arraydata); $i++) {
			$fid = $arraydata[$i]['order_id'];
			$containercode = $arraydata[$i]['containercode'];
			$query= mysqli_query($conn,"select * from container_cache WHERE containercode='$containercode' and orderID='$fid'");
			if(!$query){
			}
			while ($row=mysqli_fetch_assoc($query)){
				$query1 = mysqli_query($conn, "select * from price WHERE order_id='$fid' and (status=1 or status=2 or status=3 or status=4)");
				if(!$query1){
				}
				$arr2 = array ();
				while ($row1=mysqli_fetch_assoc($query1)){
					$storehouse_count=0;
					$productionschedule_count=0;
					$yujiwanchengshijian=0;
					$placeqty=0;
					$shangjianpihao='';
					$needqty=$row1['qty'];
					$fid = $row1['order_id'];
					$prodA = $row1['prodA'];
					
					$query2= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA'");
					if($query2){
						while ($row2=mysqli_fetch_assoc($query2)){
							$storehouse_count=$storehouse_count+1;
						}
					}
					mysqli_free_result($query2);
					
					$query2= mysqli_query($conn,"select * from place_cache WHERE container='$containercode' and prodA='$prodA'");
					if($query2){
						while ($row2=mysqli_fetch_assoc($query2)){
							$placeqtyrow=$row2['placeqty'];
							$placeqty=$placeqty+$placeqtyrow;
						}
					}
					mysqli_free_result($query2);
					
					$query2= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA'");
					if($query2){
						while ($row2=mysqli_fetch_assoc($query2)){
							$shangjianpihao=$row2['shangjianpihao'];
							$yujiwanchengshijianrow=$row2['yujiwanchengshijian'];
							$yujiwanchengshijian=strtotime($yujiwanchengshijianrow);
							if($yujiwanchengshijian<=$arraydata[$i]['posttime']){
								$productionschedule_count=$productionschedule_count+1;
							}
						}
					}
					mysqli_free_result($query2);
					
					//if(){
						array_push($arr2, array(
							'prodA' => $prodA,
							'storehouse_count' => $storehouse_count,
							'productionschedule_count' => $productionschedule_count,
							'needqty' => $needqty,
							'placeqty' => $placeqty,
							'shangjianpihao' => $shangjianpihao
						));
					//}
				}
				mysqli_free_result($query1);
				
				array_push($arr, array(
							'containercode' => $containercode,
							'posttime' => $arraydata[$i]['posttime'],
							'data' => $arr2
				));
			}
			mysqli_free_result($query);
			
		}
			/*
			$fid = "";
			$nickname = '';
			$container_count=0;
			
			$danweitiji=0;
			$danweizhongliang=0;
			$qty=0;
			
			$arr = array();
			$query = mysqli_query($conn, "select * from price WHERE order_id='$orderid' and (status=1 or status=2 or status=3 or status=4)");
			
			if(!$query){
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$fid = $row['order_id'];
				$prodA = $row['prodA'];
				
				
				$query1= mysqli_query($conn,"select * from container_cache WHERE orderID='$fid'");
				if($query1){
					while ($row1=mysqli_fetch_assoc($query1)){
						$container_count=$container_count+1;
						$containercode = $row1['containercode'];
					}
				}
				mysqli_free_result($query1);
				
				
				$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
				while ($row1=mysqli_fetch_assoc($query1)){
					$qty=$qty+1;
					$danweitiji=$danweitiji+$row1['danweitiji'];
					$danweizhongliang=$danweizhongliang+$row1['danweizhongliang'];
				}
				mysqli_free_result($query1);
				
			}
			mysqli_free_result($query);
		
			if($fid!=''){
				
				array_push($arr, array(
					'order_id' => $fid,
					'containercode' => $containercode,
					'danweitiji' => $danweitiji,
					'danweizhongliang' => $danweizhongliang,
					'qty' => $qty
				)
				);
				
			}*/
			
		
		if ($fid == "") {
			$arr = array();
			array_push($arr, array('code' => 'not order'));
			$json = json_encode((object) $arr);
			echo $json;
		} else {
			$json = json_encode((object) $arr);
			echo $json;
		}

} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}
?>