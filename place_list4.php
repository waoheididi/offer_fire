<?php

require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$container = $POST_['container'];
	$query1 = mysqli_query($conn, "select * from place WHERE container='$container'");
	if (!$query1) {
		exit('find error');
	}
	$arr = array();
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$order_id = $row1['order_id'];
		$placeqty = $row1['placeqty'];
		$prodA = $row1['prodA'];
		
		$meixiangshangpinrongliang="0";
		$query2= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
		if(!$query2){
		}
		while ($row2=mysqli_fetch_assoc($query2)){
				$meixiangshangpinrongliang=$row2['meixiangshangpinrongliang'];
		}
		mysqli_free_result($query2);
		$query = mysqli_query($conn, "select * from price WHERE order_id='$order_id' and prodA='$prodA'");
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
					'meixiangshangpinrongliang' => $meixiangshangpinrongliang,
					'qty' => $row['qty'],
					'qtym' => $row['qtym'],
					'producenumber' => $row1['producenumber'],
					'placeqty' => $row1['placeqty'],
					'baozhuang' => $row1['baozhuang'],
					'EXhaoma' => $row1['EXhaoma'],
					'danweitiji' => $row1['danweitiji'],
					'danweizhongliang' => $row1['danweizhongliang'],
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
		mysqli_free_result($query);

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