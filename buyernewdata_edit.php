<?php

require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	$_id = $POST_['id'];
	$status = $POST_['status'];
	$logintime=date("Y-m-d H:i:s");
	mysqli_query($conn, "UPDATE buyer_edit SET yesno='$status' WHERE id='$_id'");

	$_level = $_SESSION['level'];
	$_uid = $_SESSION['uid'];
	$_username = $_SESSION['username'];

	$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','buyer_edit','register','$_username','$logintime')";
	mysqli_query($conn, $sql);


	$arr = array();
	array_push($arr, array('code' => 'buyernewdata_edit success'));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object) $arr);
	echo $json;
	exit;
}
?>