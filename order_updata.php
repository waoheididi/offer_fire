<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$order_id = $POST_['order_id'];
	$dbsx = $POST_['dbsx'];
	$htqdzt = $POST_['htqdzt'];
	$date1 = $POST_['date1'];
	$date2 = $POST_['date2'];


	$ASCDESCTYPE="DESC";
	$selectdbnum = 0;
	$find=0;
	$msg='';

		if($date1!=""){
			mysqli_query($conn, "UPDATE price SET date1='$date1' WHERE order_id='$order_id'");
		}
		if($date2!=""){
			mysqli_query($conn, "UPDATE price SET date2='$date2' WHERE order_id='$order_id'");
		}
		
		$query= mysqli_query($conn,"select * from orderid_dbsx WHERE  order_id='$order_id' ORDER BY id $ASCDESCTYPE");
	
		$arr = array ();

		if(!$query){
			$find=1;
			//exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			mysqli_query($conn, "UPDATE orderid_dbsx SET dbsx='$dbsx' WHERE order_id='$order_id'");
			mysqli_query($conn, "UPDATE orderid_dbsx SET htqdzt='$htqdzt' WHERE order_id='$order_id'");
			$msg='更新成功';
		}
		mysqli_free_result($query);
		
		if($find==0){
			$sql = "INSERT INTO orderid_dbsx (order_id,dbsx,htqdzt)
			VALUES ('$order_id','$dbsx','$htqdzt')";
			if(mysqli_query($conn, $sql)){
				$msg='写入成功';
			}
		}
		$arr['msg']=$msg;
		$json = json_encode($arr);
		echo $json;
		
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode($arr);
	echo $json;
}
?>