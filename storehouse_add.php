<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$_id =$POST_['id'];
	$target =$POST_['target'];
	$production = 0;
	$pinpai =$POST_['pinpai'];
	$baozhuang =$POST_['baozhuang'];
	$productname = addslashes($POST_['productname']);
	$prodA =$POST_['prodA'];
	$storehousename =$POST_['storehousename'];
	$position =$POST_['position'];
	$quantity = $POST_['quantity'];
	$CartonGrossWeight = $POST_['CartonGrossWeight'];
	$CartonGrossWeightActual = $POST_['CartonGrossWeightActual'];
	$productionFactory = $POST_['productionFactory'];
	$batch = $POST_['batch'];
	//$CIQ = $POST_['CIQ'];
	//target=productionschedule_id
	
	$logintime=date("Y-m-d H:i:s");
	//$passwordmd5 = MD5($password);

	
	// $_id ="";
	// $pinpai ="0";
	// $baozhuang ="0";
	// $target ="0";
	// $production = "0";
	// $productname = "0";
	// $prodA ="0";
	// $storehousename ="0";
	// $position ="0";
	// $quantity = "0";
	// $CartonGrossWeight = "0";
	// $CartonGrossWeightActual = "0";
	// $productionFactory = "0";
	// $batch = "0";

	
	$logintime = date("Y-m-d H:i:s", time());
	if($_id==""){
		if($target==''){
			$check_query = mysqli_query($conn,"SELECT * FROM storehouse WHERE prodA='$prodA' and position='$position' and storehousename='$storehousename' limit 1");
		}else{
			$check_query = mysqli_query($conn,"SELECT * FROM storehouse WHERE target='$target' and prodA='$prodA' and position='$position' and storehousename='$storehousename' limit 1");
		}
		
		if($result = mysqli_fetch_array($check_query)){
			$arr = array ();
			array_push($arr, array('code' => 'add error the storehouse have prodA data'));
			$json = json_encode((object)$arr);
			echo $json;
			exit;
		}
		$sql = "INSERT INTO storehouse (pinpai,baozhuang,target,production,productname,prodA,storehousename,position,quantity,CartonGrossWeight,CartonGrossWeightActual,productionFactory,CIQ,batch,time)
		VALUES ('$pinpai','$baozhuang','$target','$production','$productname','$prodA','$storehousename','$position','$quantity','$CartonGrossWeight','$CartonGrossWeightActual','$productionFactory','','$batch','$logintime')";
			 
		if(mysqli_query($conn, $sql)){
			$arr = array ();
			array_push($arr, array('code' => 'storehouse_add success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			
			$arr = array ();
			array_push($arr, array('code' => 'storehouse_add error'));
			$json = json_encode((object)$arr);
			echo $json;
		}
	}else{
		
		mysqli_query($conn,"UPDATE storehouse SET pinpai='$pinpai' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET baozhuang='$baozhuang' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET target='$target' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET storehousename='$storehousename' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET productname='$productname' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET prodA='$prodA' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET position='$position' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET quantity='$quantity' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET CartonGrossWeight='$CartonGrossWeight' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET CartonGrossWeightActual='$CartonGrossWeightActual' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET productionFactory='$productionFactory' WHERE id='$_id'");
		//mysqli_query($conn,"UPDATE storehouse SET CIQ='$CIQ' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE storehouse SET batch='$batch' WHERE id='$_id'");
		
		$arr = array ();
		array_push($arr, array('code' => 'storehouse_updata success'));
		$json = json_encode((object)$arr);
		echo $json;
	}
	
	$_level = $_SESSION['level'];
	$_uid=$_SESSION['uid'];
	$_username=$_SESSION['username'];
		
	$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
	VALUES ('$_uid','$_username','$_level','supplier','register','$_username','$logintime')";
	mysqli_query($conn, $sql);
	
	exit;
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>