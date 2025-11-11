<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$chanpindaima=$POST_['chanpindaima'];
$shangjianpihao =$POST_['shangjianpihao'];
$ASCDESCTYPE = "DESC";


//,,,,,,
//,,,,
//,,,,,,

$arr = array();
$arr1 = array();
$query= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$chanpindaima' and shangjianpihao='$shangjianpihao' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	exit('查询失败');
}
while ($row = mysqli_fetch_assoc($query)) {
	array_push($arr1, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'dapicihao' => $row['dapicihao'], 'chanpindaima' => $row['chanpindaima'], 
	'chanpinmingcheng' => $row['chanpinmingcheng'], 'hanliang' => $row['hanliang'], 'shengchandanhao' => $row['shengchandanhao'],
	 'shengchanshuliang' => $row['shengchanshuliang'], 'shengchanchangjia' => $row['shengchanchangjia'], 'jihuabaozhuangshuliang' => $row['jihuabaozhuangshuliang'],
	 'yujiwanchengshijian' => $row['yujiwanchengshijian'], 'shijiwanchengshijian' => $row['shijiwanchengshijian'], 'zhuangtai' => $row['zhuangtai'],
	 'zijian' => $row['zijian'], 'disanfangjianyan' => $row['disanfangjianyan'], 'jiancejieguo' => $row['jiancejieguo'],
	 'shangjianpihao' => $row['shangjianpihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao']));
}
mysqli_free_result($query);
$arr2 = array();
$query= mysqli_query($conn,"select * from danzheng WHERE chanpindaima='$chanpindaima' and shangjianpihao='$shangjianpihao' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	exit('查询失败');
}
while ($row = mysqli_fetch_assoc($query)) {
	if($row['shangjianpihao']!=''){
		array_push($arr2, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'zihuohao' => $row['zihuohao'], 'chanpinjibie' => $row['chanpinjibie'], 
		'chanpinguige' => $row['chanpinguige'], 'baozhuangrongqibiaoshi' => $row['baozhuangrongqibiaoshi'], 'chanpinweixiandengji' => $row['chanpinweixiandengji'],
		 'xianggui1' => $row['xianggui1'],  'xianggui2' => $row['xianggui2'], 'xianggui3' => $row['xianggui3'],'huanzhengweibao' => $row['huanzhengweibao'], 'ruigao' => $row['ruigao'],
		 'weibaozhenghao' => $row['weibaozhenghao'], 'zongxiangshu' => $row['zongxiangshu'], 'huanzhengshengyuxiangshu' => $row['huanzhengshengyuxiangshu'],
		 'huanzhengyouxiaoqi' => $row['huanzhengyouxiaoqi'], 'chukouguojia' => $row['chukouguojia'], 'shengchandanhao' => $row['shengchandanhao'], 'beizhu' => $row['beizhu'],'youxiaoqi' => $row['youxiaoqi'],
		 'chanpindalei' => $row['chanpindalei'], 'chanpinxiaolei' => $row['chanpinxiaolei'], 'danweizhongliang' => $row['danweizhongliang'], 'danweitiji' => $row['danweitiji'],'shangjianpihao' => $row['shangjianpihao'],'shengchanchangjia' => $row['shengchanchangjia'], 'jiage1' => $row['jiage1'], 'jiage2' => $row['jiage2'],
		  'dapicihao' => $row['dapicihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao'], 'chanpindaima' => $row['chanpindaima']));
	}
}
mysqli_free_result($query);

$arr['produceplan']=$arr1;
$arr['dangzheng']=$arr2;

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>