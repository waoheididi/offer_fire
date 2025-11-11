<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	$title = $POST_['title'];
	$quantity = $POST_['quantity'];

	
	$query= mysqli_query($conn,"select * from basedata");
	while ($row=mysqli_fetch_assoc($query)){
		$prodA=$row['shangpinbianhao'];
		$sql = "INSERT INTO jhxds (prodA,title,quantity)
		VALUES ('$prodA','$title','$quantity')";
		mysqli_query($conn, $sql);
	}
	mysqli_free_result($query);
	
	$arr = array ();
	array_push($arr, array('code' => 'add success'));
	$json = json_encode((object)$arr);
	echo $json;
	
	// $sql = "INSERT INTO jhxds (prodA,title,quantity)
	// VALUES ('$prodA','$title','$quantity')";
	
	// if(mysqli_query($conn, $sql)){
	// 	// $id=mysqli_insert_id($conn);
	// 	$arr = array ();
	// 	// array_push($arr, array('code' => 'add success','id' => $id));
	// 	array_push($arr, array('code' => 'add success'));
	// 	$json = json_encode((object)$arr);
	// 	echo $json;
	// }else{
	// 	$arr = array ();
	// 	array_push($arr, array('code' => 'add error'));
	// 	$json = json_encode((object)$arr);
	// 	echo $json;
	// }
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
