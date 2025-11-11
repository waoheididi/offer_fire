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
	
	$have = 0;
	for($i = 1; $i <= 12; ++$i) {
		//$datetimestring1=$datetime.'-'.$i.'-1';
		if($i>=10){
			$datetimestring1=$datetime.'-'.$i.'-1';
		}else{
			$datetimestring1=$datetime.'-0'.$i.'-1';
		}
		$datetimestring2=date('Y-m-d',strtotime("$datetimestring1 +1 month -1 day"));
		
		//$query= mysqli_query($conn,"select * from hetong WHERE kehuming LIKE '%$selectname%' AND hetongriqi BETWEEN '$youxiaoriqi1' AND '$youxiaoriqi2' ORDER BY hetongriqi");
		

		/*echo $prodA;
		echo $user;
		echo $datetimestring1;
		echo $datetimestring2;
		echo '<br>';*/
		
		
		$quantity4 = 0;
		$query2= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA' and yujiwanchengshijian BETWEEN '$datetimestring1' AND '$datetimestring2'");
		if($query2){
			while ($row2=mysqli_fetch_assoc($query2)){
				$integer = intval($row2['shengchanshuliang']);
				$quantity4 = $quantity4 + $integer;
			}
		}
		mysqli_free_result($query2);
		
	
		if($have==0){
			if($quantity1+$quantity4>=$need_qty){
				$have=$i;
			}
		}
	}
	
	array_push($arr, array('prodA' => $prodA,'available' => $available,'danweitiji' => $danweitiji,'danweizhongliang' => $danweizhongliang,'havedate' => $have,'all_qty' => $quantity3,'need_qty' => $need_qty,'storehouse_qty' => $quantity1,'productionschedule_qty' => $quantity2));
 }
 mysqli_free_result($query);
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>
