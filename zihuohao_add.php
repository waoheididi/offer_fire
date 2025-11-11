<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


if (isset($_SESSION['username'])) {
	
	$data=$POST_['data'];
	
	// for ($i = 0; $i < count($data); $i++) {
	// 	$huohao=$data[$i]['huohao'];
	// 	$zihuohao=$data[$i]['zihuohao'];
	// 	$zihuohaocpms=$data[$i]['zihuohaocpms'];
	// 	$hhbhl=$data[$i]['hhbhl'];
	// 	$dbdxhl=$data[$i]['dbdxhl'];
	// 	$dwyhl=$data[$i]['dwyhl'];
	// 	$tzgg=$data[$i]['tzgg'];
	// 	$cpgg=$data[$i]['cpgg'];
	// 	$zwxgms=$data[$i]['zwxgms'];
	// 	$ywxgms=$data[$i]['ywxgms'];
	// 	$zpjyxyq=$data[$i]['zpjyxyq'];
	// 	$bzysyq=$data[$i]['bzysyq'];
	// 	$xgsj=$data[$i]['xgsj'];
	// 	$ex=$data[$i]['ex'];

	// 	$sql = "INSERT INTO zihuohao_biao (huohao,zihuohao,zihuohaocpms,hhbhl,dbdxhl,dwyhl,tzgg,cpgg,zwxgms,ywxgms,zpjyxyq,bzysyq,xgsj,ex)
	// 	VALUES ('$zihuohao','$zihuohaocpms','$hhbhl','$dbdxhl','$dwyhl','$tzgg','$cpgg','$zwxgms','$ywxgms','$zpjyxyq','$bzysyq','$xgsj','$ex')";
	// 	mysqli_query($conn, $sql);
	// }

	
	$huohao=$data['huohao'];
	$zihuohao=$data['zihuohao'];
	$zihuohaocpms=$data['zihuohaocpms'];
	$hhbhl=$data['hhbhl'];
	$dbdxhl=$data['dbdxhl'];
	$dwyhl=$data['dwyhl'];
	$tzgg=$data['tzgg'];
	$cpgg=$data['cpgg'];
	$zwxgms=$data['zwxgms'];
	$ywxgms=$data['ywxgms'];
	$zpjyxyq=$data['zpjyxyq'];
	$bzysyq=$data['bzysyq'];
	$xgsj=$data['xgsj'];
	$ex=$data['ex'];
	$cpdlCiq=$data['cpdlCiq'];
	$cpxlCiq=$data['cpxlCiq'];
	$cplbCiq=$data['cplbCiq'];
	$cpggCiq=$data['cpggCiq'];


	$sql = "INSERT INTO zihuohao_biao (huohao,zihuohao,zihuohaocpms,hhbhl,dbdxhl,dwyhl,tzgg,cpgg,zwxgms,ywxgms,zpjyxyq,bzysyq,xgsj,ex
	,cpdlCiq,cpxlCiq,cplbCiq,cpggCiq)
	VALUES ('$huohao','$zihuohao','$zihuohaocpms','$hhbhl','$dbdxhl','$dwyhl','$tzgg','$cpgg','$zwxgms','$ywxgms','$zpjyxyq','$bzysyq','$xgsj','$ex'
	,'$cpdlCiq','$cpxlCiq','$cplbCiq','$cpggCiq')";
	mysqli_query($conn, $sql);
	
	$arr = array();
	array_push($arr, array('code' => 'add Success'));
	$json = json_encode((object) $arr);
	echo $json;
	
} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}


?>