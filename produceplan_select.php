<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$ASCDESCTYPE = "DESC";


//,,,,,,
//,,,,
//,,,,,,

$arr = array();
$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' group BY dapicihao ORDER BY id $ASCDESCTYPE");

if (!$query) {
	exit('查询失败');
}
while ($row = mysqli_fetch_assoc($query)) {
	array_push($arr, array('dapicihao' => $row['dapicihao']));
}

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>