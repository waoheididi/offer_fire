<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	$data = $POST_['data'];
	
	$shangpinxuhao=$POST_['shangpinxuhao'];
	$hunhebaoshangpinxuhao=$POST_['hunhebaoshangpinxuhao'];
	$chukoupihao=$POST_['chukoupihao'];
	$shengchanqiye=$POST_['shengchanqiye'];
	$huohao=$POST_['huohao'];

	// huohao,zihuohao,zihuohaocpms,
	// hhbhl,dbdxhl,dwyhl,
	// tzgg,cpgg,zwxgms,
	// ywxgms,zpjyxyq,bzysyq,
	// xgsj,ex,cpdlCiq,
	// cpxlCiq,cplbCiq,cpggCiq

	$logintime=date("Y-m-d H:i:s");
	$shangpinxuhao=$data[$i]['shangpinxuhao'];
	$hunhebaoshangpinxuhao=$data[$i]['hunhebaoshangpinxuhao'];
	$chukoupihao=$data[$i]['chukoupihao'];
	$shengchanqiye=$data[$i]['shengchanqiye'];
		
	$query= mysqli_query($conn,"select * from zihuohao_biao WHERE huohao='$huohao'");
	while ($row = mysqli_fetch_assoc($query)) {
		
		$zihuohao=$data['zihuohao'];
		$zihuohaocpms=$data['zihuohaocpms'];
		$hhbhl=$data['hhbhl'];
		$dbdxhl=$data['dbdxhl'];
		$tzgg=$data['tzgg'];
		$cpgg=$data['cpgg'];
		$zwxgms=$data['zwxgms'];
		$ywxgms=$data['ywxgms'];
		$zpjyxyq=$data['zpjyxyq'];
		$bzysyq=$data['bzysyq'];
		$xgsj=$data['xgsj'];
		$ex=$data['ex'];


		$chanpindalei=$row['cpdlCiq'];
		$chanpinxiaolei=$row['cpxlCiq'];
		$chanpinjibie=$row['cplbCiq'];
		$cpggCiq=$row['chanpinguige'];
		$danwei=$row['dwyhl'];

	}
	mysqli_free_result($query);

	$sql = "INSERT INTO w0303a (time,chanpindaima,baozhuang,huanzhengpingdanhao,shangpinxuhao,chukouguo,hunhebaoshangpinxuhao,huohao,chanpindalei,chanpinxiaolei,chanpinjibie,chanpinguige,chukoupihao,shengchanqiye,meibaoshuliang,danwei)
	VALUES ('$logintime',
	'$chanpindaima','$baozhuang','$huanzhengpingdanhao',
	'$shangpinxuhao','$chukouguo','$hunhebaoshangpinxuhao',
	'$huohao','$chanpindalei','$chanpinxiaolei',
	'$chanpinjibie','$chanpinguige','$chukoupihao',
	'$shengchanqiye','$meibaoshuliang','$danwei')";
	if(mysqli_query($conn, $sql)){
				$arr = array ();
				array_push($arr, array('code' => 'add success'));
				$json = json_encode((object)$arr);
				echo $json;
	}else{
				$arr = array ();
				array_push($arr, array('code' => 'add error'));
				$json = json_encode((object)$arr);
				echo $json;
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
