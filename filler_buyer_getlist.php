<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$order_id = $POST_['order_id'];

$ASCDESCTYPE = "DESC";

$arr = array();
if($order_id == ''){
	$query1= mysqli_query($conn,"select * from filler_buyer_get ORDER BY time $ASCDESCTYPE");
}else{
	$query1= mysqli_query($conn,"select * from filler_buyer_get WHERE order_id like '%$order_id%' ORDER BY time $ASCDESCTYPE");
}
if (!$query1) {
	exit('查询失败');
}
while ($row1 = mysqli_fetch_assoc($query1)) {
	array_push($arr, array('id' => $row1['id'],'user' => $row1['username'],'order_id' => $row1['order_id'],'productqty' => $row1['productgty'],
		'selectproduct' => $row1['selectproduct'],'time' => $row1['time']));
}
mysqli_free_result($query1);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>
