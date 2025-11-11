<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$order_newlist = $POST_['order_newlist'];
	$mode = $POST_['mode'];
	
	$arr_id = explode(',', $order_newlist);
	
	$logintime=date("Y-m-d H:i:s", time());
	//$sql1 = "delete from price_toplist where time!=$logintime ORDER BY id ASC limit 100"; 
	//mysqli_query($conn, $sql1);
	
	if($mode==1){
		$sql1 = "truncate table price_toplist"; 
		if(mysqli_query($conn, $sql1)){
	
		} 
		for ($i = 0; $i < count($arr_id); $i++) {
			$sql = "INSERT INTO price_toplist (list,orderid,time)
			VALUES ('$i','$arr_id[$i]','$logintime')";
			mysqli_query($conn, $sql);
		}
	}else{
		for ($i = 0; $i < count($arr_id); $i++) {
			mysqli_query($conn, "UPDATE price SET list='$i' WHERE order_id='$arr_id[$i]'");
		}
	}


	$arr = array ();
	array_push($arr, array('code' => 'save Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>