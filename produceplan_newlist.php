<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$dapicihao =$POST_['dapicihao'];
$ASCDESCTYPE = "DESC";


//,,,,,,
//,,,,
//,,,,,,

$arr = array();
$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and dapicihao='$dapicihao' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	exit('查询失败');
}
while ($row = mysqli_fetch_assoc($query)) {
	array_push($arr, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'dapicihao' => $row['dapicihao'], 'chanpindaima' => $row['chanpindaima'], 
	'chanpinmingcheng' => $row['chanpinmingcheng'], 'hanliang' => $row['hanliang'], 'shengchandanhao' => $row['shengchandanhao'],
	 'shengchanshuliang' => $row['shengchanshuliang'], 'shengchanchangjia' => $row['shengchanchangjia'], 'jihuabaozhuangshuliang' => $row['jihuabaozhuangshuliang'],
	 'yujiwanchengshijian' => $row['yujiwanchengshijian'], 'shijiwanchengshijian' => $row['shijiwanchengshijian'], 'zhuangtai' => $row['zhuangtai'],
	 'zijian' => $row['zijian'], 'disanfangjianyan' => $row['disanfangjianyan'], 'jiancejieguo' => $row['jiancejieguo'],
	 'shangjianpihao' => $row['shangjianpihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao']));
}

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>