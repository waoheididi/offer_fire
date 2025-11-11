<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$order_id=$POST_['order_id'];
		$username1=$_SESSION['username'];
		$status=0;
		$username2=$POST_['username2'];
		$title=$POST_['title'];
		$note=$POST_['note'];
		$ps=$POST_['ps'];
		$selectproduct=$POST_['selectproduct'];
		$productqty=$POST_['productqty'];

		//$arr_id = explode(',', $selectproduct);
		
		$logintime=date("Y-m-d H:i:s", time());
		
		$sql = "INSERT INTO message (order_id,username1,username2,time,status,title,note,ps,selectproduct,productqty)
		VALUES ('$order_id','$username1','$username2','$logintime','$status','$title','$note','$ps','$selectproduct','$productqty')";
		mysqli_query($conn, $sql);

		
		
		$arr = array ();
		array_push($arr, array('code' => 'send message Success','order_id' => $order_id));
		$json = json_encode((object)$arr);
		echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>