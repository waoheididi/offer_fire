<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$status = $POST_['status'];
	$orderid = $POST_['orderid'];
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];

	$pages = $pages - 1;
	$pages1 = $pages * $pagemax;
	$limit = ' limit ' . $pages1 . ',' . $pagemax;
	$ASCDESCTYPE = "DESC";
	$selectdbnum = 0;
	$fid = "";
	if ($orderid == "") {

		if ($status == "") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price group BY order_id");

		} else if ($status == "23") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE (status=2 or status=3) group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE (status=2 or status=3) group BY order_id");

		} else if ($status == "1000") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price group BY order_id");
		} else {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE status='$status' group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE status='$status' group BY order_id");

		}
	} else {

		if ($status == "") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' group BY order_id");

		} else if ($status == "23") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' and (status=2 or status=3) group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' and (status=2 or status=3) group BY order_id");

		} else if ($status == "1000") {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' group BY order_id");
		} else {
			$query = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' and status='$status' group BY order_id $ASCDESCTYPE $limit");
			$query1 = mysqli_query($conn, "select * ,count(distinct order_id) from price WHERE order_id like '%$orderid%' and status='$status' group BY order_id");

		}
	}
	if (!$query) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum = $selectdbnum + 1;
	}
	$arr = array();

	while ($row = mysqli_fetch_assoc($query)) {
		$fid = $row['id'];
		$user = $row['user'];
		$nickname = '';
		$query2= mysqli_query($conn,"select * from buyer WHERE username='$user'");
		if(!$query2){
			//exit('find error');
		}
		while ($row2=mysqli_fetch_assoc($query2)){
			$nickname = $row2['nickname'];
		}
		array_push($arr, array(
	
			'page' => $selectdbnum,
			'nickname' => $nickname,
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
		)
		);
	}
	if ($fid == "") {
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