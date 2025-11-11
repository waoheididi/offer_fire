<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	$selectdbnum1 = 0;
	$selectdbnum2 = 0;
	$selectdbnum3 = 0;
	$selectdbnum4 = 0;

	$query1 = mysqli_query($conn, "select * from register WHERE YESNO='0'");
	if (!$query1) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum1 = $selectdbnum1 + 1;
	}
	mysqli_free_result($query1);

	$query1 = mysqli_query($conn, "select * from quota WHERE yesno='0'");
	if (!$query1) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum2 = $selectdbnum2 + 1;
	}
	mysqli_free_result($query1);

	$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price_edit WHERE yesno='0' group BY order_id");
	if (!$query1) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum3 = $selectdbnum3 + 1;
	}
	mysqli_free_result($query1);

	$query1 = mysqli_query($conn, "select * from buyer_edit WHERE yesno='0'");
	if (!$query1) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum4 = $selectdbnum4 + 1;
	}
	mysqli_free_result($query1);

	$arr = array();
	array_push($arr, array('code' => 'ponit','ponit1' => $selectdbnum1,'ponit2' => $selectdbnum2,'ponit3' => $selectdbnum3,'ponit4' => $selectdbnum4));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>