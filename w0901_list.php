<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];
	
	$pages=$pages-1;
	$pages1=$pages*$pagemax;
	$limit =' limit '.$pages1.','.$pagemax;
	$ASCDESCTYPE="DESC";

	$count=0;

	
	$query= mysqli_query($conn,"select * from buyer");
	while ($row=mysqli_fetch_assoc($query)){
		$count=$count+1;
	}
	mysqli_free_result($query);
	
	$query= mysqli_query($conn,"select * from buyer ORDER BY id $ASCDESCTYPE $limit");

	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		$nickname=$row['nickname'];
		$un=$row['username'];
		$pricecount=0;
		$ordercount=0;
		$khddzje=0;
		$khyfhje=0;
		$khyfk=0;
		$khwfk=0;
		$query1= mysqli_query($conn,"select * from price WHERE user='$un'");
			
		while ($row1=mysqli_fetch_assoc($query1)){
			$pricecount=$pricecount+1;
			$khddzje=$khddzje+$row1['price']*$row1['qty'];
			$order_id=$row1['order_id'];
			$query2= mysqli_query($conn,"select * from container_cache WHERE orderID='$order_id'");
			while ($row2=mysqli_fetch_assoc($query2)){
				$ordercount=$ordercount+1;
			}
			mysqli_free_result($query2);
			
			$query2= mysqli_query($conn,"select * from form14_fh_datalist WHERE order_id='$order_id'");
			while ($row2=mysqli_fetch_assoc($query2)){
				$shangpinbianhao=$row2['huohao'];
				$shizhuangshuliang=$row2['shizhuangshuliang'];
				$query3= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
				while ($row3=mysqli_fetch_assoc($query3)){
					$lianjiage=$row3['lianjiage'];
				}
				$khyfhje=$khyfhje+$shizhuangshuliang*$lianjiage;
				mysqli_free_result($query3);
			}
			mysqli_free_result($query2);


		}
		mysqli_free_result($query1);

		


		array_push($arr, array('count' => $count,'id' => $row['id'],'nickname' => $nickname,
		'ddgl' => $pricecount,'ddgs' => $ordercount,'khddzje' => $khddzje,'khyfhje' => $khyfhje,'khyfk' => $khyfk,'khwfk' => $khwfk
	));
	}
	mysqli_free_result($query);

	$json = json_encode((object) $arr);
	echo $json;

	mysqli_close($conn);

}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	
?>