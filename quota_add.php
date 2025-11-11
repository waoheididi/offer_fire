<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];
	$uid=$_SESSION['uid'];
	$logintime=date("Y-m-d H:i:s");

	$quota=$POST_['quota'];
	$reasons=$POST_['reasons'];
	$find=false;

		
	$query= mysqli_query($conn,"select * from quota WHERE userid='$uid'");	
	if(!$query){
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
	}
	if($find){
		mysqli_query($conn, "UPDATE quota SET quota='$quota' WHERE uid='$uid'");
		mysqli_query($conn, "UPDATE quota SET reasons='$reasons' WHERE uid='$uid'");
	}else{
		$sql = "INSERT INTO quota (userid,username,quota,reasons,yesno,time)
		VALUES ('$uid','$un','$quota','$reasons','0','$logintime')";
		mysqli_query($conn, $sql);
	}

		
	$arr = array ();
	array_push($arr, array('code' => 'quota Success'));
	$json = json_encode((object)$arr);
	echo $json;

}else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
 }

?>