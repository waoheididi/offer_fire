<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$mode = $POST_['mode'];
	$fid = "";
		
	if($mode==1){
		$query1= mysqli_query($conn,"select * from price_toplist");
		if(!$query1){
		}
		$arr = array ();
		while ($row1=mysqli_fetch_assoc($query1)){
			$oid=$row1['orderid'];
			
			$query= mysqli_query($conn,"select * ,count(distinct order_id) from price WHERE order_id='$oid' group BY order_id");
			if(!$query){
			}
			while ($row=mysqli_fetch_assoc($query)){
				
				$user=$row['user'];
				$nickname = '';
				$query2= mysqli_query($conn,"select * from buyer WHERE username='$user'");
				if(!$query2){
				}
				while ($row2=mysqli_fetch_assoc($query2)){
					$nickname = $row2['nickname'];
				}
				
				$fid = $row['id'];
				array_push($arr, array('id' => $row['id'],'list' => $row['list'],'order_id' => $row['order_id'],'status' => $row['status'],
				'user' => $row['user'],'prod' => $row['prod'],'prodA' => $row['prodA'],'image' => $row['image'],'price' => $row['price'],
				'qty' => $row['qty'],'qtym' => $row['qtym'],'time' => $row['time']
				,'nickname' => $nickname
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
		}
	}else{
		$query= mysqli_query($conn,"select * ,count(distinct order_id) from price group BY order_id");
		if(!$query){
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			$query1= mysqli_query($conn,"select * from price_toplist");
			if(!$query1){
			}
			$arr1 = array ();
			while ($row1=mysqli_fetch_assoc($query1)){
				$oid=$row1['orderid'];
				array_push($arr1, $oid);
			}
				$user=$row['user'];
				$nickname = '';
				$query2= mysqli_query($conn,"select * from buyer WHERE username='$user'");
				if(!$query2){
				}
				while ($row2=mysqli_fetch_assoc($query2)){
					$nickname = $row2['nickname'];
				}
				$fid = $row['id'];
				array_push($arr, array('id' => $row['id'],'list' => $row['list'],'order_id' => $row['order_id'],'status' => $row['status'],
				'user' => $row['user'],'prod' => $row['prod'],'prodA' => $row['prodA'],'image' => $row['image'],'price' => $row['price'],
				'qty' => $row['qty'],'qtym' => $row['qtym'],'time' => $row['time']
				,'nickname' => $nickname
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