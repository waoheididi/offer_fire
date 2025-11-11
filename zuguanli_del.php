<?php
require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');


if($_SESSION['level']==1) {
	$mingcheng = $POST_['mingcheng'];
	$sql = "delete from zuguanli WHERE mingcheng='$mingcheng'";
	mysqli_query($conn, $sql);
	$arr = array ();
	array_push($arr, array('code' => 'del Success'));
	$json = json_encode((object)$arr);
	echo $json;
	
}else{
	$arr = array ();
	array_push($arr, array('code' => 'userlevel error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>