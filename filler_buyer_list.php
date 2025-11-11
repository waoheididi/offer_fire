<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$ASCDESCTYPE = "DESC";

$arr = array();
$query1= mysqli_query($conn,"select * from filler_buyer ORDER BY id $ASCDESCTYPE");
if (!$query1) {
	exit('查询失败');
}
while ($row1 = mysqli_fetch_assoc($query1)) {
	$prodA = $row1['item'];
	$storehouse = 0;
	$query2= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA'");
	while ($row2 = mysqli_fetch_assoc($query2)) {
		$storehouse = $storehouse + $row2['quantity'];
	}
	mysqli_free_result($query2);
	array_push($arr, array('id' => $row1['id'],'zhuanzhao' => $row1['zhuanzhao'],'pinpai' => $row1['brand'],
		'shangpinbianhao' => $row1['item'],'shangpinmingcheng' => $row1['name'], 'yibanleibie' => $row1['generalcategory'], 
		'baozhuang' => $row1['packing'], 'danweitiji' => $row1['casesize'], 'danweizhongliang' => $row1['unitweight'],
		'lianjiage' => $row1['unitprice'], 'storehouse' => $row1['stockcases'], 'orderqty' => $row1['orderqty'],
		'ordersize' => $row1['ordersize'], 'orderweight' => $row1['orderweight'], 'orderprice' => $row1['orderprice'],
		'notes' => $row1['notes'], 'shangpinmiaoshu' => $row1['description'], 'shangpinshipin' => $row1['youtubelink'],'getqty' => $row1['getqty']));
}
mysqli_free_result($query1);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>
