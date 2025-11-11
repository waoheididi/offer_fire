<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$orderid_ = $POST_['order_id'];
	$prodA_ = $POST_['prodA'];
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];

	$pages = $pages - 1;
	$pages1 = $pages * $pagemax;
	$limit = ' limit ' . $pages1 . ',' . $pagemax;
	$ASCDESCTYPE = "DESC";
	$selectdbnum = 0;
	$fid = "";
	if ($orderid_ == "") {
		if ($prodA_ == "") {
			$query= mysqli_query($conn,"select * from order_edit_list group BY id $ASCDESCTYPE $limit");
			$query1= mysqli_query($conn,"select * from order_edit_list group BY id");
		}else{
			$query= mysqli_query($conn,"select * from order_edit_list WHERE prodA='$prodA_' group BY id $ASCDESCTYPE $limit");
			$query1= mysqli_query($conn,"select * from order_edit_list WHERE prodA='$prodA_'group BY id");
		}
	} else {
		if ($prodA_ == "") {
			$query= mysqli_query($conn,"select * from order_edit_list WHERE orderid='$orderid_' group BY id $ASCDESCTYPE $limit");
			$query1= mysqli_query($conn,"select * from order_edit_list WHERE orderid='$orderid_' group BY id");
		}else{
			$query= mysqli_query($conn,"select * from order_edit_list WHERE orderid='$orderid_' and prodA='$prodA_' group BY id $ASCDESCTYPE $limit");
			$query1= mysqli_query($conn,"select * from order_edit_list WHERE orderid='$orderid_' and prodA='$prodA_'group BY id");
		}

	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum = $selectdbnum + 1;
	}

	$arr = array();
	if (!$query) {
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$fid = $row['id'];
		$orderid=$row['orderid'];
		$un=$row['username'];
		$mode=$row['mode'];
		$prodA=$row['prodA'];
		$qty=$row['qty'];
		$time=$row['time'];
		
		array_push($arr, array(
			'username' => $un,
			'mode' => $mode,
			'order_id' => $orderid,
			'prodA' => $prodA,
			'qty' => $qty,
			'time' => $time,
			'page' => $selectdbnum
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