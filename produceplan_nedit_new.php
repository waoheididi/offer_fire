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
	
	$xiaoshouji=$data['xiaoshouji'];
	
	
	mysqli_query($conn, "UPDATE danzheng SET shangjianpihao='$data[shangjianpihao]' WHERE xiaoshouji='$data[xiaoshouji]' and chanpindaima='$data[chanpindaima]' and guanlian='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ciqzhengshuneibubianhao='$data[ciqzhengshuneibubianhao]' WHERE xiaoshouji='$data[xiaoshouji]' and chanpindaima='$data[chanpindaima]' and guanlian='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET ciqhuanzhenghao='$data[ciqhuanzhenghao]' WHERE xiaoshouji='$data[xiaoshouji]' and chanpindaima='$data[chanpindaima]' and guanlian='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET shengchanchangjia='$data[shengchanchangjia]' WHERE xiaoshouji='$data[xiaoshouji]' and chanpindaima='$data[chanpindaima]' and guanlian='$_id'");
	mysqli_query($conn, "UPDATE danzheng SET dapicihao='$data[n_neibupicihao]' WHERE xiaoshouji='$data[xiaoshouji]' and chanpindaima='$data[chanpindaima]' and guanlian='$_id'");
	
	//mysqli_query($conn, "UPDATE productionschedule_n SET xiaoshouji='$data[xiaoshouji]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET dapicihao='$data[dapicihao]' WHERE id='$_id'");
	//mysqli_query($conn, "UPDATE productionschedule_n SET chanpindaima='$data[chanpindaima]' WHERE id='$_id'");
	//mysqli_query($conn, "UPDATE productionschedule_n SET chanpinmingcheng='$data[chanpinmingcheng]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET hanliang='$data[hanliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET shengchandanhao='$data[shengchandanhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET shengchanshuliang='$data[shengchanshuliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET shengchanchangjia='$data[shengchanchangjia]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET jihuabaozhuangshuliang='$data[jihuabaozhuangshuliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET shijiwanchengshijian='$data[shijiwanchengshijian]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET zhuangtai='$data[zhuangtai]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET zijian='$data[zijian]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET disanfangjianyan='$data[disanfangjianyan]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET jiancejieguo='$data[jiancejieguo]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET shangjianpihao='$data[shangjianpihao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET ciqzhengshuneibubianhao='$data[ciqzhengshuneibubianhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET ciqhuanzhenghao='$data[ciqhuanzhenghao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET yujiwanchengshijian='$data[yujiwanchengshijian]' WHERE id='$_id'");
	
	mysqli_query($conn, "UPDATE productionschedule_n SET n_quandingdanxiadanshu='$data[n_quandingdanxiadanshu]' WHERE id='$_id'");
	
	mysqli_query($conn, "UPDATE productionschedule_n SET n_neibupicihao='$data[n_neibupicihao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_shangjikucun='$data[n_shangjikucun]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_xiaoshouzengliang='$data[n_xiaoshouzengliang]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_huibaijinshengchandanhao='$data[n_huibaijinshengchandanhao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_shengchanjindu='$data[n_shengchanjindu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_xiadanriqi='$data[n_xiadanriqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_shengchanqianjiantongguoriqi='$data[n_shengchanqianjiantongguoriqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_xiazhixiangdanriqi='$data[n_xiazhixiangdanriqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_weibaozhenghao='$data[n_weibaozhenghao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_shengchanzhongjiantongguoriqi='$data[n_shengchanzhongjiantongguoriqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_disanfangjianyanfangmingcheng='$data[n_disanfangjianyanfangmingcheng]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_shengchanhoujiantongguoriqi='$data[n_shengchanhoujiantongguoriqi]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_disanfangjiancebaogaohao='$data[n_disanfangjiancebaogaohao]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET yujiwanchengshijian='$data[yujiwanchengshijian]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_beizhu='$data[n_beizhu]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_hbjscdh='$data[n_hbjscdh]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_sczt='$data[n_sczt]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_xzxdrq='$data[n_xzxdrq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_dhjytgrq='$data[n_dhjytgrq]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE productionschedule_n SET n_dsfjymc='$data[n_dsfjymc]' WHERE id='$_id'");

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


	//xiaoshouji，dapicihao，chanpindaima，chanpinmingcheng，hanliang，shengchandanhao，shengchanshuliang，shengchanchangjia，jihuabaozhuangshuliang，yujiwanchengshijian，shijiwanchengshijian，zhuangtai，zijian，disanfangjianyan，jiancejieguo，shangjianpihao，ciqzhengshuneibubianhao，ciqhuanzhenghao		


?>