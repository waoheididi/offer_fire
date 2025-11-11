<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
	
		$username = $POST_['username'];
		$_id =$POST_['id'];
		$password = $POST_['password'];
		$nickname =$POST_['nickname'];
		//$State = $POST_['State'];
		//$level = $POST_['level'];
		$idlock = $POST_['idlock'];
		$mingcheng = $POST_['mingcheng'];
		$phone = $POST_['phone'];
		$email = $POST_['email'];
		
		$find = false;
		
		/*$query= mysqli_query($conn,"select * from user WHERE id='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);*/
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have user'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			
			$logintime=date("Y-m-d H:i:s");
			$passwordmd5 = MD5($password);

			$sql = "delete from usergruop where username='$username'"; 
			mysqli_query($conn, $sql);
			if($mingcheng!=""){
				$sql = "INSERT INTO usergruop (mingcheng,username,time)
				VALUES ('$mingcheng','$username','$logintime')";
				mysqli_query($conn, $sql);
			}


			
			mysqli_query($conn,"UPDATE user SET nickname='$nickname' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE user SET password='$passwordmd5' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE user SET idlock='$idlock' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE user SET phone='$phone' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE user SET email='$email' WHERE id='$_id'");
			//($conn,"UPDATE user SET level='$level' WHERE id='$_id'");
			//mysqli_query($conn,"UPDATE user SET State='$State' WHERE id='$_id'");
			
			
			$_level = $_SESSION['level'];
			$_uid=$_SESSION['uid'];
			$_username=$_SESSION['username'];
				
			$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','user','edit','$username','$logintime')";
			mysqli_query($conn, $sql);
				
				
			$arr = array ();
			array_push($arr, array('code' => 'offer_edit success'));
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