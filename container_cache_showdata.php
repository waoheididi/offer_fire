<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
			$orderid = $POST_['order_id'];
			$fid = "";
			$nickname = '';
			$container_count=0;
			
			$danweitiji=0;
			$danweizhongliang=0;
			$qty=0;
			
			$arr = array();
			$query = mysqli_query($conn,"select * from container_cache WHERE orderID='$orderid'");
			
			if(!$query){
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$fid = $row['orderID'];
				
				$container_count=$container_count+1;
				$containercode = $row['containercode'];
				
				$query1= mysqli_query($conn, "select * from price WHERE order_id='$fid' and (status=1 or status=2 or status=3 or status=4)");
				if($query1){
				}
				while ($row1=mysqli_fetch_assoc($query1)){
					$prodA = $row1['prodA'];
					$query2= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
					while ($row2=mysqli_fetch_assoc($query2)){
						$qty=$qty+1;
						$danweitiji=$danweitiji+$row2['danweitiji'];
						$danweizhongliang=$danweizhongliang+$row2['danweizhongliang'];
					}
					mysqli_free_result($query2);
				}
				mysqli_free_result($query1);
				
				
				
				array_push($arr, array(
					'order_id' => $fid,
					'containercode' => $containercode,
					'danweitiji' => $danweitiji,
					'danweizhongliang' => $danweizhongliang,
					'qty' => $qty
				)
				);
			}
			mysqli_free_result($query);
		
			
	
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