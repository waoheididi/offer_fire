<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$fid = "";
	
	$query = mysqli_query($conn,"select * from price_save WHERE user='$_SESSION[username]'");	
	if (!$query) {
	}
	$arr = array();

	while ($row = mysqli_fetch_assoc($query)) {
		$fid = $row['id'];
		array_push($arr, array(
			'ok' => $row['ok'],
			'id' => $row['id'],
			'list' => $row['list'],
			'danweizhongliang' => $row['danweizhongliang'],
			'status' => $row['status'],
			'user' => $row['user'],
			'prod' => $row['prod'],
			'prodA' => $row['prodA'],
			'image' => $row['image'],
			'price' => $row['price'],
			'qty' => $row['qty'],
			'time' => $row['time']
			,
			'orderinformation' => $row['orderinformation']
			,
			'contactperson' => $row['contactperson']
			,
			'phone' => $row['phone']
			,
			'email' => $row['email']
			,
			'date1' => $row['date1']
			,
			'date2' => $row['date2']
			,
			'importmode' => $row['importmode']
			,
			'transportaddress' => $row['transportaddress']
			,
			'description' => $row['description']
			,
			'danweitiji' => $row['danweitiji']
			,
			'privateLabel' => $row['privateLabel']
			,
			'privateLabelRemarks' => $row['privateLabelRemarks']
		)
		);
	}
	if ($fid == null) {
		$arr = array();
		array_push($arr, array('code' => 'not order'));
		$json = json_encode((object) $arr);
		echo $json;
	} else {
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