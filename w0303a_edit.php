<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$data=$POST_['data'];
	$_id=$POST_['_id'];
	
	
	$sql = "delete from w0303a where id='$_id'"; 
	if(mysqli_query($conn, $sql)){
		for ($i = 0; $i < count($data); $i++) {
			$logintime=date("Y-m-d H:i:s");

			$var1=$data[$i]['chanpindaima'];
			$var2=$data[$i]['baozhuang'];
			$var3=$data[$i]['huanzhengpingdanhao'];
			$var4=$data[$i]['shangpinxuhao'];
			$var5=$data[$i]['chukouguo'];
			$var6=$data[$i]['hunhebaoshangpinxuhao'];
			$var7=$data[$i]['huohao'];
			$var8=$data[$i]['chanpindalei'];
			$var9=$data[$i]['chanpinxiaolei'];
			$var10=$data[$i]['chanpinjibie'];
			$var11=$data[$i]['chanpinguige'];
			$var12=$data[$i]['chukoupihao'];
			$var13=$data[$i]['shengchanqiye'];
			$var14=$data[$i]['meibaoshuliang'];
			$var15=$data[$i]['danwei'];
				
			$sql = "INSERT INTO w0303a (time,chanpindaima,baozhuang,huanzhengpingdanhao,shangpinxuhao,chukouguo,hunhebaoshangpinxuhao,huohao,chanpindalei,chanpinxiaolei,chanpinjibie,chanpinguige,chukoupihao,shengchanqiye,meibaoshuliang,danwei)
			VALUES ('$logintime',
			'$var1','$var2','$var3','$var4','$var5','$var6','$var7','$var8','$var9','$var10',
			'$var11','$var12','$var13','$var14','$var15'
			)";
			mysqli_query($conn, $sql);
		
		
	}
	}




			
	$arr = array ();
	array_push($arr, array('code' => 'edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>