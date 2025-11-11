<?php
//session_start();
require("getbase.php");

$connection = mysqli_connect($_servername, $_username, $_password, $_dbname);
// 检测连接
if (!$connection) {
			die("Connection failed: " . mysqli_connect_error());
}

$xiaoshouji='';
$query = mysqli_query($connection, "select * from basedata limit 1");

if (!$query) {
}
while ($row = mysqli_fetch_assoc($query)) {
    $xiaoshouji=$row['xiaoshouji'];
}
mysqli_free_result($query);

$arr = array ();
$arr['code']=200;
$arr['msg']=$xiaoshouji;
$json = json_encode($arr);
echo $json;


?>