<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 	if (isset($_SESSION['username'])) {
		$username=$_SESSION['username'];
		$mode = $POST_['mode'];
		if($mode=="1"){
			$query= mysqli_query($conn,"select * from message WHERE username1='$username'");
		}else{
			$query= mysqli_query($conn,"select * from message WHERE username2='$username'");
		}
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('mode' => $mode,'id' => $row['id'],'username' => $username,'order_id' => $row['order_id'],'username1' => $row['username1'],'username2' => $row['username2'],'time' => $row['time'],'status' => $row['status'],'title' => $row['title']));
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