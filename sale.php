<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {

	$username=$_SESSION['username'];
	$time=$POST_['time'];
	$name=$POST_['name'];
	$avatar=$POST_['avatar'];
	$position=$POST_['position'];
	$companyemail=$POST_['companyemail'];
	$companyphone=$POST_['companyphone'];
	$privatephone=$POST_['privatephone'];
	$privateemail=$POST_['privateemail'];
	$description=$POST_['description'];

	//$sql = "delete from sale where time!='$time' ORDER BY id ASC limit 100"; 
	//mysqli_query($conn, $sql);
	$sql1 = "truncate table sale"; 
	if(mysqli_query($conn, $sql1)){
	} 
	
	$sql = "INSERT INTO sale (username,name,avatar,position,companyemail,companyphone,privatephone,privateemail,description,time)
	VALUES ('$username','$name','$avatar','$position','$companyemail','$companyphone','$privatephone','$privateemail','$description','$time')";
	mysqli_query($conn, $sql);

	$arr = array ();
	array_push($arr, array('code' => 'sale Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>