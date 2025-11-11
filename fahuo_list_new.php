<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 	$orderID=$POST_['orderid'];
 	if (isset($_SESSION['username'])) {
		$query= mysqli_query($conn,"select * from container WHERE orderID='$orderID' and containerstatus='delivered'");

		if(!$query){
			exit('find error');
		}
		$buyer="";
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			$containercode=$row['containercode'];
			$query1= mysqli_query($conn,"select * from form17_datalist WHERE neibuhuoguohao='$containercode'");
			//$arr1 = array ();
			while ($row=mysqli_fetch_assoc($query1)){
				array_push($arr, array('id' => $row['id'],'neibuhuoguohao' => $row['neibuhuoguohao'],'kehuming' => $row['kehuming'],'guiliang' => $row['guiliang'],'weixiandengji' => $row['weixiandengji']
				,'mudigang' => $row['mudigang'],'mudidi' => $row['mudidi'],'huozhengqishijian' => $row['huozhengqishijian'],'dingcangbianhao' => $row['dingcangbianhao'],'dachuanming' => $row['dachuanming']
				,'ligangshijian' => $row['ligangshijian'],'daogangshijian' => $row['daogangshijian'],'yujidaodashijian' => $row['yujidaodashijian'],'zuichizhuangguiriqi' => $row['zuichizhuangguiriqi'],'huayangcaozuoyuan' => $row['huayangcaozuoyuan']
				,'gongchangzhuangguishijian' => $row['gongchangzhuangguishijian'],'guihao' => $row['guihao'],'fapiaohao' => $row['fapiaohao'],'huayangfanhuishijizhuangxiangshu' => $row['huayangfanhuishijizhuangxiangshu']
				,'huoguimaozhong' => $row['huoguimaozhong'],'huoguijingzhong' => $row['huoguijingzhong'],'zhuangguitiji' => $row['zhuangguitiji'],'pinzhongshuliang' => $row['pinzhongshuliang']
				,'jianzhuangren' => $row['jianzhuangren'],'chengyunren' => $row['chengyunren'],'tidanhao_m' => $row['tidanhao_m'],'tidanhao_h' => $row['tidanhao_h'],'dianfangriqi' => $row['dianfangriqi'],'haiyunfei' => $row['haiyunfei'],'baoguanjine' => $row['baoguanjine']
				,'tebieshixiang' => $row['tebieshixiang']));
			}
			mysqli_free_result($query1);
			//array_push($arr, array('data' => $arr1));
		}
		mysqli_free_result($query);
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'Login error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
	mysqli_close($conn);
?>