<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$_id =$POST_['id'];
	$data=$POST_['data'];
	
	//xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu	

	mysqli_query($conn, "UPDATE danzheng SET zihuohao='$data[zihuohao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET chanpinjibie='$data[chanpinjibie]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET chanpinguige='$data[chanpinguige]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET baozhuangrongqibiaoshi='$data[baozhuangrongqibiaoshi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET chanpinweixiandengji='$data[chanpinweixiandengji]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET xianggui1='$data[xianggui1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET xianggui2='$data[xianggui2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET xianggui3='$data[xianggui3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET huanzhengweibao='$data[huanzhengweibao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ruigao='$data[ruigao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET weibaozhenghao='$data[weibaozhenghao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET zongxiangshu='$data[zongxiangshu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET huanzhengshengyuxiangshu='$data[huanzhengshengyuxiangshu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET huanzhengyouxiaoqi='$data[huanzhengyouxiaoqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET chukouguojia='$data[chukouguojia]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET shengchandanhao='$data[shengchandanhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET beizhu='$data[beizhu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET youxiaoqi='$data[youxiaoqi]' WHERE id='$_id'");

	
	mysqli_query($conn, "UPDATE danzheng SET CIQ_CERT1='$data[CIQ_CERT1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET CIQ_CERT2='$data[CIQ_CERT2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET CIQ_1='$data[CIQ_1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET CIQ_2='$data[CIQ_2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET CIQ_3='$data[CIQ_3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ZYXQ_1='$data[ZYXQ_1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ZYXQ_2='$data[ZYXQ_2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ZYXQ_3='$data[ZYXQ_3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBZ_1='$data[WBZ_1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBZ_2='$data[WBZ_2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBZ_3='$data[WBZ_3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBZ_4='$data[WBZ_4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBYXQ_1='$data[WBYXQ_1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBYXQ_2='$data[WBYXQ_2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBYXQ_3='$data[WBYXQ_3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET WBYXQ_4='$data[WBYXQ_4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET BJDJ='$data[BJDJ]' WHERE id='$_id'");


			
	$arr = array ();
	array_push($arr, array('code' => 'product_edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>