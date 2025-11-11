<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$weibao_g=$POST_['weibao_g'];
//$xiaoshouji="2023";
//$weibaozhenghao="1.3G";
$ASCDESCTYPE = "DESC";

$arr = array();
$query= mysqli_query($conn,"select * from weibaozheng WHERE weibao_g='$weibao_g' and xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	exit('查询失败');
}

while ($row = mysqli_fetch_assoc($query)) {
	array_push($arr, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'bianhao' => $row['bianhao'], 'weibaozhenghao' => $row['weibaozhenghao'], 'weibao_g' => $row['weibao_g'], 
	'zongxiangshu' => $row['zongxiangshu'], 'shengyuxiangshu' => $row['shengyuxiangshu'], '1' => $row['A'],
	 '2' => $row['B'], '3' => $row['C'], '4' => $row['D'],
	 '5' => $row['E'], '6' => $row['F'], '7' => $row['G'],
	 '8' => $row['H'], 'youxiaoqi' => $row['youxiaoqi']));
}

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>