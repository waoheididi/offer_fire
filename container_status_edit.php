<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$containercode=$POST_['containercode'];
	$status=$POST_['status'];
	mysqli_query($conn, "UPDATE container SET status='$status' WHERE containercode='$containercode'");
			
	$arr = array ();
	array_push($arr, array('code' => 'add container_status_edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>