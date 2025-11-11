<?php

require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	$idlock = 0;
	$sessionkey = rand(100000, 1000000);

	//$username =$POST_['username'];
	$_id = $POST_['id'];
	$password = $POST_['password'];

	$logintime = date("Y-m-d H:i:s");
	$passwordmd5 = MD5($password);

	mysqli_query($conn, "UPDATE buyer SET idlock='$idlock' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE buyer SET password='$passwordmd5' WHERE id='$_id'");

	$_level = $_SESSION['level'];
	$_uid = $_SESSION['uid'];
	$_username = $_SESSION['username'];

	$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
	VALUES ('$_uid','$_username','$_level','buyer','passwordchange','$_username','$logintime')";
	mysqli_query($conn, $sql);


	$arr = array();
	array_push($arr, array('code' => 'passwordchange_edit success'));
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