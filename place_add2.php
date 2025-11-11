<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];

	$qty = $POST_['qty'];
	$order_id = $POST_['order_id'];
	$prod = $POST_['prod'];
	$weight = $POST_['weight'];
	$privateLabel = $POST_['privateLabel'];
	$privateLabelRemarks = $POST_['privateLabelRemarks'];
	$producenumber = $POST_['producenumber'];
	$danweitiji = "";
	$danweizhongliang = "";
	$baozhuang = "";
	$haveplace = false;

	$query = mysqli_query($conn, "select * from place WHERE order_id='$order_id'");
	if (!$query) {
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$container = $row['container'];
		$measurement = $row['measurement'];
		$haveplace = true;
	}
	mysqli_free_result($query);

	if ($haveplace) {

		$query = mysqli_query($conn, "select * from price WHERE order_id='$order_id'");
		if (!$query) {
		}
		while ($row = mysqli_fetch_assoc($query)) {
			$status = $row['status'];
			$shop = $row['shop'];
			$user = $row['user'];

			$pay_id = $row['pay_id'];
			$orderinformation = $row['orderinformation'];
			$contactperson = $row['contactperson'];
			$phone = $row['phone'];
			$email = $row['email'];
			$date1 = $row['date1'];
			$date2 = $row['date2'];
			$importmode = $row['importmode'];
			$transportaddress = $row['transportaddress'];
			$description = $row['description'];
		}
		mysqli_free_result($query);


		$arr_id = explode(',', $prod);
		$arr_qty = explode(',', $qty);
		$arr_weight = explode(',', $weight);
		$arr_privateLabel = explode(',', $privateLabel);
		$arr_privateLabelRemarks = explode(',', $privateLabelRemarks);
		$logintime = date("Y-m-d H:i:s", time());
		for ($i = 0; $i < count($arr_id); $i++) {
			$id_ = $arr_id[$i];
			$qty_ = $arr_qty[$i];
			$weight_ = $arr_weight[$i];
			$privateLabel_ = $arr_privateLabel[$i];
			$privateLabelRemarks_ = $arr_privateLabelRemarks[$i];
			$query = mysqli_query($conn, "select * data WHERE shangpinbianhao='$id_'");
			if (!$query) {
			}
			while ($row = mysqli_fetch_assoc($query)) {
				$baozhuang = $row['baozhuang'];
				$danweitiji = $row['danweitiji'];
				$danweizhongliang = $row['danweizhongliang'];

				$sql = "INSERT INTO price (ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks)
				VALUES ('1','$status','$order_id','$shop','$user','$row[shangpinmingcheng]','$row[shangpinbianhao]','$row[shangpintupian]','$row[lianjiage]','0','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_')";
				//if (mysqli_query($conn, $sql_ins)) {}
				mysqli_query($conn, $sql);

				$sql = "INSERT INTO place (producenumber,container,order_id,productname,prodA,placeqty,measurement,weight,baozhuang,danweitiji,danweizhongliang,time)
				VALUES ('$producenumber','$container','$order_id','$row[shangpinmingcheng]','$row[shangpinbianhao]','$qty_','$measurement','$weight_','$baozhuang','$danweitiji','$danweizhongliang','$logintime')";
				mysqli_query($conn, $sql);
			}
		}

		$arr = array();
		array_push($arr, array('code' => 'add place2 Success', 'order_id' => $order_id));
		$json = json_encode((object) $arr);
		echo $json;

	} else {

		$arr = array();
		array_push($arr, array('code' => 'order not place'));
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