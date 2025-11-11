<?php



require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

$xiaoshouji=$POST_['xiaoshouji'];
$user=$POST_['user'];

$order_id=$POST_['order_id'];
$zhuanzhao = $POST_['zhuanzhao'];
$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];
 
 $pages=$pages-1;
 $pages1=$pages*$pagemax;
 $limit =' limit '.$pages1.','.$pagemax;
 $ASCDESCTYPE="DESC";
 $selectdbnum = 0;

$kehudingdan=0;
$quandingdan=0;
$jihuashengchan=0;

if($zhuanzhao==false){
	$query= mysqli_query($conn,"select * from basedata ORDER BY id $ASCDESCTYPE");
	$query_= mysqli_query($conn,"select * from basedata");
}else{
	$query= mysqli_query($conn,"select * from basedata WHERE zhuanzhao!='' ORDER BY id $ASCDESCTYPE");
	$query_= mysqli_query($conn,"select * from basedata WHERE zhuanzhao!=''");
}
while ($row_ = mysqli_fetch_assoc($query_)) {
	$selectdbnum=$selectdbnum+1;
}
mysqli_free_result($query_);

if (!$query) {
	exit('查询失败');
}
$arr = array ();
while ($row = mysqli_fetch_assoc($query)) {
	$prodA=$row['shangpinbianhao'];
	$shangpinmingcheng=$row['shangpinmingcheng'];
	
	$query1= mysqli_query($conn,"select * from price WHERE prodA='$prodA'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$quandingdan=$quandingdan+$row1['qty'];
		$username_=$row1['user'];
		if($user==$username_){
			$kehudingdan=$kehudingdan+$row1['qty'];
		}
	}
	mysqli_free_result($query1);
	
	/*$query1= mysqli_query($conn,"select * from price WHERE prodA='$prodA' and user='$user'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$kehudingdan=$kehudingdan+$row1['qty'];
	}
	mysqli_free_result($query1);
	*/
	
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and chanpindaima='$prodA'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$jihuashengchan=$jihuashengchan+intval($row1['shengchanshuliang']);
	}
	mysqli_free_result($query1);
	
	$quantity = 0;
	$query2= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA' and quantity!=0 ORDER BY prodA $ASCDESCTYPE");
	if(!$query2){
	}else{
		while ($row2=mysqli_fetch_assoc($query2)){
			$quantity=$quantity+$row2['quantity'];
			
			$productqty='';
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
			'EXhaoma' => $row['EXhaoma'], 'UNhaoma' => $row['UNhaoma'], 'chanpinliebieCFRhaoma' => $row['chanpinliebieCFRhaoma'],'quandingdan' => $quandingdan,'kehudingdan' => $kehudingdan,'jihuashengchan' => $jihuashengchan,'productqty' => $productqty));
				
		}
	}
	
}	
$json = json_encode((object)$arr);
echo $json;
mysqli_free_result($query);

?>