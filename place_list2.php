<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $order_id=$POST_['order_id'];
 $query= mysqli_query($conn,"select * from place WHERE order_id='$order_id'");

 if(!$query){
	exit('find error');
 }
 
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	
	$prodA=$row['prodA'];
	$query2=mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
	if(!$query2){
	}
	while ($row2=mysqli_fetch_assoc($query2)){
		$shangpinbianhao=$row2['shangpinbianhao'];
	}
	$order_id1=$row['order_id'];
	$producenumber=$row['producenumber'];
	$query1=mysqli_query($conn,"select * from rate WHERE order_id='$order_id1'");
	if(!$query1){
	}
	while ($row1=mysqli_fetch_assoc($query1)){
		$type=$row1['type'];
		$date=$row1['date'];
		$measurement=$row1['measurement'];
		$weight=$row1['weight'];
		$status=$row1['status'];
		$rate=$row1['type'];
	}
	array_push($arr, array('id' => $row['id'],'producenumber' => $row['producenumber'],'container' => $row['container'],'shangpinbianhao' => $shangpinbianhao,'order_id' => $row['order_id'],'productname' => $row['productname'],'placeqty' => $row['placeqty'],'measurement' => $row['measurement'],'weight' => $row['weight'],'baozhuang' => $row['baozhuang'],'danweitiji' => $row['danweitiji'],'danweizhongliang' => $row['danweizhongliang'],'time' => $row['time'],'batch' => $row['batch'],'location' => $row['location'],'rate_type' => $type,'rate_date' => $date,'rate_measurement' => $measurement,'rate_weight' => $weight,'rate_status' => $status,'rate_rate' => $rate));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>