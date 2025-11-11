<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 
if($_SESSION['level']==1) {
	

	if(isset($_SESSION['username'])){

		$_id = $POST_['id'];
		$lujing = $POST_['lujing'];
		$mingcheng = $POST_['mingcheng'];
		$zujian = $POST_['zujian'];
		$parent_id=$POST_['parent_id'];
		$index_id=$POST_['index_id'];
		$hidden = $POST_['hidden'];
	
		$logintime = date("Y-m-d H:i:s", time());
	
		mysqli_query($conn,"UPDATE luyoubiao SET lujing='$lujing' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET mingcheng='$mingcheng' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET zujian='$zujian' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET parent_id='$parent_id' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET index_id='$index_id' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET hidden='$hidden' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE luyoubiao SET time='$logintime' WHERE id='$_id'");
					
					
		$arr = array ();
		array_push($arr, array('code' => 'buyer_edit success'));
		$json = json_encode((object)$arr);
		echo $json;
		 
	 }else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
	 }
}else{
	$arr = array ();
	array_push($arr, array('code' => 'userlevel error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>