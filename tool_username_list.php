<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$un = $_SESSION['username'];
	$ASCDESCTYPE = "DESC";
	$fid = "";
	if ($un == "super") {
		$query = mysqli_query($conn, "select * from buyer");
	} else {

		$query = mysqli_query($conn, "select * from buyer WHERE username='$un'");
	}
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		$fid = true;
		array_push($arr, array('username' => $row['username']));
	}
	if ($fid) {
		$json = json_encode((object) $arr);
		echo $json;
	} else {
		$arr = array();
		array_push($arr, array('code' => 'not order'));
		$json = json_encode((object) $arr);
		echo $json;
	}

} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}
?>