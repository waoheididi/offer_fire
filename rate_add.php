<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	
	$username =$_SESSION['username'];
	$_id =$POST_['id'];
	$order_id =$POST_['order_id'];
	$type =$POST_['type'];
	$date =$POST_['date'];
	$measurement =$POST_['measurement'];
	$weight = $POST_['weight'];
	$status = $POST_['status'];
	$rate = $POST_['rate'];
	$money = $POST_['money'];
	

	if($_id==""){
		$sql = "INSERT INTO rate (order_id,type,date,measurement,weight,status,rate,money)
		VALUES ('$order_id','$type','$date','$measurement','$weight','$status','$rate','$money')";
		mysqli_query($conn, $sql);
		mysqli_query($conn,"UPDATE price SET status='$rate' WHERE order_id='$order_id'");
	}else{
		mysqli_query($conn,"UPDATE rate SET order_id='$order_id' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET type='$type' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET date='$date' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET measurement='$measurement' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET weight='$weight' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET status='$status' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET rate='$rate' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE rate SET money='$money' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE price SET status='$rate' WHERE order_id='$order_id'");
	}
		
		
	$arr = array ();
	array_push($arr, array('code' => 'rate success'));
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