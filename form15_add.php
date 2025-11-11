<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];
	
	
	$containercode = $POST_['containercode'];
	$order_id = $POST_['order_id'];
	$ProductNumber=$POST_['ProductNumber'];
	$LOT_ID=$POST_['LOT_ID'];
	$Date_Manuf=$POST_['Date_Manuf'];
	$Date_Test=$POST_['Date_Test'];
	$Invoice=$POST_['Invoice'];
	$Testing_Lab=$POST_['Testing_Lab'];
	
	
	$order_id_ = explode(',', $order_id);
	$ProductNumber_ = explode(',', $ProductNumber);
	$LOT_ID_ = explode(',', $LOT_ID);
	$Date_Manuf_ = explode(',', $Date_Manuf);
	$Date_Test_ = explode(',', $Date_Test);
	$Invoice_ = explode(',', $Invoice);
	$Testing_Lab_ = explode(',', $Testing_Lab);
	
	$sql = "delete from form15_datalist WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	for ($i = 0; $i < count($ProductNumber_); $i++) {
		$order_id_a = $order_id_[$i];
		$ProductNumber_a=$ProductNumber_[$i];
		$LOT_ID_a=$LOT_ID_[$i];
		$Date_Manuf_a=$Date_Manuf_[$i];
		$Date_Test_a=$Date_Test_[$i];
		$Invoice_a=$Invoice_[$i];
		$Testing_Lab_a=$Testing_Lab_[$i];
	

		$sql = "INSERT INTO form15_datalist (ProductNumber,LOT_ID,Date_Manuf,Date_Test,Invoice,Testing_Lab,containercode,order_id)
		VALUES ('$ProductNumber_a','$LOT_ID_a','$Date_Manuf_a','$Date_Test_a','$Invoice_a','$Testing_Lab_a','$containercode','$order_id_a')";
		mysqli_query($conn, $sql);
	}
		
	$arr = array ();
	array_push($arr, array('code' => 'add Success'));
	$json = json_encode((object)$arr);
	echo $json;

}else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
 }

?>