<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$xiaoshouji=$POST_['xiaoshouji'];
$xiaoshouji_old=$POST_['xiaoshouji_old'];
$chanpindaima_=$POST_['chanpindaima'];

//$xiaoshouji="2023";
//$xiaoshouji_old="2022";


$ASCDESCTYPE = "DESC";

	$addyear=1;
	if($chanpindaima_==''){
		$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji'");
	}else{
		$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%'");
	}
	//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji'");
	if (!$query){
		//exit('查询失败');
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$addyear=0;
	}
	mysqli_free_result($query);
	
	if($chanpindaima_==''){
		$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji'");
	}else{
		$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%'");
	}
	//$query= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$xiaoshouji'");

	if (!$query) {
			//exit('查询失败');
	}
	while ($row = mysqli_fetch_assoc($query)) {
		$guanlian=$row['id'];
		$dapicihao=$row['dapicihao'];
		$ciqzhengshuneibubianhao=$row['ciqzhengshuneibubianhao'];
		$ciqhuanzhenghao=$row['ciqhuanzhenghao'];
		$chanpindaima=$row['chanpindaima'];
		$shangjianpihao=$row['shangjianpihao'];
		$shengchanchangjia=$row['shengchanchangjia'];
		
		//echo '<br>';
		//echo 'cpdm:'.$chanpindaima;
	
		if($addyear==1){
			if($guanlian==""){
				$arr = array ();
				array_push($arr, array('code' => 'guanlian error'));
				$json = json_encode((object)$arr);
				echo $json;
				exit();
			}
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
			$sql = "INSERT INTO danzheng (username,xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu,youxiaoqi,jiage1,jiage2,dapicihao,ciqzhengshuneibubianhao,ciqhuanzhenghao,chanpindaima,chanpindalei,chanpinxiaolei,danweizhongliang,danweitiji,shangjianpihao,shengchanchangjia,guanlian)
			VALUES ('$username','$xiaoshouji','','','','','','','','','','','','','','','','','$jiage1','$jiage2','$dapicihao','$ciqzhengshuneibubianhao','$ciqhuanzhenghao','$chanpindaima','$chanpindalei','$chanpinxiaolei','$danweizhongliang','$danweitiji','$shangjianpihao','$shengchanchangjia','$guanlian')";
			mysqli_query($conn, $sql);
		}
	}
	mysqli_free_result($query);
	
	
	
	
$arr = array();
if($chanpindaima_==''){
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");
}else{
	$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' and chanpindaima like '%$chanpindaima_%' ORDER BY id $ASCDESCTYPE");
}
//$query= mysqli_query($conn,"select * from danzheng WHERE xiaoshouji='$xiaoshouji' ORDER BY id $ASCDESCTYPE");

if (!$query) {
	//exit('查询失败');
}
//xiaoshouji,zihuohao,chanpinjibie,chanpinguige,baozhuangrongqibiaoshi,chanpinweixiandengji,xianggui,huanzhengweibao,ruigao,weibaozhenghao,zongxiangshu,huanzhengshengyuxiangshu,huanzhengyouxiaoqi,chukouguojia,shengchandanhao,beizhu	

while ($row = mysqli_fetch_assoc($query)) {
	if($row['shangjianpihao']!=''){
		array_push($arr, array('id' => $row['id'],'xiaoshouji' => $row['xiaoshouji'], 'zihuohao' => $row['zihuohao'], 'chanpinjibie' => $row['chanpinjibie'], 
		'chanpinguige' => $row['chanpinguige'], 'baozhuangrongqibiaoshi' => $row['baozhuangrongqibiaoshi'], 'chanpinweixiandengji' => $row['chanpinweixiandengji'],
		 'xianggui' => $row['xianggui'], 'huanzhengweibao' => $row['huanzhengweibao'], 'ruigao' => $row['ruigao'],
		 'weibaozhenghao' => $row['weibaozhenghao'], 'zongxiangshu' => $row['zongxiangshu'], 'huanzhengshengyuxiangshu' => $row['huanzhengshengyuxiangshu'],
		 'huanzhengyouxiaoqi' => $row['huanzhengyouxiaoqi'], 'chukouguojia' => $row['chukouguojia'], 'shengchandanhao' => $row['shengchandanhao'], 'beizhu' => $row['beizhu'],'youxiaoqi' => $row['youxiaoqi'],
		 'chanpindalei' => $row['chanpindalei'], 'chanpinxiaolei' => $row['chanpinxiaolei'], 'danweizhongliang' => $row['danweizhongliang'], 'danweitiji' => $row['danweitiji'],'shangjianpihao' => $row['shangjianpihao'],'shengchanchangjia' => $row['shengchanchangjia'], 'jiage1' => $row['jiage1'], 'jiage2' => $row['jiage2'],
		  'dapicihao' => $row['dapicihao'], 'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'], 'ciqhuanzhenghao' => $row['ciqhuanzhenghao'], 'chanpindaima' => $row['chanpindaima']));
	}
}
mysqli_free_result($query);

$json = json_encode((object) $arr);
echo $json;

mysqli_close($conn);

?>