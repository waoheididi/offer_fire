<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$container = $POST_['container'];
	$arr = array();
	$query1= mysqli_query($conn,"select * from container_file WHERE container='$container'");
	while ($row1=mysqli_fetch_assoc($query1)){
		array_push($arr, array('file' => $row1['file'],'url' => $row1['url']));
	}
	mysqli_free_result($query1);
	$json = json_encode((object) $arr);
	echo $json;
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}

?>