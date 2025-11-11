<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $pname = $POST_['pname'];
 $find = false;
 
 $query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$pname'");
if(!$query){
	exit('find error');
}
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){
	$find=true;
	array_push($arr, array('code' => 'have product','1' => $row['shangpinmingcheng'],'2' => $row['id']));
}
 
if($find){
	$json = json_encode((object)$arr);
	echo $json;
}else{		
	$arr = array ();		
	array_push($arr, array('code' => 'not product'));
	$json = json_encode((object)$arr);
	echo $json;
}
mysqli_close($conn);

?>