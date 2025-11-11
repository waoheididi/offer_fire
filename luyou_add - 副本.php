<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');



if($_SESSION['level']==1) {
	

	if (isset($_SESSION['username'])) {

		$lujing = $POST_['lujing'];
		$mingcheng = $POST_['mingcheng'];
		$zujian = $POST_['zujian'];
		$curl=$POST_['curl'];
		$parent_id=$POST_['parent_id'];
		$index_id=$POST_['index_id'];
		$hidden = $POST_['hidden'];

		$logintime = date("Y-m-d H:i:s", time());
		
		$sql = "INSERT INTO zuguanli (lujing,mingcheng,zujian,curl,parent_id,index_id,hidden,time)
		VALUES ('$lujing','$mingcheng','$zujian','$curl','$parent_id','$index_id','$hidden','$logintime')";
		
		if(mysqli_query($conn, $sql)){
			$id=mysqli_insert_id($conn);
			$arr = array ();
			array_push($arr, array('code' => 'luyou_add success','id' => $id));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'luyou_add error'));
			$json = json_encode((object)$arr);
			echo $json;
		}
			
		exit;
	} else {
		$arr = array();
		array_push($arr, array('code' => 'Login error'));
		$json = json_encode((object) $arr);
		echo $json;
	}
}else{
	$arr = array ();
	array_push($arr, array('code' => 'userlevel error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>