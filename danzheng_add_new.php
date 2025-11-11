<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	$xiaoshouji = $POST_['xiaoshouji'];
	$zihuohao = $POST_['zihuohao'];
	$chanpinjibie = $POST_['chanpinjibie'];
	$chanpinguige = $POST_['chanpinguige'];
	$baozhuangrongqibiaoshi = $POST_['baozhuangrongqibiaoshi'];
	$chanpinweixiandengji = $POST_['chanpinweixiandengji'];
	$xianggui1 = $POST_['xianggui1'];
	$xianggui2 = $POST_['xianggui2'];
	$xianggui3 = $POST_['xianggui3'];
	$huanzhengweibao = $POST_['huanzhengweibao'];
	$ruigao = $POST_['ruigao'];
	$weibaozhenghao = $POST_['weibaozhenghao'];
	$zongxiangshu = $POST_['zongxiangshu'];
	$huanzhengshengyuxiangshu = $POST_['huanzhengshengyuxiangshu'];
	$huanzhengyouxiaoqi = $POST_['huanzhengyouxiaoqi'];
	$chukouguojia = $POST_['chukouguojia'];
	$shengchandanhao = $POST_['shengchandanhao'];
	$beizhu = $POST_['beizhu'];
	$youxiaoqi = $POST_['youxiaoqi'];
	$dapicihao = $POST_['dapicihao'];
	$ciqzhengshuneibubianhao = $POST_['ciqzhengshuneibubianhao'];
	$ciqhuanzhenghao = $POST_['ciqhuanzhenghao'];
	$chanpindaima = $POST_['chanpindaima'];
	//$chanpindalei = $POST_['chanpindalei'];
	//$chanpinxiaolei = $POST_['chanpinxiaolei'];
	//$danweizhongliang = $POST_['danweizhongliang'];
	//$danweitiji = $POST_['danweitiji'];
	//$jiage1 = $POST_['jiage1'];
	//$jiage2 = $POST_['jiage2'];
	$shangjianpihao = $POST_['shangjianpihao'];
	$shengchanchangjia = $POST_['shengchanchangjia'];

	
	$n_neibupicihao = $POST_['n_neibupicihao'];
	$n_shangjikucun = $POST_['n_shangjikucun'];
	$n_quandingdanxiadanshu = $POST_['n_quandingdanxiadanshu'];
	$n_xiaoshouzengliang = $POST_['n_xiaoshouzengliang'];
	$n_huibaijinshengchandanhao = $POST_['n_huibaijinshengchandanhao'];
	$n_shengchanjindu = $POST_['n_shengchanjindu'];
	$n_xiadanriqi = $POST_['n_xiadanriqi'];
	$n_shengchanqianjiantongguoriqi = $POST_['n_shengchanqianjiantongguoriqi'];
	$n_xiazhixiangdanriqi = $POST_['n_xiazhixiangdanriqi'];
	$n_weibaozhenghao = $POST_['n_weibaozhenghao'];
	$n_shengchanzhongjiantongguoriqi = $POST_['n_shengchanzhongjiantongguoriqi'];
	$n_shengchanhoujiantongguoriqi = $POST_['n_shengchanhoujiantongguoriqi'];
	$n_disanfangjianyanfangmingcheng = $POST_['n_disanfangjianyanfangmingcheng'];
	$n_disanfangjiancebaogaohao = $POST_['n_disanfangjiancebaogaohao'];
	$n_beizhu = $POST_['n_beizhu'];



	$query1= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$chanpindaima'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$chanpindalei=$row1['yibanleibie'];
		$chanpinxiaolei=$row1['chanpinliebie1'];
		$danweizhongliang=$row1['danweizhongliang'];
		$jiage1=$row1['lianjiage'];
		$danweitiji=$row1['danweitiji'];
	}
	mysqli_free_result($query1);
	$jiage2='0.00';
	$query1= mysqli_query($conn,"select * from priceofyear WHERE year='$xiaoshouji_old'");
	if (!$query1) {
		//exit('查询失败');
	}
	while ($row1 = mysqli_fetch_assoc($query1)) {
		$jiage2=$row1['price'];
	}
	mysqli_free_result($query1);

	
		
	$username =$_SESSION['username'];
	$sql = "INSERT INTO danzheng (username,xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui1,xianggui2,xianggui3,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu,youxiaoqi,jiage1,jiage2,dapicihao,ciqzhengshuneibubianhao,ciqhuanzhenghao,chanpindaima,chanpindalei,chanpinxiaolei,danweizhongliang,danweitiji,shangjianpihao,shengchanchangjia,n_neibupicihao,n_shangjikucun,n_quandingdanxiadanshu,n_xiaoshouzengliang,n_huibaijinshengchandanhao,n_shengchanjindu,n_xiadanriqi,n_shengchanqianjiantongguoriqi,n_xiazhixiangdanriqi,n_weibaozhenghao,n_shengchanzhongjiantongguoriqi,n_shengchanhoujiantongguoriqi,n_disanfangjianyanfangmingcheng,n_disanfangjiancebaogaohao,n_beizhu)
	VALUES ('$username','$xiaoshouji','$zihuohao','$chanpinjibie','$chanpinguige','$baozhuangrongqibiaoshi','$chanpinweixiandengji','$xianggui1','$xianggui2','$xianggui3',
	'$huanzhengweibao','$ruigao,'$weibaozhenghao','$zongxiangshu','$huanzhengshengyuxiangshu','$huanzhengyouxiaoqi','$chukouguojia','$shengchandanhao','$beizhu','$youxiaoqi',
	'$jiage1','$jiage2','$dapicihao','$ciqzhengshuneibubianhao','$ciqhuanzhenghao','$chanpindaima','$chanpindalei','$chanpinxiaolei','$danweizhongliang','$danweitiji','$shangjianpihao','$shengchanchangjia',
	'$n_neibupicihao','$n_shangjikucun','$n_quandingdanxiadanshu','$n_xiaoshouzengliang','$n_huibaijinshengchandanhao','$n_shengchanjindu','$n_xiadanriqi','$n_shengchanqianjiantongguoriqi',
	'$n_xiazhixiangdanriqi','$n_weibaozhenghao','$n_shengchanzhongjiantongguoriqi','$n_shengchanhoujiantongguoriqi','$n_disanfangjianyanfangmingcheng','$n_disanfangjiancebaogaohao','$n_beizhu')";
	mysqli_query($conn, $sql);

	
	if(mysqli_query($conn, $sql)){
		$id=mysqli_insert_id($conn);
		$arr = array ();
		array_push($arr, array('code' => 'danzheng_add success','id' => $id));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'danzheng_add error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
