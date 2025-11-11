<?php
require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

$container=$POST_['container'];
$sql = "delete from container_cache WHERE containercode='$container'";
mysqli_query($conn, $sql);


	$arr = array ();
	array_push($arr, array('code' => 'del Success'));
	$json = json_encode((object)$arr);
	echo $json;
	
?>