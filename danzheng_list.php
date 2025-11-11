<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
// $xiaoshouji_old=$POST_['xiaoshouji_old'];
$chanpindaima_=$POST_['chanpindaima'];
$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];

$pages=$pages-1;
$pages1=$pages*$pagemax;
$limit =' limit '.$pages1.','.$pagemax;
$ASCDESCTYPE="DESC";

//$xiaoshouji="2023";
//$xiaoshouji_old="2022";


	/*$addyear=1;
	if($chanpindaima_==''){
		$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji'");
	}else{
		$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%'");
	}
	//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji'");
	if (!$query){
		//exit('查询失败');
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$addyear=0;
	}
	mysqli_free_result($query);*/
	
	if($chanpindaima_==''){
		$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji'");
	}else{
		$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%'");
	}
	//$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji'");

	if (!$query) {
			//exit('查询失败');
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$guanlian=$row['id'];
		$dapicihao=$row['n_neibupicihao'];
		$ciqzhengshuneibubianhao=$row['ciqzhengshuneibubianhao'];
		$ciqhuanzhenghao=$row['ciqhuanzhenghao'];
		$chanpindaima=$row['chanpindaima'];
		$shangjianpihao=$row['shangjianpihao'];
		$shengchanchangjia=$row['shengchanchangjia'];
		
		//echo '<br>';
		//echo 'cpdm:'.$chanpindaima;
		$adddata=1;
		$query1= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and guanlian='$guanlian'");
		if (!$query1) {
			//$adddata=0;
		}
		while ($row1 = mysqli_fetch_assoc($query1)) {
			$adddata=0;
		}
		mysqli_free_result($query1);
		if($adddata==1){
			$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$chanpindaima'");
			if (!$query1) {
				//exit('查询失败');
			}
			
			$danweizhongliang='';
			$jiage1='';
			$danweitiji='';

			
			$zihuohao='';
			$chanpindalei='';
			$chanpinxiaolei='';
			$chanpinguige='';
			$hanliang='';
			$chanpinweixiandengji='';
			while ($row1 = mysqli_fetch_assoc($query1)) {
				//$chanpindalei=$row1['yibanleibie'];
				//$chanpinxiaolei=$row1['chanpinliebie1'];
				$danweizhongliang=$row1['danweizhongliang'];
				$jiage1=$row1['lianjiage'];
				$danweitiji=$row1['danweitiji'];

				
				$zihuohao=$row1['chanpinliebie1'];
				$chanpindalei=$row1['chanpinliebie2'];
				$chanpinxiaolei=$row1['chanpinliebie3'];
				$chanpinguige=$row1['yuliutiaomu2'];
				$hanliang=$row1['baozhuang'];
				$chanpinweixiandengji=$row1['ceshibaogao'];
			}
			mysqli_free_result($query1);
			$jiage2='0.00';
			// $query1= mysqli_query($conn,"select * from priceofyear WHERE year='$xiaoshouji_old'");
			// if (!$query1) {
			// 	//exit('查询失败');
			// }
			// while ($row1 = mysqli_fetch_assoc($query1)) {
			// 	$jiage2=$row1['price'];
			// }
			// mysqli_free_result($query1);
		
			$username =$_SESSION['username'];
			$sql = "INSERT INTO danzheng (username,xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui1,xianggui2,xianggui3,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,hanliang,beizhu,youxiaoqi,jiage1,jiage2,dapicihao,ciqzhengshuneibubianhao,ciqhuanzhenghao,chanpindaima,chanpindalei,chanpinxiaolei,danweizhongliang,danweitiji,shangjianpihao,shengchanchangjia,guanlian)
			VALUES ('$username','$xiaoshouji','$zihuohao','','$chanpinguige','','$chanpinweixiandengji','','','','','','','','','','','','$hanliang','','','$jiage1','$jiage2','$dapicihao','$ciqzhengshuneibubianhao','$ciqhuanzhenghao','$chanpindaima','$chanpindalei','$chanpinxiaolei','$danweizhongliang','$danweitiji','$shangjianpihao','$shengchanchangjia','$guanlian')";
			mysqli_query($conn, $sql);
		}
	}
	mysqli_free_result($query);
	

$pagecount=0;
if($chanpindaima_==''){
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji'");
}else{
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%'");
}
while ($row=mysqli_fetch_assoc($query)){
	$pagecount=$pagecount+1;
}	
	
	
$arr = array();
if($chanpindaima_==''){
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE $limit");
}else{
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%' ORDER BY id $ASCDESCTYPE $limit");
}
//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	//exit('查询失败');
}
//xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu	

while ($row = mysqli_fetch_assoc($query)) {
	$xianggui1 = 0;
	$xianggui2 = 0;
	$xianggui3 = 0;
	$danweitiji=0;
	$shengchanchangjia=0;
	// if($row['shangjianpihao']!=''){
	if($row['dapicihao']!=''){
		$dapicihao_=$row['dapicihao'];

		if($dapicihao_!=""){
			$query1= mysqli_query($conn,"select * from newbasedata WHERE var25='$dapicihao_' ORDER BY id $ASCDESCTYPE");
			if (!$query1) {
				//exit('查询失败');
			}
			while ($row1 = mysqli_fetch_assoc($query1)) {
				$xianggui1 = $row1['var27'] + 10;
				$xianggui2 = $row1['var28'] + 10;
				$xianggui3 = $row1['var29'] + 15;
				$shengchanchangjia = $row1['var8'];
				$danweitiji=$xianggui1 * $xianggui2 * $xianggui3 /1000000000;
			}
			mysqli_free_result($query1);
		}

		array_push($arr, array('pagecount' => $pagecount,'id' => $row['id'],'hanliang' => $row['hanliang'],'xiaoshouji' => $row['xiaoshouji'], 'zihuohao' => $row['zihuohao'], 'chanpinjibie' => $row['chanpinjibie'], 
		'chanpinguige' => $row['chanpinguige'], 'baozhuangrongqibiaoshi' => $row['baozhuangrongqibiaoshi'], 'chanpinweixiandengji' => $row['chanpinweixiandengji'],
		'xianggui1' => $row['xianggui1'],  'xianggui2' => $row['xianggui2'], 'xianggui3' => $row['xianggui3'],'xianggui1_' => $xianggui1,'xianggui2_' => $xianggui2,'xianggui3_' => $xianggui3,'huanzhengweibao' => $row['huanzhengweibao'], 'ruigao' => $row['ruigao'],
		 'weibaozhenghao' => $row['weibaozhenghao'], 'zongxiangshu' => $row['zongxiangshu'], 'huanzhengshengyuxiangshu' => $row['huanzhengshengyuxiangshu'],
		 'huanzhengyouxiaoqi' => $row['huanzhengyouxiaoqi'], 'chukouguojia' => $row['chukouguojia'], 'shengchandanhao' => $row['shengchandanhao'], 'beizhu' => $row['beizhu'],'youxiaoqi' => $row['youxiaoqi'],
		 'chanpindalei' => $row['chanpindalei'], 'chanpinxiaolei' => $row['chanpinxiaolei'], 'danweizhongliang' => $row['danweizhongliang'], 'danweitiji' => $row['danweitiji'],'danweitiji_' => $danweitiji,'shangjianpihao' => $row['shangjianpihao'],'shengchanchangjia' => $shengchanchangjia, 'jiage1' => $row['jiage1'], 'jiage2' => $row['jiage2'],
		 'dapicihao' => $row['dapicihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao'], 'chanpindaima' => $row['chanpindaima'],
		 'CIQ_CERT1' => $row['CIQ_CERT1'], 'CIQ_CERT2' => $row['CIQ_CERT2'], 'CIQ_1' => $row['CIQ_1'], 'CIQ_2' => $row['CIQ_2'], 'CIQ_3' => $row['CIQ_3'], 'ZYXQ_1' => $row['ZYXQ_1'], 'ZYXQ_2' => $row['ZYXQ_2'], 'ZYXQ_3' => $row['ZYXQ_3'],
		  'WBZ_1' => $row['WBZ_1'], 'WBZ_2' => $row['WBZ_2'], 'WBZ_3' => $row['WBZ_3'], 'WBZ_4' => $row['WBZ_4'], 'WBYXQ_1' => $row['WBYXQ_1'], 'WBYXQ_2' => $row['WBYXQ_2'], 'WBYXQ_3' => $row['WBYXQ_3'], 'WBYXQ_4' => $row['WBYXQ_4'], 'BJDJ' => $row['BJDJ']));
	}
}
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>