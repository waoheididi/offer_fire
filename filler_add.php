<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];
	
	//containercode	order_id	ps	shangpinbianhao	prod	baozhuang	placeqty

	$sql = "delete from filler"; 
	mysqli_query($conn, $sql);
	
	$containercode = $POST_['containercode'];
	$order_id = $POST_['order_id'];
	$ps = $POST_['ps'];
	$shangpinbianhao = $POST_['shangpinbianhao'];
	$prod = $POST_['prod'];
	$placeqty = $POST_['placeqty'];
	
	
	$order_id_ = explode(',', $order_id);
	$ps_ = explode(',', $ps);
	$shangpinbianhao_ = explode(',', $shangpinbianhao);
	$prod_ = explode(',', $prod);
	$placeqty_ = explode(',', $placeqty);
	$logintime = date("Y-m-d H:i:s", time());
	for ($i = 0; $i < count($order_id_); $i++) {
			$order_id_a = $order_id_[$i];
			$ps_a = $ps_[$i];
			$shangpinbianhao_a = $shangpinbianhao_[$i];
			$prod_a = $prod_[$i];
			$placeqty_a = $placeqty_[$i];
			
			$sql = "INSERT INTO filler (containercode,order_id,ps,shangpinbianhao,prod,placeqty,time)
			VALUES ('$containercode','$order_id_a','$ps_a','$shangpinbianhao_a','$prod_a','$placeqty_a','$logintime')";
			mysqli_query($conn, $sql);
	}
	
	$arr = array();
	array_push($arr, array('code' => 'add Success'));
	$json = json_encode((object) $arr);
	echo $json;
	
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>