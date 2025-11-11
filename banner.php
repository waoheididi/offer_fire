<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		
		$username=$_SESSION['username'];
		$type=$POST_['type'];
		$arr_id=$POST_['arr_id'];
		$find=false;
		

		$query= mysqli_query($conn,"select * from banner WHERE type='$type'");

		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
	 
		if($find){
			mysqli_query($conn,"UPDATE banner SET arr_id='$arr_id' WHERE type='$type'");
		}else{
			$sql = "INSERT INTO banner (type,arr_id,username)
			VALUES ('$type','$arr_id','$username')";
			mysqli_query($conn, $sql);
			
		}
		$arr = array ();
		array_push($arr, array('code' => 'banner Success'));
		$json = json_encode((object)$arr);
		echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>