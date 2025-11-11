<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 
	
	$order_id = $POST_['order_id'];
	
	$query= mysqli_query($conn,"select * FROM price WHERE order_id='$order_id' limit 1");
	if(!$query){
	}
	while ($row=mysqli_fetch_assoc($query)){
			$arr = array ();
			array_push($arr, array('code' => 'orderusername','username' => $row['user']));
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