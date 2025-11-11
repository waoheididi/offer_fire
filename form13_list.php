<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
	
		$containercode = $POST_['containercode'];
		
		$query= mysqli_query($conn,"select * from form13_datalist WHERE containercode='$containercode'");
		if(!$query){
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
			$json = json_encode((object)$arr2);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'kehuhuohao' => $row['kehuhuohao'],'pinming' => $row['pinming'],'jihuafahuoxiangshu' => $row['jihuafahuoxiangshu']
			,'shijifahuoxiangshu' => $row['shijifahuoxiangshu'],'cbm' => $row['cbm'],'zongcbm' => $row['zongcbm'],'zhixiangmaozhong' => $row['zhixiangmaozhong']
			,'zongzhongliang' => $row['zongzhongliang'],'zhixiangpici' => $row['zhixiangpici'],'cangku' => $row['cangku']
			,'paiwei' => $row['paiwei'],'shitihuoshu' => $row['shitihuoshu'],'yingtihuoshu' => $row['yingtihuoshu'],'order_id' => $row['order_id']));
		}
		mysqli_free_result($query);
		
		$query= mysqli_query($conn,"select * from form13 WHERE containercode='$containercode'");
		if(!$query){
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
			$json = json_encode((object)$arr2);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		
	
		$arr2 = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr2, array('id' => $row['id'],'fahuoren' => $row['fahuoren'],'kehumingcheng' => $row['kehumingcheng'],'dingdanhao' => $row['dingdanhao']
			,'zhuanghuoriqi' => $row['zhuanghuoriqi'],'pinzhongzongshu' => $row['pinzhongzongshu'],'zongxiangshu' => $row['zongxiangshu'],'zongzhongliang' => $row['zongzhongliang']
			,'zonglifangshu' => $row['zonglifangshu'],'zonglifangshu' => $row['zonglifangshu'],'chepaihaoma' => $row['chepaihaoma'],'shijidianhua' => $row['shijidianhua']
			,'shifoupingui' => $row['shifoupingui'],'cangguanqianming' => $row['cangguanqianming'],'heshuipin' => $row['heshuipin'],'data' => $arr));
		}
		mysqli_free_result($query);
		
		
		$json = json_encode((object)$arr2);
		echo $json;
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>