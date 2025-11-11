<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $datetime=$POST_['datetime'];
 $order_id=$POST_['order_id'];
 $user=$POST_['user'];
 //$datetime=[['2023-11-01','2023-11-30'],['2023-12-1','2023-12-30'],['2024-1-1','2024-1-30'],['2024-2-1','2024-2-30'],['2024-3-1','2024-3-30'],['2024-4-1','2023-4-30']];
// $order_id='ALPWF24004';
 //$user='super';
 
 $query= mysqli_query($conn,"select *, count(distinct prodA) from price WHERE order_id='$order_id' group BY prodA DESC");
 if(!$query){
	exit('find error');
 }
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	 
	$prodA=$row['prodA'];
	$need_qty=$row['qty'];
	$quantity1 = 0;
	$query1= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA'");
	if($query1){
		while ($row1=mysqli_fetch_assoc($query1)){
			$quantity1 = $quantity1 + $row1['quantity'];
		}
	}
	mysqli_free_result($query1);
	
	
	$quantity2 = 0;
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA'");
	if($query1){
		while ($row1=mysqli_fetch_assoc($query1)){
			$integer = intval($row1['shengchanshuliang']);
			$quantity2 = $quantity2 + $integer;
		}
	}
	mysqli_free_result($query1);
	
	
	$quantity3 = 0;
	$query1= mysqli_query($conn,"select * from price WHERE prodA='$prodA' and user='$user'");
	if($query1){
		while ($row1=mysqli_fetch_assoc($query1)){
			$quantity3 = $quantity3 + $row1['qty'];
		}
	}
	mysqli_free_result($query1);
	
	$danweitiji = 0;
	$danweizhongliang = 0;
	$available = 0;
	$query1= mysqli_query($conn,"select * from place_cache WHERE prodA='$prodA' and order_id='$order_id'");
	if($query1){
		while ($row1=mysqli_fetch_assoc($query1)){
			$danweitiji =  $row1['danweitiji'];
			$danweizhongliang =  $row1['danweizhongliang'];
			$available =  $row1['available'];
		}
	}
	mysqli_free_result($query1);
	
	$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$danweizhongliang=$row1['danweizhongliang'];
		$danweitiji=$row1['danweitiji'];
	}
	mysqli_free_result($query1);
	
 	$arr2 = array ();
	for ($i = 0; $i < count($datetime); $i++) {
		$quantity4 = 0;
		$datetimestring1=$datetime[$i][0];
		$datetimestring2=$datetime[$i][1];
		$query2= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA' and yujiwanchengshijian BETWEEN '$datetimestring1' AND '$datetimestring2'");
		if($query2){
			while ($row2=mysqli_fetch_assoc($query2)){
				$integer = intval($row2['shengchanshuliang']);
				$quantity4 = $quantity4 + $integer;
			}
		}
		array_push($arr2, array($datetimestring1 => $quantity4));
		mysqli_free_result($query2);
	}
	array_push($arr, array('prodA' => $prodA,'available' => $available,'danweitiji' => $danweitiji,'danweizhongliang' => $danweizhongliang,'havedate' => $arr2,'all_qty' => $quantity3,'need_qty' => $need_qty,'storehouse_qty' => $quantity1,'productionschedule_qty' => $quantity2));
 }
 mysqli_free_result($query);
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>
