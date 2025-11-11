<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];
	
	$pages=$pages-1;
	$pages1=$pages*$pagemax;
	$limit =' limit '.$pages1.','.$pagemax;
	$ASCDESCTYPE="DESC";
	$selectdbnum = 0;
	$fid = "";
		
	$query= mysqli_query($conn,"select * ,count(distinct order_id) from price_edit WHERE ok='0' group BY order_id $ASCDESCTYPE $limit");
	$query1= mysqli_query($conn,"select * ,count(distinct order_id) from price_edit WHERE ok='0' group BY order_id $ASCDESCTYPE $limit");
		if(!$query){
		}
		while ($row1=mysqli_fetch_assoc($query1)){
		   $selectdbnum=$selectdbnum+1;
	   }
		$arr = array ();

		while ($row=mysqli_fetch_assoc($query)){
			$allprice=0;
			$order_id=$row['order_id'];
			$query1= mysqli_query($conn,"select * from price WHERE order_id='$order_id' and ok='0'");
			while ($row1=mysqli_fetch_assoc($query1)){
				$allprice=$allprice+$row1["price"]*$row1["qty"];
			}
			$fid = $row['id'];
			array_push($arr, array('allprice' => $allprice,'page' => $selectdbnum,'id' => $row['id'],'order_id' => $row['order_id'],'status' => $row['status'],
			'user' => $row['user'],'prod' => $row['prod'],'prodA' => $row['prodA'],'image' => $row['image'],'time' => $row['time']
			,'orderinformation' => $row['orderinformation']
			,'contactperson' => $row['contactperson']
			,'phone' => $row['phone']
			,'email' => $row['email']
			,'date1' => $row['date1']
			,'date2' => $row['date2'],'yesno' => $row['yesno']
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