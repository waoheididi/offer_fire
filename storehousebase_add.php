<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$level=$POST_['level'];
		$building=$POST_['building'];
		$door=$POST_['door'];
		$zone=$POST_['zone'];
		$town=$POST_['town'];
		$size=$POST_['size'];
		$note=$POST_['note'];
		$name=$POST_['name'];
		$fullname=$POST_['fullname'];
		$contact=$POST_['contact'];
		$phone=$POST_['phone'];
		$address=$POST_['address'];
		
		$sql = "INSERT INTO storehouse_base (name,fullname,contact,phone,address,level,building,door,zone,town,size,note)
		VALUES ('$name','$fullname','$contact','$phone','$address','$level','$building','$door','$zone','$town','$size','$note')";
		mysqli_query($conn, $sql);
		
		$arr = array ();
		array_push($arr, array('code' => 'add Success'));
		$json = json_encode((object)$arr);
		echo $json;
		
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>