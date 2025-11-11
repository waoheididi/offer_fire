<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$data=$POST_['data'];
		$containercode=$POST_['containercode'];
		$counttime=0;
		//echo $data[0]["timeid"];

		$logintime=date("Y-m-d H:i:s", time());

		$sql = "delete from container_place where containercode='$containercode'"; 
		mysqli_query($conn, $sql);

		for ($i = 0; $i < count($data); $i++) {
			//$containercode=$data[$i]['containercode'];
			$meixiangshangpinrongliang=$data[$i]['meixiangshangpinrongliang'];
			$timeid=$data[$i]['timeid'];
			$producenumber=$data[$i]['producenumber'];
			$prodA=$data[$i]['prodA'];
			$content=$data[$i]['baozhuang'];
			$qty=$data[$i]['qty'];
			$qtym=$data[$i]['qtym'];
			$CBM=$data[$i]['cbm'];
			$ALLCBM=$data[$i]['allcbm'];
			$weight=$data[$i]['weight'];
			$allweight=$data[$i]['allweight'];
			$batch=$data[$i]['batch'];
			$storehouse=$data[$i]['storehouse'];
			$notes=$data[$i]['notes'];

			$sql = "INSERT INTO container_place (adduser,addtime,meixiangshangpinrongliang,containercode,timeid,producenumber,prodA,content,qty,qtym,CBM,ALLCBM,weight,allweight,batch,storehouse,notes)
			VALUES ('$user','$logintime','$meixiangshangpinrongliang','$containercode','$timeid','$producenumber','$prodA','$content','$qty','$qtym','$CBM','$ALLCBM','$weight','$allweight','$batch','$storehouse','$notes')";
			if(mysqli_query($conn, $sql)){
				$counttime=$counttime+1;
			}
		}
		
		if(count($data)==$counttime){

		
			$arr = array ();
			array_push($arr, array('code' => 'add container_place_add Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'add container_place_add Error'));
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