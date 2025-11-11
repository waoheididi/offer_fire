<?php

require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$containercode = $POST_['containercode'];
	$query1 = mysqli_query($conn, "select * from container WHERE containercode='$containercode'");
	if (!$query1) {
		exit('find error');
	}
	$arr = array();
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$orderID = $row1['orderID'];
		$query = mysqli_query($conn, "select * from price WHERE order_id='$orderID'");
		if (!$query) {
			//exit('find error');
		}
		while ($row = mysqli_fetch_assoc($query)) {
			array_push(
				$arr,
				array(
					'ok' => $row['ok'],
					'id' => $row['id'],
					'list' => $row['list'],
					'order_id' => $row['order_id'],
					'status' => $row['status'],
					'user' => $row['user'],
					'prod' => $row['prod'],
					'prodA' => $row['prodA'],
					'image' => $row['image'],
					'price' => $row['price'],
					'qty' => $row['qty'],
					'qtym' => $row['qtym'],
					'time' => $row['time'],
					'orderinformation' => $row['orderinformation'],
					'contactperson' => $row['contactperson'],
					'phone' => $row['phone'],
					'email' => $row['email'],
					'date1' => $row['date1'],
					'date2' => $row['date2'],
					'importmode' => $row['importmode'],
					'transportaddress' => $row['transportaddress'],
					'description' => $row['description']
				)
			);
		}
		//mysqli_free_result($query);

	}
	mysqli_free_result($query1);


	$json = json_encode((object) $arr);
	echo $json;
	mysqli_close($conn);
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}
?>