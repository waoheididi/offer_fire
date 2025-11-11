<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$orderid = $POST_['orderid'];
	
if (isset($_SESSION['username'])) {
	
	$query= mysqli_query($conn,"select * from dingdanhetong WHERE orderid='$orderid'");
	if (!$query) {
		//exit('查询失败');
	}
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {

		array_push($arr, array('id' => $row['id'],'order_id' => $row['orderid'],'cname1' => $row['cname1'],'cname2' => $row['cname2'],
		'caddess1' => $row['caddess1'],'caddess2' => $row['caddess2'],'saveaddess' => $row['saveaddess'],'postaddess' => $row['postaddess'],
		'amount' => $row['amount'],'deposit' => $row['deposit'],'balance' => $row['balance'],'currency' => $row['currency'],'filename' => $row['filename'],
		'details' => $row['details'],'selectindex' => $row['selectindex'],'ss' => $row['ss'],'bs' => $row['bs'],'ntofs' => $row['ntofs'],'ntofb' => $row['ntofb'],
		'date1' => $row['date1'],'date2' => $row['date2']
	));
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