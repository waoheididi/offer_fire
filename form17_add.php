<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];
	
	
	$neibuhuoguohao=$POST_['neibuhuoguohao'];

	$kehuming=$POST_['kehuming'];
	$guiliang=$POST_['guiliang'];
	$weixiandengji=$POST_['weixiandengji'];
	$mudigang=$POST_['mudigang'];

	$mudidi=$POST_['mudidi'];

	$huozhengqishijian=$POST_['huozhengqishijian'];
	$dingcangbianhao=$POST_['dingcangbianhao'];
	$dachuanming=$POST_['dachuanming'];
	$ligangshijian=$POST_['ligangshijian'];
	$daogangshijian=$POST_['daogangshijian'];

	$yujidaodashijian=$POST_['yujidaodashijian'];

	$zuichizhuangguiriqi=$POST_['zuichizhuangguiriqi'];
	$huayangcaozuoyuan=$POST_['huayangcaozuoyuan'];
	$gongchangzhuangguishijian=$POST_['gongchangzhuangguishijian'];
	$guihao=$POST_['guihao'];
	$fapiaohao=$POST_['fapiaohao'];
	$huayangfanhuishijizhuangxiangshu=$POST_['huayangfanhuishijizhuangxiangshu'];
	$huoguimaozhong=$POST_['huoguimaozhong'];
	$huoguijingzhong=$POST_['huoguijingzhong'];
	$zhuangguitiji=$POST_['zhuangguitiji'];
	$pinzhongshuliang=$POST_['pinzhongshuliang'];
	$jianzhuangren=$POST_['jianzhuangren'];

	$chengyunren=$POST_['chengyunren'];
	$tidanhao_m=$POST_['tidanhao_m'];
	$tidanhao_h=$POST_['tidanhao_h'];

	$dianfangriqi=$POST_['dianfangriqi'];
	$haiyunfei=$POST_['haiyunfei'];
	$baoguanjine=$POST_['baoguanjine'];
	$tebieshixiang=$POST_['tebieshixiang'];

	
	$find=0;
	$query1= mysqli_query($conn,"select * from form17_datalist WHERE dingcangbianhao='$dingcangbianhao'");
	if(!$query1){
	}
	while ($row1=mysqli_fetch_assoc($query1)){
		$find=1;
	}
	mysqli_free_result($query1);
	
	
	if($find==0){
		$sql = "INSERT INTO form17_datalist (neibuhuoguohao,kehuming,guiliang,weixiandengji,mudigang,mudidi,huozhengqishijian,dingcangbianhao,dachuanming,ligangshijian,daogangshijian,yujidaodashijian,zuichizhuangguiriqi,huayangcaozuoyuan,gongchangzhuangguishijian,guihao,fapiaohao,huayangfanhuishijizhuangxiangshu,huoguimaozhong,huoguijingzhong,zhuangguitiji,pinzhongshuliang,jianzhuangren,chengyunren,tidanhao_m,tidanhao_h,dianfangriqi,haiyunfei,baoguanjine,tebieshixiang)
		VALUES ('$neibuhuoguohao','$kehuming','$guiliang','$weixiandengji','$mudigang','$mudidi','$huozhengqishijian','$dingcangbianhao','$dachuanming','$ligangshijian','$daogangshijian','$yujidaodashijian','$zuichizhuangguiriqi','$huayangcaozuoyuan','$gongchangzhuangguishijian','$guihao','$fapiaohao','$huayangfanhuishijizhuangxiangshu','$huoguimaozhong','$huoguijingzhong','$zhuangguitiji','$pinzhongshuliang','$jianzhuangren','$chengyunren','$tidanhao_m','$tidanhao_h','$dianfangriqi','$haiyunfei','$baoguanjine','$tebieshixiang')";
		mysqli_query($conn, $sql);
		
		$arr = array ();
		array_push($arr, array('code' => 'add Success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'have dingcangbianhao'));
		$json = json_encode((object)$arr);
		echo $json;
	}

}else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
 }

?>