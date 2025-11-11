<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$un = $_SESSION['username'];
	$ASCDESCTYPE="DESC";
	$fid = "";
	
	$query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE user='$un' group BY order_id $ASCDESCTYPE");
	//$query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE user='$un' and ok='0' group BY order_id $ASCDESCTYPE");
		$arr = array ();

		while ($row=mysqli_fetch_assoc($query)){
			$allprice=0;
			$order_id=$row['order_id'];
			$query1= mysqli_query($conn,"select * from price WHERE user='$un' and order_id='$order_id'");
			//$query1= mysqli_query($conn,"select * from price WHERE user='$un' and order_id='$order_id' and ok='0'");
			while ($row1=mysqli_fetch_assoc($query1)){
				$allprice=$allprice+$row1["price"]*$row1["qty"];
			}
			$fid = $row['id'];
			array_push($arr, array('allprice' => $allprice,'id' => $row['id'],'order_id' => $row['order_id'],'status' => $row['status'],
			'user' => $row['user'],'shop' => $row['shop'],'prod' => $row['prod'],'image' => $row['image'],'time' => $row['time']
			,'orderinformation' => $row['orderinformation']
			,'contactperson' => $row['contactperson']
			,'phone' => $row['phone']
			,'email' => $row['email']
			,'date1' => $row['date1']
			,'date2' => $row['date2']
			,'importmode' => $row['importmode']
			,'transportaddress' => $row['transportaddress']
			,'description' => $row['description']));
		}
		if($fid==null){
			$arr = array ();
			array_push($arr, array('code' => 'not order'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$json = json_encode((object)$arr);
			echo $json;
		}
		
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>