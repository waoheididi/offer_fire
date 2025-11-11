<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$batch=$POST_['batch'];
$ASCDESCTYPE = "DESC";

 if(isset($_SESSION['username'])){
	 
	$sql = "delete from danzheng where xiaoshouji='$xiaoshouji' and dapicihao='$batch'"; 
	mysqli_query($conn, $sql);
	$sql = "delete from productionschedule_n where xiaoshouji='$xiaoshouji' and dapicihao='$batch'"; 
	if(mysqli_query($conn, $sql)){
		$arr = array ();
		array_push($arr, array('code' => 'dapicihao_remove success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'dapicihao_remove error'));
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