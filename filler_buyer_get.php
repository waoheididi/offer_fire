<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];
	$order_id = $POST_['order_id'];
	$productgty = $POST_['productqty'];
	$selectproduct = $POST_['selectproduct'];
	
	//order id:"ALPWF24001'productgty:"100,200"selectproduct:"RA180S60BX3,RA144006'


	$query1= mysqli_query($conn,"select * from filler_buyer_get WHERE order_id='$order_id'");

	while ($row1 = mysqli_fetch_assoc($query1)) {
		$arr = array();
		array_push($arr, array('code' => 'have orderid'));
		$json = json_encode((object) $arr);
		echo $json;
		exit;
	}
	mysqli_free_result($query1);

	
	$logintime = date("Y-m-d H:i:s", time());
	
	$productgty_ = explode(',', $productgty);
	$selectproduct_ = explode(',', $selectproduct);
	
	for ($i = 0; $i < count($productgty_); $i++) {
			$productgty_a = $productgty_[$i];
			$selectproduct_a = $selectproduct_[$i];

			$query2= mysqli_query($conn,"select * from filler_buyer WHERE item='$selectproduct_a'");

			while ($row2 = mysqli_fetch_assoc($query2)) {
				$_id=$row2['id'];
				if($productgty_a>$row2['orderqty']){
					$arr = array();
					array_push($arr, array('code' => 'too much'));
					$json = json_encode((object) $arr);
					echo $json;
					exit;
				}else{
					mysqli_query($conn,"UPDATE filler_buyer SET getqty='$productgty_a' WHERE id='$_id'");
				}
			}
			mysqli_free_result($query2);
			
			$sql = "INSERT INTO filler_buyer_get (username,order_id,productgty,selectproduct,time)
			VALUES ('$user','$order_id','$productgty_a','$selectproduct_a','$logintime')";
			mysqli_query($conn, $sql);
	}
	
	$arr = array();
	array_push($arr, array('code' => 'get Success'));
	$json = json_encode((object) $arr);
	echo $json;
	
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>