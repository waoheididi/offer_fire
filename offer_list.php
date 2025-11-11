<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
	
		$State = $POST_['State'];
		$query= mysqli_query($conn,"select * from user WHERE State='$State'");
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			$un= $row['username'];
			$phone= $row['phone'];
			$email= $row['email'];
			$query1= mysqli_query($conn,"select * from usergruop where username='$un'");
			if(!$query1){
				// exit('find error');
			}
			$mingcheng = "";
			while ($row1=mysqli_fetch_assoc($query1)){
				$mingcheng= $row1['mingcheng'];
			}
			mysqli_free_result($query1);

			array_push($arr, array('id' => $row['id'],'username' => $row['username'],'phone' => $phone,'email' => $email,'nickname' => $row['nickname'],'mingcheng' => $mingcheng,'idlock' => $row['idlock'],'logintime' => $row['logintime']));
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