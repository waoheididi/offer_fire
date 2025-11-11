<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $order_id=$POST_['order_id'];
 $container=$POST_['container'];
 if($order_id=""){
	$query= mysqli_query($conn,"select *, count(distinct order_id) from place WHERE order_id='$order_id' group BY order_id");
 } if($container=""){
	$query= mysqli_query($conn,"select *, count(distinct order_id) from place WHERE container='$container' group BY order_id");
 }else{
	$query= mysqli_query($conn,"select *, count(distinct order_id) from place group BY order_id");
 }

 if(!$query){
	exit('find error');
 }
 
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$order_id1=$row['order_id'];
	$measurement1=0;
	$weight1=0;
	$query1=mysqli_query($conn,"select * from place WHERE order_id='$order_id1'");
	if(!$query1){
	}
	while ($row1=mysqli_fetch_assoc($query1)){
		$measurement1=$measurement1+$row1['measurement'];
		$weight1=$weight1+$row1['weight'];
	}
	array_push($arr, array('id' => $row['id'],'container' => $row['container'],'order_id' => $row['order_id'],'placeqty' => $row['placeqty'],'measurement' => $measurement1,'weight' => $weight1,'time' => $row['time']));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>