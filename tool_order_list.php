<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$un = $POST_['username'];
	$ASCDESCTYPE = "DESC";
	$fid = "";
	
	$query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE  user='$un' group BY order_id $ASCDESCTYPE");
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		$fid = true;
		array_push($arr, array('order_id' => $row['order_id']));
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