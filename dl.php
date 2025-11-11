<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=2025;
$chanpindaima_="";
$pages = 1;
$pagemax = 10;

$pages=$pages-1;
$pages1=$pages*$pagemax;
$limit =' limit '.$pages1.','.$pagemax;
$ASCDESCTYPE="DESC";

$pagecount=0;

$query= mysqli_query($conn,"select * from danzheng");
while ($row=mysqli_fetch_assoc($query)){
	$pagecount=$pagecount+1;
}	
mysqli_free_result($query);

	
	
$arr = array();
if($chanpindaima_==''){
	$query= mysqli_query($conn,"select * from danzheng ORDER BY id $ASCDESCTYPE $limit");
}else{
	$query= mysqli_query($conn,"select * from danzheng WHERE chanpindaima like '%$chanpindaima_%' ORDER BY id $ASCDESCTYPE $limit");
}
$query= mysqli_query($conn,"select * from danzheng");
//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");
echo $xiaoshouji;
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
	$dapicihao_="";
	if($row['shangjianpihao']!=''){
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
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>