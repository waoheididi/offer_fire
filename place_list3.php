<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $prodA = $POST_['prodA'];
 $producenumber = $POST_['producenumber'];
 

 $query= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$prodA' and producenumber='$producenumber'");

 if(!$query){
	//exit('find error');
 }
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	array_push($arr, array('estimatedtimeofcompletion' => $row['estimatedtimeofcompletion'],'updatetime' => $row['updatetime']));
 }
 $json = json_encode((object)$arr);
 echo $json;
 mysqli_free_result($query);
 
 mysqli_close($conn);

?>