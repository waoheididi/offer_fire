<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

$batch=$POST_['batch'];
$location=$POST_['location'];
$_id=$POST_['id'];
$logintime=date("Y-m-d H:i:s", time());
$find=false;

$query= mysqli_query($conn,"select * from place_cache WHERE id='$_id'");

if(!$query){
	exit('find error');
}
while ($row=mysqli_fetch_assoc($query)){
	$find=true;
}
if($find){
	$arr = array ();
	array_push($arr, array('code' => 'edit place Success'));
	$json = json_encode((object)$arr);
	echo $json;
	mysqli_query($conn, "UPDATE place SET batch='$batch' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE place SET location='$location' WHERE id='$_id'");
}else{
	$arr = array ();
	array_push($arr, array('code' => 'id error'));
	$json = json_encode((object)$arr);
	echo $json;
}
 
 mysqli_close($conn);

?>