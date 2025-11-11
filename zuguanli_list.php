<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
		$query= mysqli_query($conn,"select DISTINCT mingcheng from zuguanli");
		
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			
			$mingcheng=$row['mingcheng'];
			$query1= mysqli_query($conn,"select * from zuguanli where mingcheng='$mingcheng'");
			
			if(!$query1){
				// exit('find error');
			}
			$arr1 = array ();
			while ($row1=mysqli_fetch_assoc($query1)){
				array_push($arr1, $row1['luyou_id']);
			}
			array_push($arr, array('mingcheng' => $row['mingcheng'],'id' => $arr1));
			mysqli_free_result($query1);

		}
		mysqli_free_result($query);


		$json = json_encode($arr);
		echo $json;
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>