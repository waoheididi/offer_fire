<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	
	$username =$_SESSION['username'];//原来旧有
	$xiaoshouji=$POST_['xiaoshouji'];//原来旧有
	$dapicihao =$POST_['dapicihao'];//原来旧有

	$shangpinbianhao =$POST_['chanpindaima'];//单条添加必须要的商品编号

	$shengchandanhao =$POST_['shengchandanhao'];//原编辑时才用到的
	$shengchanshuliang =$POST_['shengchanshuliang'];//原编辑时才用到的
	$shengchanchangjia =$POST_['shengchanchangjia'];//原编辑时才用到的
	$jihuabaozhuangshuliang =$POST_['jihuabaozhuangshuliang'];//原编辑时才用到的
	$shijiwanchengshijian =$POST_['shijiwanchengshijian'];//原编辑时才用到的
	$zhuangtai =$POST_['zhuangtai'];//原编辑时才用到的
	$zijian =$POST_['zijian'];//原编辑时才用到的
	$disanfangjianyan =$POST_['disanfangjianyan'];//原编辑时才用到的
	$jiancejieguo =$POST_['jiancejieguo'];//原编辑时才用到的
	$shangjianpihao =$POST_['shangjianpihao'];//原编辑时才用到的
	$ciqzhengshuneibubianhao =$POST_['ciqzhengshuneibubianhao'];//原编辑时才用到的
	$ciqhuanzhenghao =$POST_['ciqhuanzhenghao'];//原编辑时才用到的
	$yujiwanchengshijian =$POST_['yujiwanchengshijian'];//原编辑时才用到的

	
	$n_neibupicihao = $POST_['n_neibupicihao'];//新增的
	$n_shangjikucun = $POST_['n_shangjikucun'];//新增的
	$n_quandingdanxiadanshu = $POST_['n_quandingdanxiadanshu'];//新增的
	$n_xiaoshouzengliang = $POST_['n_xiaoshouzengliang'];//新增的
	$n_huibaijinshengchandanhao = $POST_['n_huibaijinshengchandanhao'];//新增的
	$n_shengchanjindu = $POST_['n_shengchanjindu'];//新增的
	$n_xiadanriqi = $POST_['n_xiadanriqi'];//新增的
	$n_shengchanqianjiantongguoriqi = $POST_['n_shengchanqianjiantongguoriqi'];//新增的
	$n_xiazhixiangdanriqi = $POST_['n_xiazhixiangdanriqi'];//新增的
	$n_weibaozhenghao = $POST_['n_weibaozhenghao'];//新增的
	$n_shengchanzhongjiantongguoriqi = $POST_['n_shengchanzhongjiantongguoriqi'];//新增的
	$n_shengchanhoujiantongguoriqi = $POST_['n_shengchanhoujiantongguoriqi'];//新增的
	$n_disanfangjianyanfangmingcheng = $POST_['n_disanfangjianyanfangmingcheng'];//新增的
	$n_disanfangjiancebaogaohao = $POST_['n_disanfangjiancebaogaohao'];//新增的
	$n_beizhu = $POST_['n_beizhu'];//新增的
	$n_hbjscdh = $POST_['n_hbjscdh'];//新增的
	$n_sczt = $POST_['n_sczt'];//新增的
	$n_xzxdrq = $POST_['n_xzxdrq'];//新增的
	$n_dhjytgrq = $POST_['n_dhjytgrq'];//新增的
	$n_dsfjymc = $POST_['n_dsfjymc'];//新增的

//username,xiaoshouji,dapicihao,chanpindaima,chanpinmingcheng,hanliang,shengchandanhao,shengchanshuliang,
//shengchanchangjia,jihuabaozhuangshuliang,yujiwanchengshijian,shijiwanchengshijian,
//zhuangtai,zijian,disanfangjianyan,jiancejieguo,shangjianpihao,ciqzhengshuneibubianhao,ciqhuanzhenghao

	$have=0;
	$query= mysqli_query($conn,"select * from productionschedule_n WHERE shangjianpihao='$shangjianpihao'");

	while ($row = mysqli_fetch_assoc($query)) {
		$have=1;
	}
	mysqli_free_result($query);

	if ($have==1) {
		$arr = array ();
		array_push($arr, array('code' => 'have shangjianpihao'));
		$json = json_encode((object)$arr);
		echo $json;
		exit();
	}

	$addyear=1;
	$count1=0;
	$count2=0;
	$theyear=strftime("%Y");
	$query= mysqli_query($conn,"select * from priceofyear WHERE year='$theyear'");
	if (!$query){
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$addyear=0;
	}
	
	$query= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");

	if (!$query) {
		exit('查询失败');
	}
	$arr2 = array ();
	while ($row = mysqli_fetch_assoc($query)) {
		//$shangpinbianhao=addslashes($row['shangpinbianhao']);
		$shangpinmingcheng=addslashes($row['shangpinmingcheng']);
		$baozhuang=addslashes($row['baozhuang']);
		$lianjiage=addslashes($row['lianjiage']);
		$sql = "INSERT INTO productionschedule_n (username,xiaoshouji,dapicihao,chanpindaima,chanpinmingcheng,hanliang,shengchandanhao,shengchanshuliang,shengchanchangjia,jihuabaozhuangshuliang,yujiwanchengshijian,shijiwanchengshijian,zhuangtai,zijian,disanfangjianyan,jiancejieguo,shangjianpihao,ciqzhengshuneibubianhao,ciqhuanzhenghao,n_neibupicihao,n_shangjikucun,n_quandingdanxiadanshu,n_xiaoshouzengliang,n_huibaijinshengchandanhao,n_shengchanjindu,n_xiadanriqi,n_shengchanqianjiantongguoriqi,n_xiazhixiangdanriqi,n_weibaozhenghao,n_shengchanzhongjiantongguoriqi,n_shengchanhoujiantongguoriqi,n_disanfangjianyanfangmingcheng,n_disanfangjiancebaogaohao,n_beizhu,n_hbjscdh,n_sczt,n_xzxdrq,n_dhjytgrq,n_dsfjymc)
		VALUES ('$username','$xiaoshouji','$dapicihao','$shangpinbianhao','$shangpinmingcheng','$baozhuang','$shengchandanhao','$shengchanshuliang','$shengchanchangjia','$jihuabaozhuangshuliang','$yujiwanchengshijian','$shijiwanchengshijian','$zhuangtai','$zijian','$disanfangjianyan','$jiancejieguo','$shangjianpihao','$ciqzhengshuneibubianhao','$ciqhuanzhenghao',
		'$n_neibupicihao','$n_shangjikucun','$n_quandingdanxiadanshu','$n_xiaoshouzengliang','$n_huibaijinshengchandanhao','$n_shengchanjindu','$n_xiadanriqi','$n_shengchanqianjiantongguoriqi',
		'$n_xiazhixiangdanriqi','$n_weibaozhenghao','$n_shengchanzhongjiantongguoriqi','$n_shengchanhoujiantongguoriqi','$n_disanfangjianyanfangmingcheng','$n_disanfangjiancebaogaohao','$n_beizhu','$n_hbjscdh','$n_sczt','$n_xzxdrq','$n_dhjytgrq','$n_dsfjymc')";
		if(mysqli_query($conn, $sql)){
			$count1=$count1+1;
		}
		
		if ($addyear==1) {
			$sql = "INSERT INTO priceofyear (shangpinbianhao,shangpinmingcheng,year,price)
			VALUES ('$shangpinbianhao','$shangpinmingcheng','$theyear','$lianjiage')";
			if(mysqli_query($conn, $sql)){
				$count2=$count2+1;
			}else{
				array_push($arr2, $shangpinmingcheng);
			}
		}
	
	}




	
	
		$json2 = json_encode((object)$arr2);
		
		$arr = array ();
		array_push($arr, array('code' => 'create success','count1' => $count1,'count2' => $count2,'json' => $json2));
		$json = json_encode((object)$arr);
		echo $json;
		
	
		$logintime=date("Y-m-d H:i:s");
		$_level = $_SESSION['level'];
		$_uid=$_SESSION['uid'];
		$_username=$_SESSION['username'];
			
		$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
		VALUES ('$_uid','$_username','$_level','productionschedule_n','add','$_username','$logintime')";
		mysqli_query($conn, $sql);
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
