<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$var = $POST_['var'];
$mode = $POST_['mode'];

$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];
$pages = $pages - 1;
$pages1 = $pages * $pagemax;
$limit = ' limit ' . $pages1 . ',' . $pagemax;
$ASCDESCTYPE = "DESC";
$selectdbnum = 0;
	
if (isset($_SESSION['username'])) {
	
	if($var==''){
		$query1= mysqli_query($conn,"select * from newbasedata");
	}else{
		if($mode==3){
			$query1= mysqli_query($conn,"select * from newbasedata WHERE var3 like '%$var%'");
		}else{
			$query1= mysqli_query($conn,"select * from newbasedata WHERE var10 like '%$var%'");
		}
	}
	if (!$query1) {
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$selectdbnum = $selectdbnum + 1;
	}
	mysqli_free_result($query1);

	if($var==''){
		$query= mysqli_query($conn,"select * from newbasedata");
	}else{
		if($mode==3){
			$query= mysqli_query($conn,"select * from newbasedata WHERE var3 like '%$var%' ORDER BY id $ASCDESCTYPE $limit");
		}else{
			$query= mysqli_query($conn,"select * from newbasedata WHERE var10 like '%$var%' ORDER BY id $ASCDESCTYPE $limit");
		}
	}
	if (!$query) {
		//exit('查询失败');
	}
	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		array_push($arr, array('page' => $selectdbnum,'id' => $row['id'],'bzfzr' => $row['bzfzr'],'time' => $row['time'],'tiaokuan' => $row['tiaokuan'],'labelCheck' => $row['labelCheck'],
		'var1' => $row['var1'],'var2' => $row['var2'],'var3' => $row['var3'],'var4' => $row['var4'],'var5' => $row['var5'],'var6' => $row['var6'],'var7' => $row['var7'],'var8' => $row['var8'],'var9' => $row['var9'],'var10' => $row['var10'],
		'var11' => $row['var11'],'var12' => $row['var12'],'var13' => $row['var13'],'var14' => $row['var14'],'var15' => $row['var15'],'var16' => $row['var16'],'var17' => $row['var17'],'var18' => $row['var18'],'var19' => $row['var19'],'var20' => $row['var20'],
		'var21' => $row['var21'],'var22' => $row['var22'],'var23' => $row['var23'],'var24' => $row['var24'],'var25' => $row['var25'],'var26' => $row['var26'],'var27' => $row['var27'],'var28' => $row['var28'],'var29' => $row['var29'],'var30' => $row['var30'],
		'var31' => $row['var31'],'var32' => $row['var32'],'var33' => $row['var33'],'var34' => $row['var34'],'var35' => $row['var35'],'var36' => $row['var36'],'var37' => $row['var37'],'var38' => $row['var38'],'var39' => $row['var39'],'var40' => $row['var40'],
		'var41' => $row['var41'],'var42' => $row['var42'],'var43' => $row['var43'],'var44' => $row['var44'],'var45' => $row['var45'],'var46' => $row['var46'],'var47' => $row['var47'],'var48' => $row['var48'],'var49' => $row['var49'],'var50' => $row['var50'],
		'var51' => $row['var51'],'var52' => $row['var52'],'var53' => $row['var53'],'var54' => $row['var54'],'var55' => $row['var55'],'var56' => $row['var56'],'var57' => $row['var57'],'var58' => $row['var58'],'var59' => $row['var59'],'var60' => $row['var60'],
		'var61' => $row['var61'],'var62' => $row['var62'],'var63' => $row['var63'],'var64' => $row['var64'],'var65' => $row['var65'],'var66' => $row['var66']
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