<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $prodA = $POST_['prodA'];
 $sortBy = $POST_['sortBy'];
 $sortOrder = $POST_['sortOrder'];
 
 $pages = $POST_['pages'];
 $pagemax = $POST_['pagemax'];

 $pages = $pages - 1;
 $pages1 = $pages * $pagemax;
 $limit = ' limit ' . $pages1 . ',' . $pagemax;
 $ASCDESCTYPE = "DESC";
 $selectdbnum = 0;

 
// $query= mysqli_query($conn,"select * from scjhzb_count ORDER BY $sortBy $sortOrder $limit");

 if($prodA!=""){
	$query= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA' and status='0' ORDER BY $sortBy $sortOrder $limit");
	$query1= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA' and status='0'");

}else{
	$query= mysqli_query($conn,"select * from storehouse WHERE status='0' ORDER BY $sortBy $sortOrder $limit");
	$query1= mysqli_query($conn,"select * from storehouse WHERE status='0'");

}
if (!$query1) {
}

if(!$query){
	$arr = array ();
	array_push($arr, array('code' => 'no data'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
}
$allquantity=0;
while ($row1 = mysqli_fetch_assoc($query1)) {
	$selectdbnum = $selectdbnum + 1;
	$allquantity=$allquantity+$row1['quantity'];
}

 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	 array_push($arr, array('page' => $selectdbnum,'id' => $row['id'],'pinpai' => $row['pinpai'],'baozhuang' => $row['baozhuang'],'target' => $row['target'],'productname' => $row['productname'],'prodA' => $row['prodA'],'storehousename' => $row['storehousename'],
	 'position' => $row['position'],'quantity' => $row['quantity'],'CartonGrossWeight' => $row['CartonGrossWeight'],'CartonGrossWeightActual' => $row['CartonGrossWeightActual'],'productionFactory' => $row['productionFactory'],
	 'CIQ' => $row['CIQ'],'batch' => $row['batch'],'time' => $row['time'],'allquantity' => $allquantity));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>