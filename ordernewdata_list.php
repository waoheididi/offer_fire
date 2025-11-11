<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 if (isset($_SESSION['username'])) {
	
		$order_id=$POST_['order_id'];
		
		$query= mysqli_query($conn,"select * from neworderdata WHERE order_id='$order_id'");
		
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'order_id' => $row['order_id'],'time' => $row['time'],'selectproduct' => $row['selectproduct'],'productqty' => $row['productqty']));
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