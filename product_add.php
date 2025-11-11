<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');



 if(isset($_SESSION['username'])){
	$logintime=date("Y-m-d H:i:s");
	//$passwordmd5 = MD5($password);
	
	
	$data = $POST_['data'];
			
	$sql = "INSERT INTO basedata (zhuanzhao,pinpai,shangpinbianhao,shangpinmingcheng,baozhuang,danweitiji,danweizhongliang,danweichicun,lianjiage,yibanleibie,chixushijian,shangpinmiaoshu,shangpintupian,shangpinshipin,ceshibaogao,wuliaoUPCdaima,zhixiangUPCdaima,meixiangshangpinrongliang,chanpinliebie1,chanpinliebie2,chanpinliebie3,chanpinliebie4,chanpinliebie5,chanpinliebie6,chanpinliebie7,EXhaoma,UNhaoma,chanpinliebieCFRhaoma,yuliutiaomu1,yuliutiaomu2,yuliutiaomu3,yuliutiaomu4,yuliutiaomu5,yuliutiaomu6,yuliutiaomu7,yuliutiaomu8,yuliutiaomu9,yuliutiaomu10,yuliutiaomu11,yuliutiaomu12,yuliutiaomu13,yuliutiaomu14,yuliutiaomu15)
	VALUES ('$data[zhuanzhao]','$data[pinpai]','$data[shangpinbianhao]','$data[shangpinmingcheng]','$data[baozhuang]','$data[danweitiji]','$data[danweizhongliang]','$data[danweichicun]','$data[lianjiage]','$data[yibanleibie]','$data[chixushijian]','$data[shangpinmiaoshu]','$data[shangpintupian]','$data[shangpinshipin]','$data[ceshibaogao]','$data[wuliaoUPCdaima]','$data[zhixiangUPCdaima]','$data[meixiangshangpinrongliang]','$data[chanpinliebie1]','$data[chanpinliebie2]','$data[chanpinliebie3]','$data[chanpinliebie4]','$data[chanpinliebie5]','$data[chanpinliebie6]','$$data[chanpinliebie7]','$data[EXhaoma]','$data[UNhaoma]','$data[chanpinliebieCFRhaoma]','$data[yuliutiaomu1],'$data[yuliutiaomu2],'$data[yuliutiaomu3],'$data[yuliutiaomu4],'$data[yuliutiaomu5],'$data[yuliutiaomu6],'$data[yuliutiaomu7],'$data[yuliutiaomu8],'$data[yuliutiaomu9],'$data[yuliutiaomu10],'$data[yuliutiaomu11],'$data[yuliutiaomu12],'$data[yuliutiaomu13],'$data[yuliutiaomu14],'$data[yuliutiaomu15]')";
	//mysqli_query($conn, $sql);
	if(mysqli_query($conn, $sql)){
		
		$id=mysqli_insert_id($conn);
		
		$arr = array ();
		array_push($arr, array('code' => 'product_add success','id' => $id));
		$json = json_encode((object)$arr);
		echo $json;
		
	
		$_level = $_SESSION['level'];
		$_uid=$_SESSION['uid'];
		$_username=$_SESSION['username'];
			
		$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
		VALUES ('$_uid','$_username','$_level','product','remove','$_username','$logintime')";
		mysqli_query($conn, $sql);
	
	}else{
		
		$arr = array ();
		array_push($arr, array('code' => 'product_add error'));
		$json = json_encode((object)$arr);
		echo $json;
		
	}

	mysqli_close($conn);
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }

?>