<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$_id =$POST_['id'];
	$data=$POST_['data'];
	
	//mysqli_query($conn, "UPDATE weibaozheng SET xiaoshouji='$data[xiaoshouji]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET bianhao='$data[bianhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET weibaozhenghao='$data[weibaozhenghao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET weibao_g='$data[weibao_g]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET zongxiangshu='$data[zongxiangshu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET shengyuxiangshu='$data[shengyuxiangshu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET A='$data[1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET B='$data[2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET C='$data[3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET D='$data[4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET E='$data[5]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET F='$data[6]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET G='$data[7]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET H='$data[8]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE weibaozheng SET youxiaoqi='$data[youxiaoqi]' WHERE id='$_id'");
			
	$arr = array ();
	array_push($arr, array('code' => 'product_edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>