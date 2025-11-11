<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {

	$username=$_SESSION['username'];
	$image=$POST_['image'];
	//$username="123";
	//$image=rand(100000,999999);
	$logintime=date("Y-m-d H:i:s", time());

	$sql = "INSERT INTO wheel (username,image,time)
			VALUES ('$username','$image','$logintime')";
			mysqli_query($conn, $sql);

	$sql = "delete from wheel ORDER BY time ASC limit 1"; 
	mysqli_query($conn, $sql);

	$arr = array ();
	array_push($arr, array('code' => 'wheel Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>