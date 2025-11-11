<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$data=$POST_['data'];
	
	$_id=$data['_id'];
	// $zihuohao=$data['zihuohao'];
	// $zihuohaocpms=$data['zihuohaocpms'];
	// $hhbhl=$data['hhbhl'];
	// $dbdxhl=$data['dbdxhl'];
	// $dwyhl=$data['dwyhl'];
	// $tzgg=$data['tzgg'];
	// $cpgg=$data['cpgg'];
	// $zwxgms=$data['zwxgms'];
	// $ywxgms=$data['ywxgms'];
	// $zpjyxyq=$data['zpjyxyq'];
	// $bzysyq=$data['bzysyq'];
	// $xgsj=$data['xgsj'];
	// $ex=$data['ex'];

	mysqli_query($conn, "UPDATE zihuohao_biao SET zihuohao='$data[zihuohao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET zihuohaocpms='$data[zihuohaocpms]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET hhbhl='$data[hhbhl]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET dbdxhl='$data[dbdxhl]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET dwyhl='$data[dwyhl]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET tzgg='$data[tzgg]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET cpgg='$data[cpgg]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET zwxgms='$data[zwxgms]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET ywxgms='$data[ywxgms]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET zpjyxyq='$data[zpjyxyq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET bzysyq='$data[bzysyq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET xgsj='$data[xgsj]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET ex='$data[ex]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET cpdlCiq='$data[cpdlCiq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET cpxlCiq='$data[cpxlCiq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET cplbCiq='$data[cplbCiq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE zihuohao_biao SET cpggCiq='$data[cpggCiq]' WHERE id='$_id'");
	if($data['shangpinxuhao']!=null){
		mysqli_query($conn, "UPDATE zihuohao_biao SET shangpinxuhao='$data[shangpinxuhao]' WHERE id='$_id'");
	}
	if($data['hunhebaoshangpinxuhao']!=null){
		mysqli_query($conn, "UPDATE zihuohao_biao SET hunhebaoshangpinxuhao='$data[hunhebaoshangpinxuhao]' WHERE id='$_id'");
	}
	if($data['chukoupihao']!=null){
		mysqli_query($conn, "UPDATE zihuohao_biao SET chukoupihao='$data[chukoupihao]' WHERE id='$_id'");
	}
	if($data['shengchanqiye']!=null){
		mysqli_query($conn, "UPDATE zihuohao_biao SET shengchanqiye='$data[shengchanqiye]' WHERE id='$_id'");
	}

			
	$arr = array ();
	array_push($arr, array('code' => 'zihuohao_edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>