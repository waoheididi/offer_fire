<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$order_id = $POST_['order_id'];

	$ASCDESCTYPE="DESC";
		
	
	$query= mysqli_query($conn,"select * from price WHERE order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	//$query= mysqli_query($conn,"select * from price WHERE ok='0' and qty>0 and order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	
		$arr = array ();

		while ($row=mysqli_fetch_assoc($query)){
			$prodA=$row['prodA'];
			$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$prodA'");
			if(!$query1){
			}
			while ($row1=mysqli_fetch_assoc($query1)){
				$danweitiji=$row1['danweitiji'];
				$danweizhongliang=$row1['danweizhongliang'];
			}
			mysqli_free_result($query1);
			array_push($arr, array('id' => $row['id'],'order_id' => $row['order_id'],'status' => $row['status'],
			'user' => $row['user'],'prod' => $row['prod'],'prodA' => $row['prodA'],'image' => $row['image'],'price' => $row['price'],
			'qty' => $row['qty'],'qtym' => $row['qtym'],'time' => $row['time']
			,'orderinformation' => $row['orderinformation']
			,'contactperson' => $row['contactperson']
			,'phone' => $row['phone']
			,'email' => $row['email']
			,'date1' => $row['date1']
			,'date2' => $row['date2']
			,'importmode' => $row['importmode']
			,'transportaddress' => $row['transportaddress']
			,'description' => $row['description']
			,'danweitiji' => $danweitiji
			,'danweizhongliang' => $danweizhongliang));
		}
		mysqli_free_result($query);
		$json = json_encode((object)$arr);
		echo $json;
		
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>