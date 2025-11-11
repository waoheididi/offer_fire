<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$_id =$POST_['id'];
	
	$logintime=date("Y-m-d H:i:s");
	//$passwordmd5 = MD5($password);
	
	$sql = "delete from form17_datalist where id='$_id'"; 
	mysqli_query($conn, $sql);
		
	$arr = array ();
	array_push($arr, array('code' => 'remove success'));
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