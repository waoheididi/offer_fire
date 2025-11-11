<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	$containercode = $POST_['containercode'];
	$status = $POST_['status'];
	
	mysqli_query($conn, "UPDATE container_cache SET status='$status' WHERE containercode='$containercode'");
  
 
 mysqli_close($conn);

	$arr = array ();
	array_push($arr, array('code' => 'statusedit succeed'));
	$json = json_encode((object)$arr);
	echo $json;
?>