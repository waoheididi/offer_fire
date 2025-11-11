<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 mysqli_query($conn,"UPDATE basedata SET danweichicun='0' WHERE danweichicun='N/A'");
 
 mysqli_close($conn);

?>