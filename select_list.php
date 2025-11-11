<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
		
		$arr = array ();
		$query1= mysqli_query($conn,"select * from basedata1");
		if(!$query1){
			exit('查询失败');
		}
		while ($row1=mysqli_fetch_assoc($query1)){
			array_push($arr, array('id' => $row1['id'],'type' => $row1['type'],'name' => $row1['name']));
		}
		
			
		$json = json_encode((object)$arr);
		echo $json;
		
		mysqli_close($conn);

?>