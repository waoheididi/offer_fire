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
			$json = json_encode((object)$arr);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		$arr = array ();
		
		while ($row=mysqli_fetch_assoc($query)){
			$shangpinbianhao=$row['huohao'];
			
			$query3= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
			
			if(!$query3){
				exit('查询失败');
			}
			while ($row3=mysqli_fetch_assoc($query3)){
				$EXhaoma=$row3['EXhaoma'];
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
			,'danjiantiji' => $row['danjiantiji'],'zongtiji' => $row['zongtiji'],'zhixiangpici' => $row['zhixiangpici'],'order_id' => $row['order_id'],'EXhaoma' => $EXhaoma,'DESCRIPTION' => $shangpinmingcheng, 'PACKING' => $baozhuang, 
			'lianjiage' => $lianjiage, 'danweitiji' => $danweitiji, 'danweizhongliang' => $danweizhongliang));
		}
		mysqli_free_result($query);
		
		$query= mysqli_query($conn,"select * from form14_fh WHERE containercode='$containercode'");
		if(!$query){
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
			$json = json_encode((object)$arr);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		
	
		$arr2 = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr2, array('id' => $row['id'],'bianhao' => $row['bianhao'],'shenqingshijian' => $row['shenqingshijian'],'lianxidianhua' => $row['lianxidianhua']
			,'shenqingdanwei' => $row['shenqingdanwei'],'fahuoren' => $row['fahuoren'],'zongjine' => $row['zongjine'],'shenbaozongshuliang' => $row['shenbaozongshuliang']
			,'nizhuangzongshuliang' => $row['nizhuangzongshuliang'],'shizhuangshuliang' => $row['shizhuangshuliang'],'zongtiji' => $row['zongtiji'],'zongmaozhong' => $row['zongmaozhong']
			,'mendianpaichechehao' => $row['mendianpaichechehao'],'dingcangbianhao' => $row['dingcangbianhao'],'chuangongsi' => $row['chuangongsi'],'guixing' => $row['guixing']
			,'chuanqi' => $row['chuanqi'],'mudigang' => $row['mudigang'],'chukouguojia' => $row['chukouguojia'],'jizhuangxinaghao' => $row['jizhuangxinaghao'],'fengzhihao' => $row['fengzhihao']
			,'guanyuan' => $row['guanyuan'],'shizhuangshijian' => $row['shizhuangshijian'],'fengweihuohao' => $row['fengweihuohao'],'baizhu1' => $row['baizhu1'],'baizhu2' => $row['baizhu2']
			,'baizhu3' => $row['baizhu3'],'baizhu4' => $row['baizhu4'],'baizhu5' => $row['baizhu5'],'baizhu6' => $row['baizhu6'],'baizhu7' => $row['baizhu7'],'baizhu8' => $row['baizhu8'],'data' => $arr));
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