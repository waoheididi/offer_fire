<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 	if (isset($_SESSION['username'])) {
	
		$_id = $POST_['id'];
		$username=$_SESSION['username'];
		$mode = 1;
		$query= mysqli_query($conn,"select * from message WHERE id='$_id'");
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			if($username==$row['username2']){
				mysqli_query($conn,"UPDATE message SET status='1' WHERE id='$_id'");
				$mode = 2;
			}
			array_push($arr, array('mode' => $mode,'id' => $row['id'],'username' => $username,'username1' => $row['username1'],'username2' => $row['username2'],'time' => $row['time'],'status' => $row['status']
			,'title' => $row['title'],'note' => $row['note'],'ps' => $row['ps'],'selectproduct' => $row['selectproduct'],'productqty' => $row['productqty']));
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