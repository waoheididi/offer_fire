<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];
		$container=$POST_['container'];
		$measurement=$POST_['measurement'];
		$logintime=date("Y-m-d H:i:s", time());
		$find=false;

		$query= mysqli_query($conn,"select * from container WHERE container='$container'");

		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
	 
		if($find){

			$arr = array ();
			array_push($arr, array('code' => 'have containername'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$sql = "INSERT INTO container (adduser,name,measurement,time)
			VALUES ('$user','$container','$measurement','$logintime')";
			mysqli_query($conn, $sql);
			
			$arr = array ();
			array_push($arr, array('code' => 'add container Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>