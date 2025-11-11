<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $prodA = $POST_['prodA'];
 
 $ASCDESCTYPE="DESC";

 $query= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA' ORDER BY id $ASCDESCTYPE");

 if(!$query){
	exit('find error');
 }
 $qty=0;
 while ($row=mysqli_fetch_assoc($query)){
	 $qty=$qty+$row['quantity'];
 }
 $arr = array ();
 array_push($arr, array('code' => 'getquantity','quantity' => $qty));

	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>