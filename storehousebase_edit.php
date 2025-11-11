<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$mode=$POST_['mode'];

		$_id=$POST_['_id'];

		if($mode==0){
			$sql = "delete from storehouse_base where id='$_id'"; 
			mysqli_query($conn, $sql);

			$arr = array ();
			array_push($arr, array('code' => 'remove Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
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
		
			mysqli_query($conn, "UPDATE storehouse_base SET level='$level' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET building='$building' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET door='$door' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET zone='$zone' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET town='$town' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET size='$size' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET note='$note' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET name='$name' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET fullname='$fullname' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET contact='$contact' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET phone='$phone' WHERE id='$_id'");
			mysqli_query($conn, "UPDATE storehouse_base SET address='$address' WHERE id='$_id'");

			$arr = array ();
			array_push($arr, array('code' => 'edit Success'));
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