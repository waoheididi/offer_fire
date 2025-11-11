<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$xiaoshouji_old=$POST_['xiaoshouji_old'];
$chanpindaima_=$POST_['chanpindaima'];

//$xiaoshouji="2023";
//$xiaoshouji_old="2022";

$ASCDESCTYPE = "DESC";
	
$arr = array();
if($chanpindaima_==''){
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");
}else{
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%' ORDER BY id $ASCDESCTYPE");
}
//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	//exit('查询失败');
}
//xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu	

while ($row = mysqli_fetch_assoc($query)) {
	if($row['shangjianpihao']!=''){
		array_push($arr, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'zihuohao' => $row['zihuohao'], 'chanpinjibie' => $row['chanpinjibie'], 
		'chanpinguige' => $row['chanpinguige'], 'baozhuangrongqibiaoshi' => $row['baozhuangrongqibiaoshi'], 'chanpinweixiandengji' => $row['chanpinweixiandengji'],
		'xianggui1' => $row['xianggui1'],  'xianggui2' => $row['xianggui2'], 'xianggui3' => $row['xianggui3'], 'huanzhengweibao' => $row['huanzhengweibao'], 'ruigao' => $row['ruigao'],
		 'weibaozhenghao' => $row['weibaozhenghao'], 'zongxiangshu' => $row['zongxiangshu'], 'huanzhengshengyuxiangshu' => $row['huanzhengshengyuxiangshu'],
		 'huanzhengyouxiaoqi' => $row['huanzhengyouxiaoqi'], 'chukouguojia' => $row['chukouguojia'], 'shengchandanhao' => $row['shengchandanhao'], 'beizhu' => $row['beizhu'],'youxiaoqi' => $row['youxiaoqi'],
		 'chanpindalei' => $row['chanpindalei'], 'chanpinxiaolei' => $row['chanpinxiaolei'], 'danweizhongliang' => $row['danweizhongliang'], 'danweitiji' => $row['danweitiji'],'shangjianpihao' => $row['shangjianpihao'],'shengchanchangjia' => $row['shengchanchangjia'], 'jiage1' => $row['jiage1'], 'jiage2' => $row['jiage2'],
		  'dapicihao' => $row['dapicihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao'], 'chanpindaima' => $row['chanpindaima'],
		  'n_neibupicihao' => $row['n_neibupicihao'], 'n_shangjikucun' => $row['n_shangjikucun'], 'n_quandingdanxiadanshu' => $row['n_quandingdanxiadanshu'], 'n_xiaoshouzengliang' => $row['n_xiaoshouzengliang'], 'n_huibaijinshengchandanhao' => $row['n_huibaijinshengchandanhao'],
		  'n_shengchanjindu' => $row['n_shengchanjindu'], 'n_xiadanriqi' => $row['n_xiadanriqi'], 'n_shengchanqianjiantongguoriqi' => $row['n_shengchanqianjiantongguoriqi'], 'n_xiazhixiangdanriqi' => $row['n_xiazhixiangdanriqi'], 'n_weibaozhenghao' => $row['n_weibaozhenghao'],
		  'n_shengchanzhongjiantongguoriqi' => $row['n_shengchanzhongjiantongguoriqi'], 'n_shengchanhoujiantongguoriqi' => $row['n_shengchanhoujiantongguoriqi'], 'n_disanfangjianyanfangmingcheng' => $row['n_disanfangjianyanfangmingcheng'], 'n_disanfangjiancebaogaohao' => $row['n_disanfangjiancebaogaohao'], 'n_beizhu' => $row['n_beizhu']));
	}
}
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>