<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $pname = $POST_['pname'];
 $pages = $POST_['pages'];
 $pagemax = $POST_['pagemax'];
 
 $pages=$pages-1;
 $pages1=$pages*$pagemax;
 $limit =' limit '.$pages1.','.$pagemax;
 $ASCDESCTYPE="DESC";
 $selectdbnum = 0;
 if($pname==""){
	$query= mysqli_query($conn,"select * from basedata ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from basedata");
}else{
	$query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$pname' ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$pname'");
}

 if(!$query){
	exit('find error');
 }
 
 while ($row1=mysqli_fetch_assoc($query1)){
	$selectdbnum=$selectdbnum+1;
}


 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$CC = $row['shangpinbianhao'];
	$quantity = 0;
	
	 
	$query2= mysqli_query($conn,"select * from storehouse WHERE prodA='$CC'");
	if(!$query2){
	}else{
		while ($row2=mysqli_fetch_assoc($query2)){
			$quantity=$quantity+$row2['quantity'];
		}
	}
	

	array_push($arr, array('page' => $selectdbnum,'quantity' => $quantity,'id' => $row['id'],'zhuanzhao' => $row['zhuanzhao'],'pinpai' => $row['pinpai'], 'shangpinbianhao' => $row['shangpinbianhao'], 'shangpinmingcheng' => $row['shangpinmingcheng'], 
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
 
 mysqli_close($conn);

?>