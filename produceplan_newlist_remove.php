<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$_id=$POST_['_id'];

 if(isset($_SESSION['username'])){
	 
	$sql = "delete from productionschedule_n where id='$_id'"; 
	if(mysqli_query($conn, $sql)){
		$arr = array ();
		array_push($arr, array('code' => 'productionschedule_n_remove success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'productionschedule_n_remove error'));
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