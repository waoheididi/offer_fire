<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 //$order_id=$POST_['order_id'];
 //$query= mysqli_query($conn,"select * from container WHERE name='$container'");
 $query= mysqli_query($conn,"select * from container");

 if(!$query){
	exit('find error');
 }
 $buyer="";
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$oid=$row["orderID"];
	if($oid!=""){
		$query1= mysqli_query($conn,"select * from price WHERE order_id='$oid'");
		if(!$query1){
			//exit('find error');
		}
		while ($row1=mysqli_fetch_assoc($query1)){
			$buyer=$row1["user"]; 
		}
	}
	 array_push($arr, array('id' => $row['id'],'buyer' => $buyer,'adduser' => $row['adduser'],'addtime' => $row['addtime'],'containercode' => $row['containercode'],'containersize' => $row['containersize'],'orderID' => $row['orderID']));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>