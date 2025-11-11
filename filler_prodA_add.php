<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

//if (isset($_SESSION['username'])) {
	
	$sql = "delete from filler_prod"; 
	mysqli_query($conn, $sql);

	$user = $_SESSION['username'];
	$prodA = $POST_['prodA'];
	$totalqtyforfiller = $POST_['totalqtyforfiller'];
	//$user = 'super';
	//$prodA = 'RA142052,RA142051,RA142048';
	$prodA_ = explode(',', $prodA);
	$logintime = date("Y-m-d H:i:s", time());

	
	$arr1 = array();
	$arr2 = array();

	for ($i = 0; $i < count($prodA_); $i++) {
			$prodA_N = $prodA_[$i];
			
			$sql = "INSERT INTO filler_prod (prodA,totalqtyforfiller,user,time)
			VALUES ('$prodA_N','$totalqtyforfiller','$user','$logintime')";
			mysqli_query($conn, $sql);
			array_push($arr1,$prodA_N);
	}

	$query1= mysqli_query($conn,"select * from filler_buyer");
	if (!$query1) {
		exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$prodA_N2 = $row1['item'];
		array_push($arr2,$prodA_N2);
	}

	$result1 = array_diff($arr2, $arr1);
	sort($result1);
	$result2 = array_diff($arr1, $arr2);
	sort($result2);

	for ($i = 0; $i < count($result1); $i++) {
		$prodA_N1 = $result1[$i];
		$sql = "delete from filler_buyer WHERE item='$prodA_N1'"; 
		mysqli_query($conn, $sql);
	}
	for ($i = 0; $i < count($result2); $i++) {
		$prodA_N1 = $result2[$i];

		$storehouse = 0;
		$query2= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA'");
		while ($row2 = mysqli_fetch_assoc($query2)) {
			$storehouse = $storehouse + $row2['quantity'];
		}
		mysqli_free_result($query2);
		$query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA_N1'");
		if (!$query) {
			exit('查询失败');
		}
		while ($row = mysqli_fetch_assoc($query)) {
			
			$zhuanzhao_a = $row['zhuanzhao'];
			$brand_a = $row['pinpai'];
			$item_a = $row['shangpinbianhao'];
			$name_a = $row['shangpinmingcheng'];
			$generalcategory_a = $row['yibanleibie'];
			$packing_a = $row['baozhuang'];
			$casesize_a = $row['danweitiji'];
			$unitweight_a = $row['danweizhongliang'];
			$unitprice_a = $row['lianjiage'];
			$stockcases_a = $storehouse;
			$orderqty_a = 0;
			$ordersize_a = 0;
			$orderweight_a = 0;
			$orderprice_a = 0;
			$notes_a = '';
			$description_a = $row['shangpinmiaoshu'];
			$youtubelink_a = $row['shangpintupian'];
		}
		mysqli_free_result($query);
	
			
		$sql = "INSERT INTO filler_buyer (zhuanzhao,brand,item,name,generalcategory,packing,casesize,unitweight,unitprice,stockcases,orderqty,ordersize,orderweight,orderprice,notes,description,youtubelink)
		VALUES ('$zhuanzhao_a','$brand_a','$item_a','$name_a','$generalcategory_a','$packing_a','$casesize_a','$unitweight_a','$unitprice_a','$stockcases_a','$orderqty_a','$ordersize_a','$orderweight_a','$orderprice_a','$notes_a','$description_a','$youtubelink_a')";
		mysqli_query($conn, $sql);

	}

	$arr = array();
	array_push($arr, array('code' => 'add Success'));
	$json = json_encode((object) $arr);
	echo $json;
/*} else {
	$arr = array();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object) $arr);
	echo $json;
}*/

?>