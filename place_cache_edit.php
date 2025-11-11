<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');


$order_id = $POST_['order_id'];
$container = $POST_['container'];
$prodA = $POST_['prodA'];
$placeqty = $POST_['placeqty'];
$logintime=date("Y-m-d H:i:s", time());
$find=false;

$query= mysqli_query($conn,"select * from place_cache WHERE  prodA='$prodA' and container='$container' and order_id='$order_id'");

if(!$query){
	exit('find error');
}
while ($row=mysqli_fetch_assoc($query)){
	$find=true;
}
if($find){
	$arr = array ();
	array_push($arr, array('code' => 'edit place_cache Success'));
	$json = json_encode((object)$arr);
	echo $json;
	mysqli_query($conn, "UPDATE place_cache SET placeqty='$placeqty' WHERE prodA='$prodA' and container='$container' and order_id='$order_id'");
}else{
	$arr = array ();
	array_push($arr, array('code' => 'no data'));
	$json = json_encode((object)$arr);
	echo $json;
}
 
 mysqli_close($conn);

?>