<?php
 
 date_default_timezone_set('PRC');
 header('Access-Control-Allow-Origin:*');
 header("Access-Control-Allow-Credentials:true");
 header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
 header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
 header("Content-Type: text/html; charset=utf-8");//防止界面乱码

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8mb4');
//  $conn->set_charset("utf8mb4");

 if(isset($_SESSION['username'])){

	$data = $POST_['data'];
	$findtitle=$data[0]['title'];
	
	$sql = "delete from fktkxs"; 
	mysqli_query($conn, $sql);
	
	for ($i = 0; $i < count($data); $i++) {
		$logintime=date("Y-m-d H:i:s");

		$title=$data[$i]['title'];
		$tag=$data[$i]['tag'];
		$note= mysqli_real_escape_string($conn,$data[$i]['note']);
		

		$sql = "INSERT INTO fktkxs (title,tag,note,time)
		VALUES ('$title','$tag','$note','$logintime'
		)";
		mysqli_query($conn, $sql);
	}
	$arr = array ();
	array_push($arr, array('code' => 'add success'));
	$json = json_encode((object)$arr);
	echo $json;
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
