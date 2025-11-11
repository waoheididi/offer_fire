<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {


	$user = $_SESSION['username'];
	$master = 0;
	$query= mysqli_query($conn,"select * from user WHERE username='$user'");
	if (!$query) {
	}
	while ($row = mysqli_fetch_assoc($query)) {
		if($row['level']==1){
			$master=1;
		}
	}
	mysqli_free_result($query);

	if($master==0){
		$arr = array();
		array_push($arr, array('code' => 'not master'));
		$json = json_encode((object) $arr);
		echo $json;
		exit();
	}

	$buyername = $POST_['buyername'];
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


	$arr_prodA = explode(',', $prodA);
	$arr_qty = explode(',', $qty);
	$arr_price = explode(',', $price);
	$arr_privateLabel = explode(',', $privateLabel);
	$arr_privateLabelRemarks = explode(',', $privateLabelRemarks);

	$logintime = date("Y-m-d H:i:s", time());
	
	$order_id = '';
	$customercode='';
	$query= mysqli_query($conn,"select * from buyer WHERE username='$buyername'");
	if (!$query) {
		$arr = array();
		array_push($arr, array('code' => 'buyer not find'));
		$json = json_encode((object) $arr);
		echo $json;
		exit();
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$customercode=$row['customercode'];
	}
	mysqli_free_result($query);
		
	$order_count=1;
	$query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE user='$buyername' group BY order_id");
	if (!$query) {
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$order_count=$order_count+1;
	}
	mysqli_free_result($query);
		
	if($order_count>=999){
		$arr = array();
		array_push($arr, array('code' => 'buyer order limite 999'));
		$json = json_encode((object) $arr);
		echo $json;
		exit();
	}
	$currentTime = substr(date('y'), -2);
	
	if($order_count>=100){
		$order_id=$customercode.$currentTime.$order_count;
	}else if($order_count>=10){
		$order_id=$customercode.$currentTime.'0'.$order_count;
	}else{
		$order_id=$customercode.$currentTime.'00'.$order_count;
	}
			
			
	for ($i = 0; $i < count($arr_prodA); $i++) {
		$prodA_ = $arr_prodA[$i];
		$qty_ = $arr_qty[$i];
		$price_ = $arr_price[$i];
		$prod = trim($prodA_);
		$prod = strip_tags($prod);
		$prod = htmlspecialchars($prod);
		$prod = addslashes($prod);
		$privateLabel_ = $arr_privateLabel[$i];
		$privateLabelRemarks_ = $arr_privateLabelRemarks[$i];
		

		$query1 = mysqli_query($conn, "select * from basedata WHERE shangpinbianhao='$prodA_'");
		if (!$query1) {
			$arr = array();
			array_push($arr, array('code' => 'prodA not find'));
			$json = json_encode((object) $arr);
			echo $json;
			exit();
		}
		while ($row1 = mysqli_fetch_assoc($query1)) {
			$prodA = trim($row1['shangpinbianhao']);
			$prodA = strip_tags($prodA);
			$prodA = htmlspecialchars($prodA);
			$prodA = addslashes($prodA);
			
			$prodB = trim($row1['shangpinmingcheng']);
			$prodB = strip_tags($prodB);
			$prodB = htmlspecialchars($prodB);
			$prodB = addslashes($prodB);
			
			$sql_ins = "INSERT INTO price (ok,status,order_id,shop,user,prod,prodA,image,price,qty,time,orderinformation,contactperson,phone,email,date1,date2,importmode,transportaddress,description,privateLabel,privateLabelRemarks)
			VALUES ('0','0','$order_id','$shop','$user','$prodB','$prodA','$row1[shangpintupian]','$price_','$qty_','$logintime','$orderinformation','$contactperson','$phone','$email','$date1','$date2','$importmode','$transportaddress','$description','$privateLabel_','$privateLabelRemarks_')";
			if (mysqli_query($conn, $sql_ins)) {
			}
		}
	}

	$sql = "delete from price_save"; 
	mysqli_query($conn, $sql);

	$arr = array();
	array_push($arr, array('code' => 'add order Success', 'order_id' => $order_id));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>