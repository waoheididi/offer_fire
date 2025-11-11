<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$shangpinbianhao = $POST_['shangpinbianhao'];
$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];

$pages = $pages - 1;
$pages1 = $pages * $pagemax;
$limit = ' limit ' . $pages1 . ',' . $pagemax;
$ASCDESCTYPE = "DESC";

$arr = array();


if($shangpinbianhao!=''){
	$sql = "SELECT COUNT(*) AS total FROM basedata WHERE shangpinbianhao";

	$query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao like '%$shangpinbianhao%' ORDER BY id $ASCDESCTYPE $limit");
}else{ 
	$sql = "SELECT COUNT(*) AS total FROM basedata";

	$query= mysqli_query($conn,"select * from basedata ORDER BY id $ASCDESCTYPE $limit");
}

$result = $conn->query($sql);
 
$countrow =0;
if ($result) {
    $row = $result->fetch_assoc();
	$countrow = $row['total'];
    // echo "总记录数: " . $row['total'];
} else {
    // echo "查询失败: " . $conn->error;
}


if (!$query) {
	exit('查询失败');
}
while ($row = mysqli_fetch_assoc($query)) {

	
	$huohao=$row['shangpinbianhao'];
	$arr2 = array();
	$query2= mysqli_query($conn,"select * from zihuohao_biao WHERE huohao='$huohao'");
	if (!$query2) {
		//exit('查询失败');
	}

	while ($row2 = mysqli_fetch_assoc($query2)) {
		array_push($arr2, array('id' => $row2['id'],'huohao' => $row2['huohao'], 'zihuohao' => $row2['zihuohao'], 'zihuohaocpms' => $row2['zihuohaocpms'], 
		'hhbhl' => $row2['hhbhl'], 'dbdxhl' => $row2['dbdxhl'], 'dwyhl' => $row2['dwyhl'],
		'tzgg' => $row2['tzgg'], 'cpgg' => $row2['cpgg'], 'zwxgms' => $row2['zwxgms'],
		'ywxgms' => $row2['ywxgms'], 'zpjyxyq' => $row2['zpjyxyq'], 'bzysyq' => $row2['bzysyq'],'xgsj' => $row2['xgsj'],'ex' => $row2['ex'],
		'cpdlCiq' => $row2['cpdlCiq'], 'cpxlCiq' => $row2['cpxlCiq'],'cplbCiq' => $row2['cplbCiq'],'cpggCiq' => $row2['cpggCiq'],
		'shangpinxuhao' => $row2['shangpinxuhao'], 'hunhebaoshangpinxuhao' => $row2['hunhebaoshangpinxuhao'],'chukoupihao' => $row2['chukoupihao'],'shengchanqiye' => $row2['shengchanqiye']));
	}
	mysqli_free_result($query2);

	array_push($arr, array('count' => $countrow,'id' => $row['id'],'zhuanzhao' => $row['zhuanzhao'],'pinpai' => $row['pinpai'], 'shangpinbianhao' => $row['shangpinbianhao'], 'shangpinmingcheng' => $row['shangpinmingcheng'], 
	'baozhuang' => $row['baozhuang'], 'danweitiji' => $row['danweitiji'], 'danweizhongliang' => $row['danweizhongliang'],
	 'danweichicun' => $row['danweichicun'], 'lianjiage' => $row['lianjiage'], 'yibanleibie' => $row['yibanleibie'],
	 'chixushijian' => $row['chixushijian'], 'shangpinmiaoshu' => $row['shangpinmiaoshu'], 'shangpintupian' => $row['shangpintupian'],
	 'shangpinshipin' => $row['shangpinshipin'], 'ceshibaogao' => $row['ceshibaogao'], 'wuliaoUPCdaima' => $row['wuliaoUPCdaima'],
	 'zhixiangUPCdaima' => $row['zhixiangUPCdaima'], 'meixiangshangpinrongliang' => $row['meixiangshangpinrongliang'], 'chanpinliebie1' => $row['chanpinliebie1'],
	'chanpinliebie2' => $row['chanpinliebie2'], 'chanpinliebie3' => $row['chanpinliebie3'], 'chanpinliebie4' => $row['chanpinliebie4'],
	'chanpinliebie5' => $row['chanpinliebie5'], 'chanpinliebie6' => $row['chanpinliebie6'], 'chanpinliebie7' => $row['chanpinliebie7'],
	'yuliutiaomu1' => $row['yuliutiaomu1'], 'yuliutiaomu2' => $row['yuliutiaomu2'], 'yuliutiaomu3' => $row['yuliutiaomu3'], 'yuliutiaomu4' => $row['yuliutiaomu4'], 'yuliutiaomu5' => $row['yuliutiaomu5'],
	'yuliutiaomu6' => $row['yuliutiaomu6'], 'yuliutiaomu7' => $row['yuliutiaomu7'], 'yuliutiaomu8' => $row['yuliutiaomu8'], 'yuliutiaomu9' => $row['yuliutiaomu9'], 'yuliutiaomu10' => $row['yuliutiaomu10'],
	'yuliutiaomu11' => $row['yuliutiaomu11'], 'yuliutiaomu12' => $row['yuliutiaomu12'], 'yuliutiaomu13' => $row['yuliutiaomu13'], 'yuliutiaomu14' => $row['yuliutiaomu14'], 'yuliutiaomu15' => $row['yuliutiaomu15'],
	'EXhaoma' => $row['EXhaoma'], 'UNhaoma' => $row['UNhaoma'], 'chanpinliebieCFRhaoma' => $row['chanpinliebieCFRhaoma'], 'zihuohao_biao' => $arr2));
}

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>