<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	
 	if(isset($_SESSION['username'])){
		$un = $POST_['username'];
		$order_id = $POST_['order_id'];
		$productname = $POST_['productname'];
		
		// $query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE  group BY order_id $ASCDESCTYPE $limit");
		if($productname!="" and $order_id!=""){
			$query= mysqli_query($conn,"select * from price WHERE user='$un' and order_id='$order_id' and prodA='$productname'");
			//echo 1;
		}else if($order_id!=""){
			$query= mysqli_query($conn,"select * from price WHERE user='$un' and order_id='$order_id'");
			//echo 2;
		}else{
			$query= mysqli_query($conn,"select * from price WHERE user='$un'");
			//echo 3;
		}
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'order_id' => $row['order_id'],'status' => $row['status'],
			'user' => $row['user'],'prod' => $row['prod'],'image' => $row['image'],'price' => $row['price'],
			'qty' => $row['qty'],'qtym' => $row['qtym'],'time' => $row['time']
			,'orderinformation' => $row['orderinformation']
			,'contactperson' => $row['contactperson']
			,'phone' => $row['phone']
			,'email' => $row['email']
			,'date1' => $row['date1']
			,'date2' => $row['date2']
			,'importmode' => $row['importmode']
			,'transportaddress' => $row['transportaddress']
			,'description' => $row['description']));
		}
		$json = json_encode((object)$arr);
		echo $json;
		mysqli_free_result($query);
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>