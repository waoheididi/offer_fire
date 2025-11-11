<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	
	$username =$_SESSION['username'];
	$xiaoshouji=$POST_['xiaoshouji'];
	$dapicihao =$POST_['dapicihao'];
	
	
//username,xiaoshouji,dapicihao,chanpindaima,chanpinmingcheng,hanliang,shengchandanhao,shengchanshuliang,
//shengchanchangjia,jihuabaozhuangshuliang,yujiwanchengshijian,shijiwanchengshijian,
//zhuangtai,zijian,disanfangjianyan,jiancejieguo,shangjianpihao,ciqzhengshuneibubianhao,ciqhuanzhenghao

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
	
	$query= mysqli_query($conn,"select * from basedata");

	if (!$query) {
		exit('查询失败');
	}
	$arr2 = array ();
	while ($row = mysqli_fetch_assoc($query)) {
		$shangpinbianhao=addslashes($row['shangpinbianhao']);
		$shangpinmingcheng=addslashes($row['shangpinmingcheng']);
		$baozhuang=addslashes($row['baozhuang']);
		$lianjiage=addslashes($row['lianjiage']);
		$sql = "INSERT INTO productionschedule_n (username,xiaoshouji,dapicihao,chanpindaima,chanpinmingcheng,hanliang,shengchandanhao,shengchanshuliang,shengchanchangjia,jihuabaozhuangshuliang,yujiwanchengshijian,shijiwanchengshijian,zhuangtai,zijian,disanfangjianyan,jiancejieguo,shangjianpihao,ciqzhengshuneibubianhao,ciqhuanzhenghao)
		VALUES ('$username','$xiaoshouji','$dapicihao','$shangpinbianhao','$shangpinmingcheng','$baozhuang','','','','','','','','','','','','','')";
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
