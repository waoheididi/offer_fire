<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];

	$prodA = $POST_['prodA'];
	$qty = $POST_['qty'];
	$shop = $POST_['shop'];
	$price=$POST_['price'];
	$privateLabel=$POST_['privateLabel'];
	$privateLabelRemarks=$POST_['privateLabelRemarks'];
	$orderinformation = $POST_['orderinformation'];
	$contactperson = $POST_['contactperson'];
	$phone = $POST_['phone'];
	$email = $POST_['email'];
	$date1 = $POST_['date1'];
	$date2 = $POST_['date2'];
	$importmode = $POST_['importmode'];
	$transportaddress = $POST_['transportaddress'];
	$description = $POST_['description'];
	$danweizhongliang = $POST_['danweizhongliang'];
	$del = 0;


	$arr_prodA = explode(',', $prodA);
	$arr_qty = explode(',', $qty);
	$arr_price = explode(',', $price);
	$arr_danweizhongliang = explode(',', $danweizhongliang);
	$arr_privateLabel = explode(',', $privateLabel);
	$arr_privateLabelRemarks = explode(',', $privateLabelRemarks);

	$logintime = date("Y-m-d H:i:s", time());
	
	
			$_username = $_SESSION['username'];
			if ($del==0) {
				$del = 1;
				$sql = "delete from price_save WHERE username='$_username'"; 
				mysqli_query($conn, $sql);
			}
	
	for ($i = 0; $i < count($arr_prodA); $i++) {
		$prodA_ = $arr_prodA[$i];
		$qty_ = $arr_qty[$i];
		$price_ = $arr_price[$i];
		$prod = trim($prodA_);
		$prod = strip_tags($prod);
		$prod = htmlspecialchars($prod);
		$prod = addslashes($prod);
		$danweizhongliang_ = $arr_danweizhongliang[$i];
		$privateLabel_ = $arr_privateLabel[$i];
		$privateLabelRemarks_ = $arr_privateLabelRemarks[$i];

		$query1 = mysqli_query($conn, "select * from basedata WHERE shangpinbianhao='$prodA_'");
		if (!$query1) {
		}
		while ($row1 = mysqli_fetch_assoc($query1)) {
			$prodA = trim($row1['shangpinbianhao']);
			$prodA = strip_tags($prodA);
			$prodA = htmlspecialchars($prodA);
			$prodA = addslashes($prodA);
			
			$prodB = trim($row1['danweitiji']);
			$prodB = strip_tags($prodB);
			$prodB = htmlspecialchars($prodB);
			$prodB = addslashes($prodB);
			
			$sql_ins = "INSERT INTO price_save (username,ok,status,order_id,danweizhongliang,shop,user,prod,prodA,image,danweitiji,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks)
			VALUES ('$_username','0','0','0','$danweizhongliang_','$shop','$user','$row1[shangpinmingcheng]','$prodA','$row1[shangpintupian]','$prodB','$price_','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_')";
			if (mysqli_query($conn, $sql_ins)) {
			}
		}
	}

	// $sql = "delete from price_save"; 
	// mysqli_query($conn, $sql);

	$arr = array();
	array_push($arr, array('code' => 'add order Success'));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>