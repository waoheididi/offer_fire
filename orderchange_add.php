<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];

	//$id=$POST_['id'];

	$prodA = $POST_['prodA'];
	$qty = $POST_['qty'];
	$price = $POST_['price'];
	$shop = $POST_['shop'];
	$orderinformation = $POST_['orderinformation'];
	$contactperson = $POST_['contactperson'];
	$phone = $POST_['phone'];
	$email = $POST_['email'];
	$date1 = $POST_['date1'];
	$date2 = $POST_['date2'];
	$importmode = $POST_['importmode'];
	$transportaddress = $POST_['transportaddress'];
	$description = $POST_['description'];
	$user = $POST_['user'];
	$shop = $POST_['shop'];
	$order_id = $POST_['order_id'];
	$privateLabel=$POST_['privateLabel'];
	$privateLabelRemarks=$POST_['privateLabelRemarks'];


	$arr_id = explode(',', $prodA);
	$arr_qty = explode(',', $qty);
	$arr_price = explode(',', $price);
	$arr_privateLabel = explode(',', $privateLabel);
	$arr_privateLabelRemarks = explode(',', $privateLabelRemarks);


	$change = 0;

	$logintime = date("Y-m-d H:i:s", time());


	$query = mysqli_query($conn, "select * from price WHERE user='$user' and order_id='$order_id'");
	while ($row = mysqli_fetch_assoc($query)) {
		$change = $row['status'];
	}
	mysqli_free_result($query);

	if ($change != 0) {
		$sql1 = "delete from price_edit where user='$user' and order_id='$order_id'";
		mysqli_query($conn, $sql1);
		for ($i = 0; $i < count($arr_id); $i++) {
			$id_ = $arr_id[$i];
			$qty_ = $arr_qty[$i];
			$price_ = $arr_price[$i];
			$privateLabel_ = $arr_privateLabel[$i];
			$privateLabelRemarks_ = $arr_privateLabelRemarks[$i];
			$query = mysqli_query($conn, "select * from basedata where shangpinbianhao='$id_'");
			if (!$query) {
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$sql_ins = "INSERT INTO price_edit (order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks,yesno)
				VALUES ('$order_id','$shop','$user','$row[shangpinmingcheng]','$row[shangpinbianhao]','$row[shangpintupian]','$price_','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_','0')";
				if (mysqli_query($conn, $sql_ins)) {
				}
			}
			mysqli_free_result($query);
		}
	} else {
		$sql1 = "delete from price where user='$user' and order_id='$order_id'";
		mysqli_query($conn, $sql1);
		for ($i = 0; $i < count($arr_id); $i++) {
			$id_ = $arr_id[$i];
			$qty_ = $arr_qty[$i];
			$price_ = $arr_price[$i];
			$privateLabel_ = $arr_privateLabel[$i];
			$privateLabelRemarks_ = $arr_privateLabelRemarks[$i];
			$query = mysqli_query($conn, "select * from basedata where shangpinbianhao='$id_'");
			if (!$query) {
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$sql_ins = "INSERT INTO price (ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks)
				VALUES ('0','0','$order_id','$shop','$user','$row[shangpinmingcheng]','$row[shangpinbianhao]','$row[shangpintupian]','$price_','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_')";
				if (mysqli_query($conn, $sql_ins)) {
				}
			}
			mysqli_free_result($query);
		}
	}

	$arr = array();
	array_push($arr, array('code' => 'add change order Success'));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>