<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$shangjianpihao =$POST_['shangjianpihao'];
$shangpinbianhao =$POST_['shangpinbianhao'];

$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];
$pages = $pages - 1;
$pages1 = $pages * $pagemax;
$limit = ' limit ' . $pages1 . ',' . $pagemax;
$ASCDESCTYPE = "DESC";
$selectdbnum = 0;

//,,,,,,
//,,,,
//,,,,,,

$arr = array();
if($shangjianpihao!="" and $shangpinbianhao!=""){
	$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangjianpihao='$shangjianpihao' and shangpinbianhao='$shangpinbianhao' ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangjianpihao='$shangjianpihao' and shangpinbianhao='$shangpinbianhao' ORDER BY id $ASCDESCTYPE");
}else if($shangjianpihao!=""){
	$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangjianpihao='$shangjianpihao' ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangjianpihao='$shangjianpihao' ORDER BY id $ASCDESCTYPE");
}else if($shangpinbianhao!=""){
	$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangpinbianhao='$shangpinbianhao' ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and shangpinbianhao='$shangpinbianhao' ORDER BY id $ASCDESCTYPE");
}else{
	$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");
}
if (!$query1) {
	$arr = array ();
	$json = json_encode((object)$arr);
	echo $json;
}
while ($row1 = mysqli_fetch_assoc($query1)) {
	$selectdbnum = $selectdbnum + 1;
}
$arr = array();

if (!$query) {
	exit('not data');
}
while ($row = mysqli_fetch_assoc($query)) {
	array_push($arr, array('page' => $selectdbnum,'id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'dapicihao' => $row['dapicihao'], 'chanpindaima' => $row['chanpindaima'], 
	'chanpinmingcheng' => $row['chanpinmingcheng'], 'hanliang' => $row['hanliang'], 'shengchandanhao' => $row['shengchandanhao'],
	 'shengchanshuliang' => $row['shengchanshuliang'], 'shengchanchangjia' => $row['shengchanchangjia'], 'jihuabaozhuangshuliang' => $row['jihuabaozhuangshuliang'],
	 'yujiwanchengshijian' => $row['yujiwanchengshijian'], 'shijiwanchengshijian' => $row['shijiwanchengshijian'], 'zhuangtai' => $row['zhuangtai'],
	 'zijian' => $row['zijian'], 'disanfangjianyan' => $row['disanfangjianyan'], 'jiancejieguo' => $row['jiancejieguo'],
	 'shangjianpihao' => $row['shangjianpihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao'],
	 'n_neibupicihao' => $row['n_neibupicihao'], 'n_shangjikucun' => $row['n_shangjikucun'], 'n_quandingdanxiadanshu' => $row['n_quandingdanxiadanshu'], 'n_xiaoshouzengliang' => $row['n_xiaoshouzengliang'], 'n_huibaijinshengchandanhao' => $row['n_huibaijinshengchandanhao'],
	 'n_shengchanjindu' => $row['n_shengchanjindu'], 'n_xiadanriqi' => $row['n_xiadanriqi'], 'n_shengchanqianjiantongguoriqi' => $row['n_shengchanqianjiantongguoriqi'], 'n_xiazhixiangdanriqi' => $row['n_xiazhixiangdanriqi'], 'n_weibaozhenghao' => $row['n_weibaozhenghao'],
	 'n_shengchanzhongjiantongguoriqi' => $row['n_shengchanzhongjiantongguoriqi'], 'n_shengchanhoujiantongguoriqi' => $row['n_shengchanhoujiantongguoriqi'], 'n_disanfangjianyanfangmingcheng' => $row['n_disanfangjianyanfangmingcheng'], 'n_disanfangjiancebaogaohao' => $row['n_disanfangjiancebaogaohao'], 'n_beizhu' => $row['n_beizhu'],
	  'n_hbjscdh' => $row['n_hbjscdh'], 'n_sczt' => $row['n_sczt'], 'n_xzxdrq' => $row['n_xzxdrq'], 'n_dhjytgrq' => $row['n_dhjytgrq'], 'n_dsfjymc' => $row['n_dsfjymc']));
}

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>