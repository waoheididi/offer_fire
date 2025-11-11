<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	if($_SESSION['level']==1) {
	
		$containercode = $POST_['containercode'];
		
		$query= mysqli_query($conn,"select * from form15_datalist WHERE containercode='$containercode'");
		if(!$query){
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
			$json = json_encode((object)$arr2);
			echo $json;
			mysqli_close($conn);
			exit();
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'ProductNumber' => $row['ProductNumber'],'LOT_ID' => $row['LOT_ID'],'Date_Manuf' => $row['Date_Manuf'],'Date_Test' => $row['Date_Test']
			,'container' => $row['containercode'],'Invoice' => $row['Invoice'],'Testing_Lab' => $row['Testing_Lab'],'order_id' => $row['order_id']));
		}
		mysqli_free_result($query);
		
		$json = json_encode((object)$arr);
		echo $json;
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>