<?php
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {

	$user = $_SESSION['username'];
	

	$sql = "delete from filler_buyer"; 
	mysqli_query($conn, $sql);

	//$buyer = $POST_['buyer'];
	$zhuanzhao = $POST_['zhuanzhao'];
	$brand = $POST_['brand'];
	$item = $POST_['item'];
	$name = $POST_['name'];
	$generalcategory = $POST_['generalcategory'];
	$packing = $POST_['packing'];
	$casesize = $POST_['casesize'];
	$unitweight = $POST_['unitweight'];
	$unitprice = $POST_['unitprice'];
	$stockcases = $POST_['stockcases'];
	$orderqty = $POST_['orderqty'];
	$ordersize = $POST_['ordersize'];
	$orderweight = $POST_['orderweight'];
	$orderprice = $POST_['orderprice'];
	$notes = $POST_['notes'];
	$description = $POST_['description'];
	$youtubelink = $POST_['youtubelink'];
	
	$logintime = date("Y-m-d H:i:s", time());
	
	$zhuanzhao_ = explode(',', $zhuanzhao);
	$brand_ = explode(',', $brand);
	$item_ = explode(',', $item);
	$name_ = explode(',', $name);
	$generalcategory_ = explode(',', $generalcategory);
	$packing_ = explode(',', $packing);
	$casesize_ = explode(',', $casesize);
	$unitweight_ = explode(',', $unitweight);
	$unitprice_ = explode(',', $unitprice);
	$stockcases_ = explode(',', $stockcases);
	$orderqty_ = explode(',', $orderqty);
	$ordersize_ = explode(',', $ordersize);
	$orderweight_ = explode(',', $orderweight);
	$orderprice_ = explode(',', $orderprice);
	$notes_ = explode(',', $notes);
	$description_ = explode(',', $description);
	$youtubelink_ = explode(',', $youtubelink);
	
	for ($i = 0; $i < count($brand_); $i++) {
		
			$zhuanzhao_a = $zhuanzhao_[$i];
			$brand_a = $brand_[$i];
			$item_a = $item_[$i];
			$name_a = $name_[$i];
			$generalcategory_a = $generalcategory_[$i];
			$packing_a = $packing_[$i];
			$casesize_a = $casesize_[$i];
			$unitweight_a = $unitweight_[$i];
			$unitprice_a = $unitprice_[$i];
			$stockcases_a = $stockcases_[$i];
			$orderqty_a = $orderqty_[$i];
			$ordersize_a = $ordersize_[$i];
			$orderweight_a = $orderweight_[$i];
			$orderprice_a = $orderprice_[$i];
			$notes_a = $notes_[$i];
			$description_a = $description_[$i];
			$youtubelink_a = $youtubelink_[$i];
			
			$sql = "INSERT INTO filler_buyer (zhuanzhao,brand,item,name,generalcategory,packing,casesize,unitweight,unitprice,stockcases,orderqty,ordersize,orderweight,orderprice,notes,description,youtubelink)
			VALUES ('$zhuanzhao_a','$brand_a','$item_a','$name_a','$generalcategory_a','$packing_a','$casesize_a','$unitweight_a','$unitprice_a','$stockcases_a','$orderqty_a','$ordersize_a','$orderweight_a','$orderprice_a','$notes_a','$description_a','$youtubelink_a')";
			mysqli_query($conn, $sql);
	}
	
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