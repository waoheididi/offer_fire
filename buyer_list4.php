<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 if (isset($_SESSION['username'])) { 
		$user = $_SESSION['username'];
		
		$query1= mysqli_query($conn,"select * ,count(distinct user) from price WHERE user='$user' group BY user");
		if(!$query1){
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
			$json = json_encode((object)$arr);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		$arr = array ();
		while ($row1=mysqli_fetch_assoc($query1)){
			$order_id = $row1['order_id'];

			$query= mysqli_query($conn,"select * ,count(distinct order_id) from form14_fh_datalist WHERE order_id='$order_id' group BY order_id");
			if(!$query){
				$arr = array ();
				array_push($arr, array('code' => 'find error'));
				$json = json_encode((object)$arr);
				echo $json;
				mysqli_close($conn);
				exit();
			}
			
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
				,'danjiantiji' => $row['danjiantiji'],'zongtiji' => $row['zongtiji'],'zhixiangpici' => $row['zhixiangpici'],'containercode' => $row['containercode'],'order_id' => $row['order_id'],'EXhaoma' => $EXhaoma,'DESCRIPTION' => $shangpinmingcheng, 'PACKING' => $baozhuang, 
				'lianjiage' => $lianjiage, 'danweitiji' => $danweitiji, 'danweizhongliang' => $danweizhongliang));
			}
			mysqli_free_result($query);
		

		}
		mysqli_free_result($query1);


		
		$json = json_encode((object)$arr);
		echo $json;
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'Login error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>