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
	
	mysqli_query($conn, "UPDATE basedata SET zhuanzhao='$data[zhuanzhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET pinpai='$data[pinpai]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET shangpinbianhao='$data[shangpinbianhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET shangpinmingcheng='$data[shangpinmingcheng]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET baozhuang='$data[baozhuang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET danweitiji='$data[danweitiji]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET danweizhongliang='$data[danweizhongliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET danweichicun='$data[danweichicun]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET lianjiage='$data[lianjiage]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yibanleibie='$data[yibanleibie]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chixushijian='$data[chixushijian]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET shangpinmiaoshu='$data[shangpinmiaoshu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET shangpintupian='$data[shangpintupian]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET shangpinshipin='$data[shangpinshipin]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET ceshibaogao='$data[ceshibaogao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET wuliaoUPCdaima='$data[wuliaoUPCdaima]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET zhixiangUPCdaima='$data[zhixiangUPCdaima]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET meixiangshangpinrongliang='$data[meixiangshangpinrongliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie1='$data[chanpinliebie1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie2='$data[chanpinliebie2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie3='$data[chanpinliebie3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie4='$data[chanpinliebie4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie5='$data[chanpinliebie5]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie6='$data[chanpinliebie6]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebie7='$data[chanpinliebie7]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET EXhaoma='$data[EXhaoma]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET UNhaoma='$data[UNhaoma]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET chanpinliebieCFRhaoma='$data[chanpinliebieCFRhaoma]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu1='$data[yuliutiaomu1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu2='$data[yuliutiaomu2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu3='$data[yuliutiaomu3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu4='$data[yuliutiaomu4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu5='$data[yuliutiaomu5]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu6='$data[yuliutiaomu6]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu7='$data[yuliutiaomu7]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu8='$data[yuliutiaomu8]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu9='$data[yuliutiaomu9]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu10='$data[yuliutiaomu10]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu11='$data[yuliutiaomu11]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu12='$data[yuliutiaomu12]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu13='$data[yuliutiaomu13]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu14='$data[yuliutiaomu14]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE basedata SET yuliutiaomu15='$data[yuliutiaomu15]' WHERE id='$_id'");
			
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