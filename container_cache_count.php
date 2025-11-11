<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$order_id = $POST_['order_id'];
	$status = $POST_['status'];
	$time = $POST_['time'];

	$ASCDESCTYPE="DESC";
	$quantity = 0;
		
	
	if($status==""){
		$query= mysqli_query($conn,"select * from price WHERE  order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	}else if($status=="23"){
		$query= mysqli_query($conn,"select * from price WHERE (status=2 or status=3) and order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	}else{
		$query= mysqli_query($conn,"select * from price WHERE status='$status' and order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	}
	$arr = array ();
	if($query){
		while ($row=mysqli_fetch_assoc($query)){
			$prodA=$row['prodA'];
			
			$query1= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA'");
			if($query1){
				while ($row1=mysqli_fetch_assoc($query1)){
					$quantity = $quantity + $row1['quantity'];
				}
			}
			mysqli_free_result($query1);
			
			$query1= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$prodA'");
			if($query1){
				while ($row1=mysqli_fetch_assoc($query1)){
					if($time >= strtotime($row1['estimatedtimeofcompletion'])){
						$quantity = $quantity + ($row1['estimatequantity']-$row1['realityquantity']);
					}
				}
			}
			mysqli_free_result($query1);
			
			array_push($arr, array('prodA' => $row['prodA'],'qty' => $quantity));
		}
	}
	mysqli_free_result($query);
	$json = json_encode((object)$arr);
	echo $json;
		
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>