<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	
	$username =$_SESSION['username'];
	$_id =$POST_['id'];
	$goodsnumber =$POST_['goodsnumber'];
	$goodsname =$POST_['goodsname'];
	$productname =$POST_['productname'];
	$lowergoodsnumber =$POST_['lowergoodsnumber'];
	$raccoonnumber = $POST_['raccoonnumber'];
	$producenumber = $POST_['producenumber'];
	$status = $POST_['status'];
	$producefactory = $POST_['producefactory'];
	$packingfactory = $POST_['packingfactory'];
	$estimatequantity = $POST_['estimatequantity'];
	$realityquantity = $POST_['realityquantity'];
	$CIQ = $POST_['CIQ'];
	$estimatedtimeofcompletion = $POST_['estimatedtimeofcompletion'];
	$updatetime = $POST_['updatetime'];
	$storehousename = $POST_['storehousename'];
	$updateremarks = $POST_['updateremarks'];
	$testreporturl = $POST_['testreporturl'];
	$caseid = $POST_['caseid'];
	$idsave = 0;
	

	if($_id==""){
		//添加判断$_id==""时，producenumber是否存在唯一，如果存在则返回报错
		$sql = "INSERT INTO productionschedule (username,goodsname,goodsnumber,productname,lowergoodsnumber,raccoonnumber,producenumber,status,producefactory,packingfactory,estimatequantity,realityquantity,CIQ,estimatedtimeofcompletion,updatetime,storehousename,updateremarks,testreporturl,caseid)
		VALUES ('$username','$goodsname','$goodsnumber','$productname','$lowergoodsnumber','$raccoonnumber','$producenumber','$status','$producefactory','$packingfactory','$estimatequantity','$realityquantity','$CIQ','$estimatedtimeofcompletion','$updatetime','$storehousename','$updateremarks','$testreporturl','$caseid')";
		mysqli_query($conn, $sql);
		$idsave = mysqli_insert_id($conn);
	}else{
		$idsave = $_id;
		mysqli_query($conn,"UPDATE productionschedule SET raccoonnumber='$raccoonnumber' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET producenumber='$producenumber' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET status='$status' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET producefactory='$producefactory' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET packingfactory='$packingfactory' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET estimatequantity='$estimatequantity' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET realityquantity='$realityquantity' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET CIQ='$CIQ' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET estimatedtimeofcompletion='$estimatedtimeofcompletion' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET updatetime='$updatetime' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET storehousename='$storehousename' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET updateremarks='$updateremarks' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET testreporturl='$testreporturl' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE productionschedule SET caseid='$caseid' WHERE id='$_id'");
	}
/*
	
	$find = false;
	$query= mysqli_query($conn,"select * from storehouse WHERE productname='$productname'");
	if(!$query){
	}
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
	}
	if($find==false){
		$sql = "INSERT INTO storehouse (target,production,productname,storehousename,position,quantity,testedby,detectiontime)
		VALUES ('$target','$estimatequantity','$productname','$storehousename','0','0','$testedby','$detectiontime')";
			 
		mysqli_query($conn, $sql);
	}else{
		
		mysqli_query($conn,"UPDATE storehouse SET storehousename='$storehousename' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET productname='$productname' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET position='$position' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET quantity='$quantity' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET testedby='$testedby' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET detectiontime='$detectiontime' WHERE id='$_id'");
	}
		
		
		
	$arr = array ();
	array_push($arr, array('code' => 'success','idsave' => $idsave));	
	$json = json_encode((object)$arr);
	echo $json;*/
	
	$query= mysqli_query($conn,"select * from productionschedule WHERE id='$idsave'");
	if(!$query){
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		array_push($arr, array('code' => 'success','id' => $row['id'],'username' => $row['username'],'goodsname' => $row['goodsname'],'goodsnumber' => $row['goodsnumber'],'productname' => $row['productname'],'lowergoodsnumber' => $row['lowergoodsnumber'],'raccoonnumber' => $row['raccoonnumber'],'producenumber' => $row['producenumber'],'status' => $row['status'],'producefactory' => $row['producefactory'],'packingfactory' => $row['packingfactory'],'estimatequantity' => $row['estimatequantity'],'realityquantity' => $row['realityquantity'],'CIQ' => $row['CIQ'],'estimatedtimeofcompletion' => $row['estimatedtimeofcompletion'],'updatetime' => $row['updatetime'],'storehousename' => $row['storehousename'],'updateremarks' => $row['updateremarks'],'testreporturl' => $row['testreporturl'],'caseid' => $row['caseid']));
	}
	mysqli_free_result($query);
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