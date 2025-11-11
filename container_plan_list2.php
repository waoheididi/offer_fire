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
	
 
	$datetimestring1='2020-01-1';
	$datetimestring2=$datetime;
	$quantity2 = 0;
	$query1= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA' and yujiwanchengshijian BETWEEN '$datetimestring1' AND '$datetimestring2'");
	if($query1){
		while ($row1=mysqli_fetch_assoc($query1)){
			$integer = intval($row1['shengchanshuliang']);
			$quantity2 = $quantity2 + $integer;
		}
	}
	mysqli_free_result($query1);
	
	
	array_push($arr, array('prodA' => $prodA,'storehouse_qty' => $quantity1,'productionschedule_qty' => $quantity2));
 }
 mysqli_free_result($query);
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>
