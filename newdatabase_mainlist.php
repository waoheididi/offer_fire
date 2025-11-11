<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];
$pages = $pages - 1;
$pages1 = $pages * $pagemax;
$limit = ' limit ' . $pages1 . ',' . $pagemax;
$ASCDESCTYPE = "DESC";
$selectdbnum = 0;
	
if (isset($_SESSION['username'])) {
	
	$query1= mysqli_query($conn,"select DISTINCT var3 from newbasedata");
	if (!$query1) {
	}
	while ($row1=mysqli_fetch_assoc($query1)){
		$selectdbnum = $selectdbnum + 1;
	}
	mysqli_free_result($query1);

	$query= mysqli_query($conn,"select DISTINCT var3,time from newbasedata GROUP BY var3 $ASCDESCTYPE $limit");
	if (!$query) {
		//exit('查询失败');
	}
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		array_push($arr, array('page' => $selectdbnum,'time' => $row['time'],'var3' => $row['var3']));
	}
	mysqli_free_result($query);

	$json = json_encode((object) $arr);
	echo $json;

	mysqli_close($conn);

}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	
?>