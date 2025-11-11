<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	$containercode = $POST_['containercode'];
	$date1 = $POST_['date1'];
	$date2 = $POST_['date2'];
	
	mysqli_query($conn, "UPDATE container_cache SET date1='$date1' WHERE containercode='$containercode'");
	mysqli_query($conn, "UPDATE container_cache SET date2='$date2' WHERE containercode='$containercode'");
  
 
 mysqli_close($conn);

	$arr = array ();
	array_push($arr, array('code' => 'edit succeed'));
	$json = json_encode((object)$arr);
	echo $json;
?>