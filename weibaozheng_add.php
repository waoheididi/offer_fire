<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	$data = $POST_['data'];
		
			
	$sql = "INSERT INTO weibaozheng (xiaoshouji,bianhao,weibaozhenghao,weibao_g,zongxiangshu,shengyuxiangshu,A,B,C,D,E,F,G,H,youxiaoqi)
	VALUES ('$data[xiaoshouji]','$data[bianhao]','$data[weibaozhenghao]','$data[weibao_g]','$data[zongxiangshu]','$data[shengyuxiangshu]','$data[1]','$data[2]','$data[3]','$data[4]','$data[5]','$data[6]','$data[7]','$data[8]','$data[youxiaoqi]')";
	
	if(mysqli_query($conn, $sql)){
		$id=mysqli_insert_id($conn);
		$arr = array ();
		array_push($arr, array('code' => 'weibao_add success','id' => $id));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'weibao_add error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
