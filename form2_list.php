<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
		$containercode = $POST_['containercode'];
		
		$query= mysqli_query($conn,"select * from form14_fh_datalist WHERE containercode='$containercode'");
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
			$shangpinbianhao=$row['huohao'];
			
			$LOT_ID='';
			$query3= mysqli_query($conn,"select * from form15_datalist WHERE ProductNumber='$shangpinbianhao' and containercode='$containercode'");
			if(!$query3){
				//exit('查询失败');
			}
			while ($row3=mysqli_fetch_assoc($query3)){
				$LOT_ID=$row3['LOT_ID'];
			}
			mysqli_free_result($query3);

			$query3= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
			if(!$query3){
				exit('查询失败');
			}
			while ($row3=mysqli_fetch_assoc($query3)){
				$EXhaoma=$row3['EXhaoma'];
				$UNhaoma=$row3['UNhaoma'];
				$shangpinmingcheng=$row3['shangpinmingcheng'];
				$baozhuang=$row3['baozhuang'];
				$lianjiage=$row3['lianjiage'];
				$danweitiji=$row3['danweitiji'];
				$danweizhongliang=$row3['danweizhongliang'];
			}
			mysqli_free_result($query3);

			array_push($arr, array('id' => $row['id'],'huanzhengdanhao' => $row['huanzhengdanhao'],'huohao' => $row['huohao'],'zihuohao' => $row['zihuohao'],'chanpindalei' => $row['chanpindalei']
			,'chanpinxiaolei' => $row['chanpinxiaolei'],'chanpinjibie' => $row['chanpinjibie'],'chanpinguige' => $row['chanpinguige'],'hanlinag' => $row['hanlinag'],'chukoupihao' => $row['chukoupihao']
			,'shenbaoshuliang' => $row['shenbaoshuliang'],'maozhong' => $row['maozhong'],'guojiweiguibiaojijipihao' => $row['guojiweiguibiaojijipihao'],'lianheguobiaohaoyunshuweixiandengji' => $row['lianheguobiaohaoyunshuweixiandengji']
			,'xianggui' => $row['xianggui'],'nizhuangshuliang' => $row['nizhuangshuliang'],'shizhuangshuliang' => $row['shizhuangshuliang'],'beizhu' => $row['beizhu'],'weibaozhenghao' => $row['weibaozhenghao']
			,'danjiantiji' => $row['danjiantiji'],'zongtiji' => $row['zongtiji'],'zhixiangpici' => $row['zhixiangpici'],'order_id' => $row['order_id'],'EXhaoma' => $EXhaoma,'UNhaoma' => $UNhaoma,'LOT_ID' => $LOT_ID,'DESCRIPTION' => $shangpinmingcheng, 'PACKING' => $baozhuang, 
			'lianjiage' => $lianjiage, 'danweitiji' => $danweitiji, 'danweizhongliang' => $danweizhongliang));
		}
		mysqli_free_result($query);
		
		$query= mysqli_query($conn,"select * from form2 WHERE containercode='$containercode'");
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
			array_push($arr2, array('id' => $row['id'],'container_no' => $row['container_no'],'tel' => $row['tel'],'fax' => $row['fax'],'buyer' => $row['buyer'],'address' => $row['address_'],'ship_to' => $row['ship_to']
			,'contact' => $row['contact'],'email' => $row['email'],'date' => $row['date_'],'invoice' => $row['invoice']
			,'loading_port' => $row['loading_port'],'destination_port' => $row['destination_port'],'payment_due_date' => $row['payment_due_date'],'F_P_M_I_C' => $row['F_P_M_I_C'],'S_T_I_U_D' => $row['S_T_I_U_D'],'note1' => $row['note1'],'note2' => $row['note2'],'data' => $arr));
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