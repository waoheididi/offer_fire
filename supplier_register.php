<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$idlock = 0;
	$sessionkey = rand(100000,1000000);

	$username =$POST_['username'];
	$nickname =$POST_['nickname'];
	$password = $POST_['password'];
	$mode = $POST_['mode'];
	$type = $POST_['type'];
	$agreementname1 = $POST_['agreementname1'];
	$agreementname2 = $POST_['agreementname2'];
	$postal = $POST_['postal'];
	$bill = $POST_['bill'];
	$customremarks = $POST_['customremarks'];
	$contentremarks = $POST_['contentremarks'];
	$customemail1 = $POST_['customemail1'];
	$customemail2 = $POST_['customemail2'];
	$customemail3 = $POST_['customemail3'];
	$customphone1 = $POST_['customphone1'];
	$customphone2 = $POST_['customphone2'];
	$customphone3 = $POST_['customphone3'];
	$customFname1 = $POST_['customFname1'];
	$customFname2 = $POST_['customFname2'];
	$customFname3 = $POST_['customFname3'];
	$customLname1 = $POST_['customLname1'];
	$customLname2 = $POST_['customLname2'];
	$customLname3 = $POST_['customLname3'];
	$find = false;

		$query= mysqli_query($conn,"select * from supplier WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have supplier'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$logintime=date("Y-m-d H:i:s");
			$passwordmd5 = MD5($password);
			
			$sql = "INSERT INTO supplier (mode,nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3)
			VALUES ('$mode','$nickname','$username','$passwordmd5','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3')";
				 
			if(mysqli_query($conn, $sql)){
				
				$_level = $_SESSION['level'];
				$_uid=$_SESSION['uid'];
				$_username=$_SESSION['username'];
					
				$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
				VALUES ('$_uid','$_username','$_level','supplier','register','$_username','$logintime')";
				mysqli_query($conn, $sql);

				$arr = array ();
				array_push($arr, array('code' => 'supplier_regisiter success'));
				$json = json_encode((object)$arr);
				echo $json;
			}else{
				$arr = array ();
				array_push($arr, array('code' => 'supplier_regisiter error'));
				$json = json_encode((object)$arr);
				echo $json;
			}
			
			
				
				
		}
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>