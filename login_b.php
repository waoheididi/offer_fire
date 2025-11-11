<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($POST_['username']) and isset($POST_['password'])){
	$username = htmlspecialchars($POST_['username']);
	$password = htmlspecialchars($POST_['password']);
	$passwordmd5 = MD5($password);

	$check_query = mysqli_query($conn,"SELECT * FROM buyer WHERE username='$username' and password='$passwordmd5' limit 1");
	 if($result = mysqli_fetch_array($check_query)){
		$logintime=date("Y-m-d H:i:s");
		$sessionkey = rand(100000,1000000);
		 //************添加内容***************
		 //将登陆用户的用户名及数据库id存在session中
		$_SESSION['username'] = $result['username'];
		$_SESSION['nickname'] = $result['nickname'];
		$_SESSION['uid'] = $result['id'];
		$_SESSION['level'] = 6;
		 //************添加内容***************
		mysqli_query($conn,"UPDATE buyer SET logintime='$logintime' WHERE username='$username'");
		mysqli_query($conn,"UPDATE buyer SET passtime='$logintime' WHERE username='$username'");
		mysqli_query($conn,"UPDATE buyer SET sessionkey='$sessionkey' WHERE username='$username'");
		
		$_uid=$result['id'];
		$_username=$result['username'];
		$_nickname = $result['nickname'];
		$_level = 6;
					
		$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
		VALUES ('$_uid','$_username','$_level','buyer','login','$_nickname','$logintime')";
		mysqli_query($conn, $sql);
				
		mysqli_close($conn);
		
		if($result['idlock']==1){
			$arr = array ();
			array_push($arr, array('code' => 'idlock'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'login success','username' => $username,'sessionkey' => $sessionkey,'level' => $_level,'uid' => $_uid));
			$json = json_encode((object)$arr);
			echo $json;
		}
		exit;
	 } else {
		$arr = array ();
		//array_push($arr, array('code' => '失败'));
		array_push($arr, array('code' => '登录失败','u' => $username,'p' => $password,'m' => $passwordmd5));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
	 }
	 
 /*}else if(isset($POST_['username']) and isset($POST_['sessionkey'])){
	$username = htmlspecialchars($POST_['username']);
	$sessionkey = htmlspecialchars($POST_['sessionkey']);
	
	$check_query = mysqli_query($conn,"SELECT * FROM buyer WHERE username='$username' and sessionkey='$sessionkey' limit 1");
	 if($result = mysqli_fetch_array($check_query)){
		$logintime=date("Y-m-d H:i:s");
		 //************添加内容***************
		 //将登陆用户的用户名及数据库id存在session中
		$_SESSION['username'] = $result['username'];
		$_SESSION['nickname'] = $nickname;
		$_SESSION['uid'] = $result['id'];
		$_SESSION['level'] = 6;
		 //************添加内容***************
		mysqli_query($conn,"UPDATE buyer SET logintime='$logintime' WHERE username='$username'");
		
		$_uid=$result['id'];
		$_username=$result['username'];
		$_nickname = $result['nickname'];
		$_level = 6;
					
		$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
		VALUES ('$_uid','$_username','$_level','buyer','login','$_nickname','$logintime')";
		mysqli_query($conn, $sql);
				
		mysqli_close($conn);
		
		if($result['idlock']==1){
			$arr = array ();
			array_push($arr, array('code' => 'idlock'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'login success','level' => $_level,'uid' => $_uid));
			$json = json_encode((object)$arr);
			echo $json;
		}
		exit;
	 } else {
		$arr = array ();
		//array_push($arr, array('code' => '失败'));
		array_push($arr, array('code' => '登录失败'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
	 }*/
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'input null'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>