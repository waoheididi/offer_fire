<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


if($_SESSION['level']==1) {
	if (isset($_SESSION['username'])) {
	
		$user = $_SESSION['username'];
	
		$id_array = $POST_['id_array'];
		$mingcheng = $POST_['mingcheng'];
		
		
		$sql = "delete from zuguanli where mingcheng='$mingcheng'"; 
		mysqli_query($conn, $sql);

		$logintime = date("Y-m-d H:i:s", time());
		
		$_id_array = explode(',', $id_array);
		
		for ($i = 0; $i < count($_id_array); $i++) {
			
				$_id_array_a = $_id_array[$i];
				
				$sql = "INSERT INTO zuguanli (mingcheng,luyou_id,time)
				VALUES ('$mingcheng','$_id_array_a','$logintime')";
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
}else{
	$arr = array ();
	array_push($arr, array('code' => 'userlevel error'));
	$json = json_encode((object)$arr);
	echo $json;
}


?>