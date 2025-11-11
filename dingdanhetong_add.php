<?php
 
 date_default_timezone_set('PRC');
 header('Access-Control-Allow-Origin:*');
 header("Access-Control-Allow-Credentials:true");
 header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
 header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
 header("Content-Type: text/html; charset=utf-8");//防止界面乱码

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8mb4');

 if(isset($_SESSION['username'])){
	
	$orderid = mysqli_real_escape_string($conn,$POST_['order_id']);
	$cname1 = mysqli_real_escape_string($conn,$POST_['cname1']);
	$cname2 = mysqli_real_escape_string($conn,$POST_['cname2']);
	$caddess1 = mysqli_real_escape_string($conn,$POST_['caddess1']);
	$caddess2 = mysqli_real_escape_string($conn,$POST_['caddess2']);
	$saveaddess = mysqli_real_escape_string($conn,$POST_['saveaddess']);
	$postaddess = mysqli_real_escape_string($conn,$POST_['postaddess']);
	$amount = mysqli_real_escape_string($conn,$POST_['amount']);
	$deposit = mysqli_real_escape_string($conn,$POST_['deposit']);
	$balance = mysqli_real_escape_string($conn,$POST_['balance']);
	$currency = mysqli_real_escape_string($conn,$POST_['currency']);
	$filename = mysqli_real_escape_string($conn,$POST_['filename']);
	$details = mysqli_real_escape_string($conn,$POST_['details']);
	$selectindex = mysqli_real_escape_string($conn,$POST_['selectindex']);
	$ss = mysqli_real_escape_string($conn,$POST_['ss']);
	$bs = mysqli_real_escape_string($conn,$POST_['bs']);
	$ntofs = mysqli_real_escape_string($conn,$POST_['ntofs']);
	$ntofb = mysqli_real_escape_string($conn,$POST_['ntofb']);
	$date1 = mysqli_real_escape_string($conn,$POST_['date1']);
	$date2 = mysqli_real_escape_string($conn,$POST_['date2']);

	 $sql = "delete from dingdanhetong WHERE orderid='$orderid'"; 
	 mysqli_query($conn, $sql);
	
	
	$sql = "INSERT INTO dingdanhetong (orderid,cname1,cname2,caddess1,caddess2,saveaddess,postaddess,amount,deposit,balance,currency,filename,details,selectindex,ss,bs,ntofs,ntofb,date1,date2)
	VALUES ('$orderid','$cname1','$cname2','$caddess1','$caddess2','$saveaddess','$postaddess','$amount','$deposit','$balance','$currency','$filename','$details','$selectindex','$ss','$bs','$ntofs','$ntofb','$date1','$date2')";
	mysqli_query($conn, $sql);

	$arr = array ();
	array_push($arr, array('code' => 'add success'));
	$json = json_encode((object)$arr);
	echo $json;
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
