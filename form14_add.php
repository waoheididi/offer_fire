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
	$bianhao=$POST_['bianhao'];
	$shenqingshijian=$POST_['shenqingshijian'];
	$lianxidianhua=$POST_['lianxidianhua'];
	$shenqingdanwei=$POST_['shenqingdanwei'];
	$fahuoren=$POST_['fahuoren'];
	$zongjine=$POST_['zongjine'];
	$shenbaozongshuliang=$POST_['shenbaozongshuliang'];
	$nizhuangzongshuliang=$POST_['nizhuangzongshuliang'];
	$shizhuangshuliang=$POST_['shizhuangshuliang'];
	$zongtiji=$POST_['zongtiji'];
	$zongmaozhong=$POST_['zongmaozhong'];
	$mendianpaichechehao=$POST_['mendianpaichechehao'];
	$dingcangbianhao=$POST_['dingcangbianhao'];
	$chuangongsi=$POST_['chuangongsi'];
	$guixing=$POST_['guixing'];
	$chuanqi=$POST_['chuanqi'];
	$mudigang=$POST_['mudigang'];
	$chukouguojia=$POST_['chukouguojia'];
	$jizhuangxinaghao=$POST_['jizhuangxinaghao'];
	$fengzhihao=$POST_['fengzhihao'];
	$guanyuan=$POST_['guanyuan'];
	$shizhuangshijian=$POST_['shizhuangshijian'];
	$fengweihuohao=$POST_['fengweihuohao'];
	$baizhu1=$POST_['baizhu1'];
	$baizhu2=$POST_['baizhu2'];
	$baizhu3=$POST_['baizhu3'];
	$baizhu4=$POST_['baizhu4'];
	$baizhu5=$POST_['baizhu5'];
	$baizhu6=$POST_['baizhu6'];
	$baizhu7=$POST_['baizhu7'];
	$baizhu8=$POST_['baizhu8'];
	
	$sql = "delete from form14 WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	
	$sql = "INSERT INTO form14 (bianhao,shenqingshijian,lianxidianhua,shenqingdanwei,fahuoren,zongjine,shenbaozongshuliang,nizhuangzongshuliang,shizhuangshuliang,zongtiji,zongmaozhong,mendianpaichechehao,dingcangbianhao,chuangongsi,guixing,chuanqi,mudigang,chukouguojia,jizhuangxinaghao,fengzhihao,guanyuan,shizhuangshijian,fengweihuohao,baizhu1,baizhu2,baizhu3,baizhu4,baizhu5,baizhu6,baizhu7,baizhu8,containercode)
	VALUES ('$bianhao','$shenqingshijian','$lianxidianhua','$shenqingdanwei','$fahuoren','$zongjine','$shenbaozongshuliang','$nizhuangzongshuliang','$shizhuangshuliang','$zongtiji','$zongmaozhong','$mendianpaichechehao','$dingcangbianhao','$chuangongsi','$guixing','$chuanqi','$mudigang','$chukouguojia','$jizhuangxinaghao','$fengzhihao','$guanyuan','$shizhuangshijian','$fengweihuohao','$baizhu1','$baizhu2','$baizhu3','$baizhu4','$baizhu5','$baizhu6','$baizhu7','$baizhu8','$containercode')";
	mysqli_query($conn, $sql);

	
	$order_id = $POST_['order_id'];
	$huanzhengdanhao=$POST_['huanzhengdanhao'];
	$huohao=$POST_['huohao'];
	$zihuohao=$POST_['zihuohao'];
	$chanpindalei=$POST_['chanpindalei'];
	$chanpinxiaolei=$POST_['chanpinxiaolei'];
	$chanpinjibie=$POST_['chanpinjibie'];
	$chanpinguige=$POST_['chanpinguige'];
	$hanlinag=$POST_['hanlinag'];
	$chukoupihao=$POST_['chukoupihao'];
	$shenbaoshuliang=$POST_['shenbaoshuliang'];
	$maozhong=$POST_['maozhong'];
	$guojiweiguibiaojijipihao=$POST_['guojiweiguibiaojijipihao'];
	$lianheguobiaohaoyunshuweixiandengji=$POST_['lianheguobiaohaoyunshuweixiandengji'];
	$xianggui=$POST_['xianggui'];
	$nizhuangshuliang=$POST_['nizhuangshuliang'];
	$shizhuangshuliang=$POST_['shizhuangshuliang'];
	$beizhu=$POST_['beizhu'];
	$weibaozhenghao=$POST_['weibaozhenghao'];
	$danjiantiji=$POST_['danjiantiji'];
	$zongtiji=$POST_['zongtiji'];
	$zhixiangpici=$POST_['zhixiangpici'];
	
	
	$order_id_ = explode(',', $order_id);
	$huanzhengdanhao_ = explode(',', $huanzhengdanhao);
	$huohao_ = explode(',', $huohao);
	$zihuohao_ = explode(',', $zihuohao);
	$chanpindalei_ = explode(',', $chanpindalei);
	$chanpinxiaolei_ = explode(',', $chanpinxiaolei);
	$chanpinjibie_ = explode(',', $chanpinjibie);
	$chanpinguige_ = explode(',', $chanpinguige);
	$hanlinag_ = explode(',', $hanlinag);
	$chukoupihao_ = explode(',', $chukoupihao);
	$shenbaoshuliang_ = explode(',', $shenbaoshuliang);
	$maozhong_ = explode(',', $maozhong);
	$guojiweiguibiaojijipihao_ = explode(',', $guojiweiguibiaojijipihao);
	$lianheguobiaohaoyunshuweixiandengji_ = explode(',', $lianheguobiaohaoyunshuweixiandengji);
	$xianggui_ = explode(',', $xianggui);
	$nizhuangshuliang_ = explode(',', $nizhuangshuliang);
	$shizhuangshuliang_ = explode(',', $shizhuangshuliang);
	$beizhu_ = explode(',', $beizhu);
	$weibaozhenghao_ = explode(',', $weibaozhenghao);
	$danjiantiji_ = explode(',', $danjiantiji);
	$zongtiji_ = explode(',', $zongtiji);
	$zhixiangpici_ = explode(',', $zhixiangpici);
	
	$sql = "delete from form14_datalist WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	for ($i = 0; $i < count($huanzhengdanhao_); $i++) {
		$order_id_a = $order_id_[$i];
		$huanzhengdanhao_a=$huanzhengdanhao_[$i];
		$huohao_a=$huohao_[$i];
		$zihuohao_a=$zihuohao_[$i];
		$chanpindalei_a=$chanpindalei_[$i];
		$chanpinxiaolei_a=$chanpinxiaolei_[$i];
		$chanpinjibie_a=$chanpinjibie_[$i];
		$chanpinguige_a=$chanpinguige_[$i];
		$hanlinag_a=$hanlinag_[$i];
		$chukoupihao_a=$chukoupihao_[$i];
		$shenbaoshuliang_a=$shenbaoshuliang_[$i];
		$maozhong_a=$maozhong_[$i];
		$guojiweiguibiaojijipihao_a=$guojiweiguibiaojijipihao_[$i];
		$lianheguobiaohaoyunshuweixiandengji_a=$lianheguobiaohaoyunshuweixiandengji_[$i];
		$xianggui_a=$xianggui_[$i];
		$nizhuangshuliang_a=$nizhuangshuliang_[$i];
		$shizhuangshuliang_a=$shizhuangshuliang_[$i];
		$beizhu_a=$beizhu_[$i];
		$weibaozhenghao_a=$weibaozhenghao_[$i];
		$danjiantiji_a=$danjiantiji_[$i];
		$zongtiji_a=$zongtiji_[$i];
		$zhixiangpici_a=$zhixiangpici_[$i];
	
		$sql = "INSERT INTO form14_datalist (huanzhengdanhao,huohao,zihuohao,chanpindalei,chanpinxiaolei,chanpinjibie,chanpinguige,hanlinag,chukoupihao,shenbaoshuliang,maozhong,guojiweiguibiaojijipihao,lianheguobiaohaoyunshuweixiandengji,xianggui,nizhuangshuliang,shizhuangshuliang,beizhu,weibaozhenghao,danjiantiji,zongtiji,zhixiangpici,containercode,order_id)
		VALUES ('$huanzhengdanhao_a','$huohao_a','$zihuohao_a','$chanpindalei_a','$chanpinxiaolei_a','$chanpinjibie_a','$chanpinguige_a','$hanlinag_a','$chukoupihao_a','$shenbaoshuliang_a','$maozhong_a','$guojiweiguibiaojijipihao_a','$lianheguobiaohaoyunshuweixiandengji_a','$xianggui_a','$nizhuangshuliang_a','$shizhuangshuliang_a','$beizhu_a','$weibaozhenghao_a','$danjiantiji_a','$zongtiji_a','$zhixiangpici_a','$containercode','$order_id_a')";
		mysqli_query($conn, $sql);
	}
		
	$arr = array ();
	array_push($arr, array('code' => 'add Success'));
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