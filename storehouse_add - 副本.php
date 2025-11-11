<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$_id =$POST_['id'];
	//target=productionschedule_id
	$target =$POST_['target'];
	$production = 0;
	$productname =$POST_['productname'];
	$prodA =$POST_['prodA'];
	$storehousename =$POST_['storehousename'];
	$position =$POST_['position'];
	$quantity = $POST_['quantity'];
	$testedby = $POST_['testedby'];
	$detectiontime = $POST_['detectiontime'];
	$warehousingtime = $POST_['warehousingtime'];
	//$CIQ = $POST_['CIQ'];
	$batch = $POST_['batch'];
	
	$logintime=date("Y-m-d H:i:s");
	//$passwordmd5 = MD5($password);
	
	
	
	
	$query= mysqli_query($conn,"select * from productionschedule WHERE producenumber='$target'");
	if($query){
		while ($row=mysqli_fetch_assoc($query)){
			$CIQ = $row['estimatequantity']-$quantity;
		}
	}
	mysqli_free_result($query);
	mysqli_query($conn,"UPDATE productionschedule SET realityquantity='$quantity' WHERE producenumber='$target'");
	mysqli_query($conn,"UPDATE productionschedule SET CIQ='$CIQ' WHERE producenumber='$target'");
		
	if($_id==""){
		$sql = "INSERT INTO storehouse (target,production,productname,prodA,storehousename,position,quantity,testedby,detectiontime,warehousingtime,CIQ,batch)
		VALUES ('$target','$production','$productname','$prodA','$storehousename','$position','$quantity','$testedby','$detectiontime','$warehousingtime','$CIQ','$batch')";
			 
		mysqli_query($conn, $sql);
	}else{
		
		mysqli_query($conn,"UPDATE storehouse SET storehousename='$storehousename' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET productname='$productname' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET prodA='$prodA' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET position='$position' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET quantity='$quantity' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET testedby='$testedby' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET detectiontime='$detectiontime' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET warehousingtime='$warehousingtime' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET CIQ='$CIQ' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET batch='$batch' WHERE id='$_id'");
	}
	
	
	
	$_level = $_SESSION['level'];
	$_uid=$_SESSION['uid'];
	$_username=$_SESSION['username'];
		
	$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
	VALUES ('$_uid','$_username','$_level','supplier','register','$_username','$logintime')";
	mysqli_query($conn, $sql);
		
		
	$arr = array ();
	array_push($arr, array('code' => 'storehouse_add success'));
	$json = json_encode((object)$arr);
	echo $json;
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>