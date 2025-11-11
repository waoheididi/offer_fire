<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 	if (isset($_SESSION['username'])) {
	
		$order_id = $POST_['order_id'];
		$container = $POST_['container'];
		
		if($order_id!=""){
			$query= mysqli_query($conn,"select * from place WHERE container='$container' and order_id='$order_id'");
		}else{
			$query= mysqli_query($conn,"select * WHERE container='$container'");
		}
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('order_id' => $row['order_id'],'productname' => $row['productname'],'placeqty' => $row['placeqty'],'F' => $row['F'],'V' => $row['V'],'W' => $row['W'],'time' => $row['time']));
		}
		
		$json = json_encode((object)$arr);
		echo $json;
		mysqli_free_result($query);
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'Login error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>
