<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	$var=$POST_['var'];
	
	if($var==''){
		$query= mysqli_query($conn,"select * from w0301b");
	}else{
		$query= mysqli_query($conn,"select * from w0301b WHERE var4='$var'");
	}

	// $query= mysqli_query($conn,"select * from w0301b");
	if (!$query) {
		//exit('查询失败');
	}
	$arr = array();
	
	while ($row = mysqli_fetch_assoc($query)) {
		array_push($arr, array('id' => $row['id'],'time' => $row['time'],'labelCheck' => $row['labelCheck'],
		'var1' => $row['var1'],'var2' => $row['var2'],'var3' => $row['var3'],'var4' => $row['var4'],'var5' => $row['var5'],
		'var6' => $row['var6'],'var7' => $row['var7'],'var8' => $row['var8'],'var9' => $row['var9'],'var10' => $row['var10'],
		'var11' => $row['var11'],'var12' => $row['var12'],'var13' => $row['var13'],'var14' => $row['var14'],'var15' => $row['var15'],
		'var16' => $row['var16'],'var17' => $row['var17'],'var18' => $row['var18'],'var19' => $row['var19'],'var20' => $row['var20'],
		'var21' => $row['var21'],'var22' => $row['var22'],'var23' => $row['var23'],'var24' => $row['var24'],'var25' => $row['var25'],
		'var26' => $row['var26'],'var27' => $row['var27'],'var28' => $row['var28'],'var29' => $row['var29'],'var30' => $row['var30'],
		'var31' => $row['var31'],'var32' => $row['var32'],'var33' => $row['var33'],'var34' => $row['var34'],'var35' => $row['var35']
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