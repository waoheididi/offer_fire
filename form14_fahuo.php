<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];
	
	$containercode = $POST_['containercode'];
	$query= mysqli_query($conn,"select * from form14 WHERE containercode='$containercode'");
	
	$sql = "delete from form14_fh where containercode='$containercode'"; 
	mysqli_query($conn, $sql);

	while ($row=mysqli_fetch_assoc($query)){
		$bianhao=$row['bianhao'];
		$shenqingshijian=$row['shenqingshijian'];
		$lianxidianhua=$row['lianxidianhua'];
		$shenqingdanwei=$row['shenqingdanwei'];
		$fahuoren=$row['fahuoren'];
		$zongjine=$row['zongjine'];
		$shenbaozongshuliang=$row['shenbaozongshuliang'];
		$nizhuangzongshuliang=$row['nizhuangzongshuliang'];
		$shizhuangshuliang=$row['shizhuangshuliang'];
		$zongtiji=$row['zongtiji'];
		$zongmaozhong=$row['zongmaozhong'];
		$mendianpaichechehao=$row['mendianpaichechehao'];
		$dingcangbianhao=$row['dingcangbianhao'];
		$chuangongsi=$row['chuangongsi'];
		$guixing=$row['guixing'];
		$chuanqi=$row['chuanqi'];
		$mudigang=$row['mudigang'];
		$chukouguojia=$row['chukouguojia'];
		$jizhuangxinaghao=$row['jizhuangxinaghao'];
		$fengzhihao=$row['fengzhihao'];
		$guanyuan=$row['guanyuan'];
		$shizhuangshijian=$row['shizhuangshijian'];
		$fengweihuohao=$row['fengweihuohao'];
		$baizhu1=$row['baizhu1'];
		$baizhu2=$row['baizhu2'];
		$baizhu3=$row['baizhu3'];
		$baizhu4=$row['baizhu4'];
		$baizhu5=$row['baizhu5'];
		$baizhu6=$row['baizhu6'];
		$baizhu7=$row['baizhu7'];
		$baizhu8=$row['baizhu8'];

		$sql = "INSERT INTO form14_fh (bianhao,shenqingshijian,lianxidianhua,shenqingdanwei,fahuoren,zongjine,shenbaozongshuliang,nizhuangzongshuliang,shizhuangshuliang,zongtiji,zongmaozhong,mendianpaichechehao,dingcangbianhao,chuangongsi,guixing,chuanqi,mudigang,chukouguojia,jizhuangxinaghao,fengzhihao,guanyuan,shizhuangshijian,fengweihuohao,baizhu1,baizhu2,baizhu3,baizhu4,baizhu5,baizhu6,baizhu7,baizhu8,containercode)
		VALUES ('$bianhao','$shenqingshijian','$lianxidianhua','$shenqingdanwei','$fahuoren','$zongjine','$shenbaozongshuliang','$nizhuangzongshuliang','$shizhuangshuliang','$zongtiji','$zongmaozhong','$mendianpaichechehao','$dingcangbianhao','$chuangongsi','$guixing','$chuanqi','$mudigang','$chukouguojia','$jizhuangxinaghao','$fengzhihao','$guanyuan','$shizhuangshijian','$fengweihuohao','$baizhu1','$baizhu2','$baizhu3','$baizhu4','$baizhu5','$baizhu6','$baizhu7','$baizhu8','$containercode')";
		mysqli_query($conn, $sql);
	}
	mysqli_free_result($query);

	
	

	$query= mysqli_query($conn,"select * from form14_datalist WHERE containercode='$containercode'");
		
	$sql = "delete from form14_fh_datalist where containercode='$containercode'"; 
	mysqli_query($conn, $sql);

	while ($row=mysqli_fetch_assoc($query)){

		$huanzhengdanhao=$row['huanzhengdanhao'];
		$huohao=$row['huohao'];
		$zihuohao=$row['zihuohao'];
		$chanpindalei=$row['chanpindalei'];
		$chanpinxiaolei=$row['chanpinxiaolei'];
		$chanpinjibie=$row['chanpinjibie'];
		$chanpinguige=$row['chanpinguige'];
		$hanlinag=$row['hanlinag'];
		$chukoupihao=$row['chukoupihao'];
		$shenbaoshuliang=$row['shenbaoshuliang'];
		$maozhong=$row['maozhong'];
		$guojiweiguibiaojijipihao=$row['guojiweiguibiaojijipihao'];
		$lianheguobiaohaoyunshuweixiandengji=$row['lianheguobiaohaoyunshuweixiandengji'];
		$xianggui=$row['xianggui'];
		$nizhuangshuliang=$row['nizhuangshuliang'];
		$shizhuangshuliang=$row['shizhuangshuliang'];
		$beizhu=$row['beizhu'];
		$weibaozhenghao=$row['weibaozhenghao'];
		$danjiantiji=$row['danjiantiji'];
		$zongtiji=$row['zongtiji'];
		$zhixiangpici=$row['zhixiangpici'];
		$order_id=$row['order_id'];
		

		$sql = "INSERT INTO form14_fh_datalist (huanzhengdanhao,huohao,zihuohao,chanpindalei,chanpinxiaolei,chanpinjibie,chanpinguige,hanlinag,chukoupihao,shenbaoshuliang,maozhong,guojiweiguibiaojijipihao,lianheguobiaohaoyunshuweixiandengji,xianggui,nizhuangshuliang,shizhuangshuliang,beizhu,weibaozhenghao,danjiantiji,zongtiji,zhixiangpici,containercode,order_id)
		VALUES ('$huanzhengdanhao','$huohao','$zihuohao','$chanpindalei','$chanpinxiaolei','$chanpinjibie','$chanpinguige','$hanlinag','$chukoupihao','$shenbaoshuliang','$maozhong','$guojiweiguibiaojijipihao','$lianheguobiaohaoyunshuweixiandengji','$xianggui','$nizhuangshuliang','$shizhuangshuliang','$beizhu','$weibaozhenghao','$danjiantiji','$zongtiji','$zhixiangpici','$containercode','$order_id')";
		mysqli_query($conn, $sql);
	}
	

	mysqli_free_result($query);
	
	
	
	mysqli_query($conn, "UPDATE container SET containerstatus='delivered' WHERE containercode='$containercode'");
		
	$arr = array ();
	array_push($arr, array('code' => 'fahuo Success'));
	$json = json_encode((object)$arr);
	echo $json;

}else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
 }

?>