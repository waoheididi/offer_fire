

<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$_id =$POST_['id'];
	$kehuming=$POST_['kehuming'];
	$guiliang=$POST_['guiliang'];
	$weixiandengji=$POST_['weixiandengji'];
	$mudigang=$POST_['mudigang'];
	$huozhengqishijian=$POST_['huozhengqishijian'];
	$dingcangbianhao=$POST_['dingcangbianhao'];
	$dachuanming=$POST_['dachuanming'];
	$ligangshijian=$POST_['ligangshijian'];
	$daogangshijian=$POST_['daogangshijian'];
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
	$dianfangriqi=$POST_['dianfangriqi'];
	$haiyunfei=$POST_['haiyunfei'];
	$baoguanjine=$POST_['baoguanjine'];
	$tebieshixiang=$POST_['tebieshixiang'];
	
	$neibuhuoguohao=$POST_['neibuhuoguohao'];
	$mudidi=$POST_['mudidi'];

	$yujidaodashijian=$POST_['yujidaodashijian'];
	$chengyunren=$POST_['chengyunren'];
	$tidanhao_m=$POST_['tidanhao_m'];
	$tidanhao_h=$POST_['tidanhao_h'];

	
	
	$find=0;
	$query1= mysqli_query($conn,"select * from form17_datalist WHERE dingcangbianhao='$dingcangbianhao'");
	if(!$query1){
	}
	while ($row1=mysqli_fetch_assoc($query1)){
		$find=1;
		if($row1['id']==$_id){
			$find=0;
		}
	}
	mysqli_free_result($query1);

	if($find==0){

		mysqli_query($conn, "UPDATE form17_datalist SET kehuming='$kehuming' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET guiliang='$guiliang' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET weixiandengji='$weixiandengji' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET mudigang='$mudigang' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET huozhengqishijian='$huozhengqishijian' WHERE id='$_id'");
	
		// mysqli_query($conn, "UPDATE form17_datalist SET dingcangbianhao='$dingcangbianhao' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET dachuanming='$dachuanming' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET ligangshijian='$ligangshijian' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET daogangshijian='$daogangshijian' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET zuichizhuangguiriqi='$zuichizhuangguiriqi' WHERE id='$_id'");
	
		mysqli_query($conn, "UPDATE form17_datalist SET huayangcaozuoyuan='$huayangcaozuoyuan' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET gongchangzhuangguishijian='$gongchangzhuangguishijian' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET guihao='$guihao' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET fapiaohao='$fapiaohao' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET huayangfanhuishijizhuangxiangshu='$huayangfanhuishijizhuangxiangshu' WHERE id='$_id'");
	
		mysqli_query($conn, "UPDATE form17_datalist SET huoguimaozhong='$huoguimaozhong' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET huoguijingzhong='$huoguijingzhong' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET zhuangguitiji='$zhuangguitiji' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET pinzhongshuliang='$pinzhongshuliang' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET jianzhuangren='$jianzhuangren' WHERE id='$_id'");
	
		mysqli_query($conn, "UPDATE form17_datalist SET dianfangriqi='$dianfangriqi' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET haiyunfei='$haiyunfei' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET baoguanjine='$baoguanjine' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET tebieshixiang='$tebieshixiang' WHERE id='$_id'");
	
		
		mysqli_query($conn, "UPDATE form17_datalist SET neibuhuoguohao='$neibuhuoguohao' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET mudidi='$mudidi' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET yujidaodashijian='$yujidaodashijian' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET chengyunren='$chengyunren' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET tidanhao_m='$tidanhao_m' WHERE id='$_id'");
		mysqli_query($conn, "UPDATE form17_datalist SET tidanhao_h='$tidanhao_h' WHERE id='$_id'");
			
		$arr = array ();
		array_push($arr, array('code' => 'edit success'));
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