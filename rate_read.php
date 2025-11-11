<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
		
	$order_id =$POST_['order_id'];
	$find=false;

	$query= mysqli_query($conn,"select * from rate WHERE order_id='$order_id'");	
	if(!$query){
		exit('查询失败');
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
		array_push($arr, array('id' => $row['id'],'order_id' => $row['order_id'],'type' => $row['type'],'date' => $row['date'],'measurement' => $row['measurement'],'weight' => $row['weight'],'status' => $row['status'],'rate' => $row['rate'],'money' => $row['money']));
	}
	if($find){
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'not data'));
		$json = json_encode((object)$arr);
		echo $json;
	}

	mysqli_close($conn);

?>