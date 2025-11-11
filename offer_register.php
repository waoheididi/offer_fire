<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
	
		$username = htmlspecialchars($POST_['username']);
		$password = htmlspecialchars($POST_['password']);
		$nickname =$POST_['nickname'];
		$phone = $POST_['phone'];
		$email = $POST_['email'];
		$State = $POST_['State'];
		$level = 3;
		$idlock = 0;
		
		$find = false;
		
		$query= mysqli_query($conn,"select * from user WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have user'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$logintime=date("Y-m-d H:i:s");
			$passwordmd5 = MD5($password);
			
			$sql = "INSERT INTO user (nickname,username,password,sessionkey,level,idlock,State,logintime,passtime,phone,email)
			VALUES ('$nickname','$username','$passwordmd5','','$level','$idlock','$State','$logintime','$logintime','$phone','$email')";
			//VALUES ('$username','123456789','123456','$type','$address','$city','$state','$zip','$deliver_time','$confirmation_deadline','$coordinator','$inventory_code','$Pemail','$Ptoken','$link','$shop_setup','$state_tax','$surcharge','$price_markup_factor','$commission_percentage','$commission_retention_amount','$logintime')";
				 
			mysqli_query($conn, $sql);
			
			
			$_level = $_SESSION['level'];
			$_uid=$_SESSION['uid'];
			$_username=$_SESSION['username'];
				
			$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','user','register','$username','$logintime')";
			mysqli_query($conn, $sql);
				
				
			$arr = array ();
			array_push($arr, array('code' => 'user_regisiter success'));
			$json = json_encode((object)$arr);
			echo $json;
		}
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>