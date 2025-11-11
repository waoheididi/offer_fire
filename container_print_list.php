<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码

$containercode = $POST_['containercode'];
//$containercode = 'ABC';
$ASCDESCTYPE="DESC";
$ASCDESCTYPE="ASC";
$query= mysqli_query($conn,"select * from container_place WHERE containercode='$containercode' ORDER BY timeid $ASCDESCTYPE");
		
if(!$query){
	exit('查询失败');
}
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){
	
	array_push($arr, array('timeid' => $row['timeid'],'prodA' => $row['prodA'],'content' => $row['content'],'producenumber' => $row['producenumber'],'qty' => $row['qty']
	,'qtym' => $row['qtym'],'meixiangshangpinrongliang' => $row['meixiangshangpinrongliang'],'CBM' => $row['CBM'],'ALLCBM' => $row['ALLCBM'],'weight' => $row['weight'],'allweight' => $row['allweight']
	,'batch' => $row['batch'],'storehouse' => $row['storehouse'],'notes' => $row['notes']));
}
$json = json_encode((object)$arr);
echo $json;
mysqli_free_result($query);

?>