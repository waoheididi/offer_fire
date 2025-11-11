<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$huohao=$POST_['huohao'];

$ASCDESCTYPE = "DESC";
	
$arr = array();

	
$query= mysqli_query($conn,"select * from zihuohao_biao WHERE huohao='$huohao'");
if (!$query) {
	//exit('查询失败');
}

while ($row = mysqli_fetch_assoc($query)) {
	
	array_push($arr, array('id' => $row['id'],'huohao' => $row['huohao'], 'zihuohao' => $row['zihuohao'], 'zihuohaocpms' => $row['zihuohaocpms'], 
	'hhbhl' => $row['hhbhl'], 'dbdxhl' => $row['dbdxhl'], 'dwyhl' => $row['dwyhl'],
	 'tzgg' => $row['tzgg'], 'cpgg' => $row['cpgg'], 'zwxgms' => $row['zwxgms'],
	 'ywxgms' => $row['ywxgms'], 'zpjyxyq' => $row['zpjyxyq'], 'bzysyq' => $row['bzysyq'],'xgsj' => $row['xgsj'],'ex' => $row['ex'],
	'cpdlCiq' => $row['cpdlCiq'], 'cpxlCiq' => $row['cpxlCiq'],'cplbCiq' => $row['cplbCiq'],'cpggCiq' => $row['cpggCiq'],
	'shangpinxuhao' => $row['shangpinxuhao'], 'hunhebaoshangpinxuhao' => $row['hunhebaoshangpinxuhao'],'chukoupihao' => $row['chukoupihao'],'shengchanqiye' => $row['shengchanqiye']));
}
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>