<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];
	

	$containercode = $POST_['containercode'];
	$fahuoren=$POST_['fahuoren'];
	$kehumingcheng=$POST_['kehumingcheng'];
	$dingdanhao=$POST_['dingdanhao'];
	$zhuanghuoriqi=$POST_['zhuanghuoriqi'];
	$pinzhongzongshu=$POST_['pinzhongzongshu'];
	$zongxiangshu=$POST_['zongxiangshu'];
	$zongzhongliang=$POST_['zongzhongliang'];
	$zonglifangshu=$POST_['zonglifangshu'];
	$chepaihaoma=$POST_['chepaihaoma'];
	$shijidianhua=$POST_['shijidianhua'];
	$shifoupingui=$POST_['shifoupingui'];
	$cangguanqianming=$POST_['cangguanqianming'];
	$heshuipin=$POST_['heshuipin'];
	
	$sql = "delete from form13 WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	
	$sql = "INSERT INTO form13 (fahuoren,kehumingcheng,dingdanhao,zhuanghuoriqi,pinzhongzongshu,zongxiangshu,zongzhongliang,zonglifangshu,chepaihaoma,shijidianhua,shifoupingui,cangguanqianming,heshuipin,containercode)
	VALUES ('$fahuoren','$kehumingcheng','$dingdanhao','$zhuanghuoriqi','$pinzhongzongshu','$zongxiangshu','$zongzhongliang','$zonglifangshu','$chepaihaoma','$shijidianhua','$shifoupingui','$cangguanqianming','$heshuipin','$containercode')";
	mysqli_query($conn, $sql);
	
	$order_id = $POST_['order_id'];
	$kehuhuohao=$POST_['kehuhuohao'];
	$pinming=$POST_['pinming'];
	$jihuafahuoxiangshu=$POST_['jihuafahuoxiangshu'];
	$shijifahuoxiangshu=$POST_['shijifahuoxiangshu'];
	$cbm=$POST_['cbm'];
	$zongcbm=$POST_['zongcbm'];
	$zhixiangmaozhong=$POST_['zhixiangmaozhong'];
	$zongzhongliang=$POST_['zongzhongliang'];
	$zhixiangpici=$POST_['zhixiangpici'];
	$cangku=$POST_['cangku'];
	$paiwei=$POST_['paiwei'];
	$shitihuoshu=$POST_['shitihuoshu'];
	$yingtihuoshu=$POST_['yingtihuoshu'];
	
	$order_id_ = explode(',', $order_id);
	$kehuhuohao_ = explode(',', $kehuhuohao);
	$pinming_ = explode(',', $pinming);
	$jihuafahuoxiangshu_ = explode(',', $jihuafahuoxiangshu);
	$shijifahuoxiangshu_ = explode(',', $shijifahuoxiangshu);
	$cbm_ = explode(',', $cbm);
	$zongcbm_ = explode(',', $zongcbm);
	$zhixiangmaozhong_ = explode(',', $zhixiangmaozhong);
	$zongzhongliang_ = explode(',', $zongzhongliang);
	$zhixiangpici_ = explode(',', $zhixiangpici);
	$cangku_ = explode(',', $cangku);
	$paiwei_ = explode(',', $paiwei);
	$shitihuoshu_ = explode(',', $shitihuoshu);
	$yingtihuoshu_ = explode(',', $yingtihuoshu);
	
	$sql = "delete from form13_datalist WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	for ($i = 0; $i < count($kehuhuohao_); $i++) {
		
		$order_id_a = $order_id_[$i];
		$kehuhuohao_a = $kehuhuohao_[$i];
		$pinming_a = $pinming_[$i];
		$jihuafahuoxiangshu_a = $jihuafahuoxiangshu_[$i];
		$shijifahuoxiangshu_a = $shijifahuoxiangshu_[$i];
		$cbm_a = $cbm_[$i];
		$zongcbm_a = $zongcbm_[$i];
		$zhixiangmaozhong_a = $zhixiangmaozhong_[$i];
		$zongzhongliang_a = $zongzhongliang_[$i];
		$zhixiangpici_a = $zhixiangpici_[$i];
		$cangku_a = $cangku_[$i];
		$paiwei_a = $paiwei_[$i];
		$shitihuoshu_a = $shitihuoshu_[$i];
		$yingtihuoshu_a = $yingtihuoshu_[$i];
	
		$sql = "INSERT INTO form13_datalist (kehuhuohao,pinming,jihuafahuoxiangshu,shijifahuoxiangshu,cbm,zongcbm,zhixiangmaozhong,zongzhongliang,zhixiangpici,cangku,paiwei,shitihuoshu,yingtihuoshu,containercode,order_id)
		VALUES ('$kehuhuohao_a','$pinming_a','$jihuafahuoxiangshu_a','$shijifahuoxiangshu_a','$cbm_a','$zongcbm_a','$zhixiangmaozhong_a','$zongzhongliang_a','$zhixiangpici_a','$cangku_a','$paiwei_a','$shitihuoshu_a','$yingtihuoshu_a','$containercode','$order_id_a')";
		mysqli_query($conn, $sql);
	}
		
	$arr = array ();
	array_push($arr, array('code' => 'add Success'));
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