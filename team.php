<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {

	$username=$_SESSION['username'];
	$salesoffice=$POST_['salesoffice'];
	$email=$POST_['email'];
	$youtube=$POST_['youtube'];
	$facebook=$POST_['facebook'];
	$twitter=$POST_['twitter'];
	$instagram=$POST_['instagram'];
	$tiktok=$POST_['tiktok'];
	$find=false;
	//$username="123";
	//$image=rand(100000,999999);

	$query= mysqli_query($conn,"select * from team WHERE salesoffice='$salesoffice'");
	if(!$query){
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
		$_id=$row['id'];
	}

	if($find){
		//mysqli_query($conn,"UPDATE team SET salesoffice='$salesoffice' WHERE id='$_id'");
		mysqli_query($conn,"UPDATE team SET email='$email' WHERE salesoffice='$salesoffice'");
		mysqli_query($conn,"UPDATE team SET youtube='$youtube' WHERE salesoffice='$salesoffice'");
		mysqli_query($conn,"UPDATE team SET facebook='$facebook' WHERE salesoffice='$salesoffice'");
		mysqli_query($conn,"UPDATE team SET twitter='$twitter' WHERE salesoffice='$salesoffice'");
		mysqli_query($conn,"UPDATE team SET instagram='$instagram' WHERE salesoffice='$salesoffice'");
		mysqli_query($conn,"UPDATE team SET tiktok='$tiktok' WHERE salesoffice='$salesoffice'");

	}else{
		$sql = "INSERT INTO team (username,salesoffice,email,facebook,youtube,twitter,instagram,tiktok)
				VALUES ('$username','$salesoffice','$email','$facebook','$youtube','$twitter','$instagram','$tiktok')";
				mysqli_query($conn, $sql);
	}

	$arr = array ();
	array_push($arr, array('code' => 'team Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>