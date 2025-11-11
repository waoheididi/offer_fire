<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');



 if(isset($_SESSION['username'])){
	$_id=$POST_['_id'];
	$var3=$POST_['var'];
	if($_id!=""){
		$sql = "delete from newbasedata where id='$_id'"; 
	}
	$sql = "delete from newbasedata where var3='$var3'"; 
	if(mysqli_query($conn, $sql)){
		$arr = array ();
		array_push($arr, array('code' => 'newbasedata_remove success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'newbasedata_remove error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
	mysqli_close($conn);
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	mysqli_close($conn);
	exit;
 }


?>