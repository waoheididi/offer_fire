<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$container = $POST_['container'];
	$file = $POST_['file'];
	$url = $POST_['url'];

	$sql = "delete from container_file where container='$container'"; 
	mysqli_query($conn, $sql);
	
	$arr_file = explode(',', $file);
	$arr_url = explode(',', $url);

	for ($i = 0; $i < count($arr_file); $i++) {
		$sql = "INSERT INTO container_file (container,file,url)
		VALUES ('$container','$arr_file[$i]','$arr_url[$i]')";
		mysqli_query($conn, $sql);
	}

	
	$arr = array();
	array_push($arr, array('code' => 'save url'));
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>