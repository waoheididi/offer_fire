<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


// $pages = 1;
// $pagemax = 50;

// $sortBy = 'id';
// $sortOrder = "DESC";


$pages = $POST_['pages'];
$pagemax = $POST_['pagemax'];

$sortBy = $POST_['sortBy'];
$sortOrder = $POST_['sortOrder'];
  
$pages=$pages-1;
$pages1=$pages*$pagemax;
$limit =' limit '.$pages1.','.$pagemax;
$selectdbnum=0;




$pinpai = $POST_['pinpai'];

if($pinpai==""){
	$query= mysqli_query($conn,"select * from scjhzb_count ORDER BY $sortBy $sortOrder $limit");
	$query1= mysqli_query($conn,"select * from scjhzb_count");
}else{
	$query= mysqli_query($conn,"select * from scjhzb_count WHERE pinpai='$pinpai' ORDER BY $sortBy $sortOrder $limit");
	$query1= mysqli_query($conn,"select * from scjhzb_count WHERE pinpai='$pinpai'");
}

while ($row1=mysqli_fetch_assoc($query1)){
	$selectdbnum=$selectdbnum+1;
}
mysqli_free_result($query1);

		
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){

	$shangpinbianhao=$row['shangpinbianhao'];
	$pinpai_=$row['pinpai'];
	$shangpinmingcheng=$row['shangpinmingcheng'];
	$baozhuang=$row['baozhuang'];
	$sxjkc=$row['sxjkc'];
	$s3xjddsl=$row['s3xjddsl'];
	$s2xjddsl=$row['s2xjddsl'];
	$s1xjddsl=$row['s1xjddsl'];
	$sxjwwcsl=$row['sxjwwcsl'];
	$bxjkhddhz=$row['bxjkhddhz'];
	$xsyczjdsl=$row['xsyczjdsl'];
	$scddzsl=$row['scddzsl'];
	$khddslc=$row['khddslc'];
	$jhscxds_t=$row['jhscxds_t'];
	$jhscxds_q=$row['jhscxds_q'];
	
	array_push($arr, array('selectdbnum' => $selectdbnum,
	'shangpinbianhao' => $shangpinbianhao,
	'pinpai' => $pinpai_,
	'shangpinmingcheng' => $shangpinmingcheng,
	'baozhuang' => $baozhuang,
	'sxjkc' => $sxjkc,
	's3xjddsl' => $s3xjddsl,
	's2xjddsl' => $s2xjddsl,
	's1xjddsl' => $s1xjddsl,
	'sxjwwcsl' => $sxjwwcsl,
	'bxjkhddhz' => $bxjkhddhz,
	'xsyczjdsl' => $xsyczjdsl,
	'scddzsl' => $scddzsl,
	'khddslc' => $khddslc,
	'jhscxds_t' => $jhscxds_t,
	'jhscxds_q' => $jhscxds_q));

}
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>