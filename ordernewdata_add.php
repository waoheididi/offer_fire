<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	
	$order_id=$POST_['order_id'];
	$selectproduct=$POST_['selectproduct'];
	$productqty=$POST_['productqty'];

	$logintime=date("Y-m-d H:i:s", time());
		
	$sql = "INSERT INTO neworderdata (order_id,time,selectproduct,productqty)
	VALUES ('$order_id','$logintime','$selectproduct','$productqty')";
	mysqli_query($conn, $sql);

	
	$arr = array ();
	array_push($arr, array('code' => 'new order Success','order_id' => $order_id));
	$json = json_encode((object)$arr);
	echo $json;
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>