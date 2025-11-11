<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	//if($_SESSION['level']==1) {
		$type=$POST_['type'];
		$ASCDESCTYPE="DESC";
		$arr_id="1,2,3,4,5";
		$query1= mysqli_query($conn,"select * from banner WHERE type='$type'");
		if(!$query1){
			exit('find error');
		}
		while ($row1=mysqli_fetch_assoc($query1)){
			$arr_id=$row1['arr_id'];
		}
		
		$bits = explode(',',$arr_id);
		$query= mysqli_query($conn,"select * from basedata WHERE (id = '" .implode("' OR id= '",$bits)."') ORDER BY id $ASCDESCTYPE");
		
		if(!$query){
			exit('查询失败');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('pinpai' => $row['pinpai'], 'shangpinbianhao' => $row['shangpinbianhao'], 'shangpinmingcheng' => $row['shangpinmingcheng'], 
	'baozhuang' => $row['baozhuang'], 'danweitiji' => $row['danweitiji'], 'danweizhongliang' => $row['danweizhongliang'],
	 'danweichicun' => $row['danweichicun'], 'lianjiage' => $row['lianjiage'], 'yibanleibie' => $row['yibanleibie'],
	 'chixushijian' => $row['chixushijian'], 'shangpinmiaoshu' => $row['shangpinmiaoshu'], 'shangpintupian' => $row['shangpintupian'],
	 'shangpinshipin' => $row['shangpinshipin'], 'ceshibaogao' => $row['ceshibaogao'], 'wuliaoUPCdaima' => $row['wuliaoUPCdaima'],
	 'zhixiangUPCdaima' => $row['zhixiangUPCdaima'], 'meixiangshangpinrongliang' => $row['meixiangshangpinrongliang'], 'chanpinliebie1' => $row['chanpinliebie1'],
	'chanpinliebie2' => $row['chanpinliebie2'], 'chanpinliebie3' => $row['chanpinliebie3'], 'chanpinliebie4' => $row['chanpinliebie4'],
	'chanpinliebie5' => $row['chanpinliebie5'], 'chanpinliebie6' => $row['chanpinliebie6'], 'chanpinliebie7' => $row['chanpinliebie7'],
	'yuliutiaomu1' => $row['yuliutiaomu1'], 'yuliutiaomu2' => $row['yuliutiaomu2'], 'yuliutiaomu3' => $row['yuliutiaomu3'], 'yuliutiaomu4' => $row['yuliutiaomu4'], 'yuliutiaomu5' => $row['yuliutiaomu5'],
	'yuliutiaomu6' => $row['yuliutiaomu6'], 'yuliutiaomu7' => $row['yuliutiaomu7'], 'yuliutiaomu8' => $row['yuliutiaomu8'], 'yuliutiaomu9' => $row['yuliutiaomu9'], 'yuliutiaomu10' => $row['yuliutiaomu10'],
	'yuliutiaomu11' => $row['yuliutiaomu11'], 'yuliutiaomu12' => $row['yuliutiaomu12'], 'yuliutiaomu13' => $row['yuliutiaomu13'], 'yuliutiaomu14' => $row['yuliutiaomu14'], 'yuliutiaomu15' => $row['yuliutiaomu15'],
	'EXhaoma' => $row['EXhaoma'], 'UNhaoma' => $row['UNhaoma'], 'chanpinliebieCFRhaoma' => $row['chanpinliebieCFRhaoma']));
		}

		$json = json_encode((object)$arr);
		echo $json;
		mysqli_free_result($query);
		mysqli_close($conn);
	/*}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}*/
?>