<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $pname = $POST_['pname'];
 $find = false;
 $query= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$pname' and shangjianpihao!=''");
if(!$query){
	exit('find error');
}
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){
	$find=true;
	$target=$row['shangjianpihao'];
	$quantity=0;
	$query2= mysqli_query($conn,"select * from storehouse WHERE target='$target'");
	if(!$query2){
	}
	while ($row2=mysqli_fetch_assoc($query2)){
		$quantity=$quantity+$row2['quantity'];
	}

	//array_push($arr, array('code' => 'have produce','1' => $row['goodsnumber'],'2' => $row['id']));
	array_push($arr, array('code' => 'have produce','quantity' => $quantity,'id' => $row['id'],'username' => $row['username'],'xiaoshouji' => $row['xiaoshouji'],
	'dapicihao' => $row['dapicihao'],'chanpindaima' => $row['chanpindaima'],'chanpinmingcheng' => $row['chanpinmingcheng'],'hanliang' => $row['hanliang'],
	'shengchandanhao' => $row['shengchandanhao'],'shengchanshuliang' => $row['shengchanshuliang'],'shengchanchangjia' => $row['shengchanchangjia'],'jihuabaozhuangshuliang' => $row['jihuabaozhuangshuliang'],
	'yujiwanchengshijian' => $row['yujiwanchengshijian'],'shijiwanchengshijian' => $row['shijiwanchengshijian'],'zhuangtai' => $row['zhuangtai'],'zijian' => $row['zijian'],'disanfangjianyan' => $row['disanfangjianyan'],
	'jiancejieguo' => $row['jiancejieguo'],'shangjianpihao' => $row['shangjianpihao'],'ciqzhengshuneibubianhao' => $row['ciqzhengshuneibubianhao'],'ciqhuanzhenghao' => $row['ciqhuanzhenghao']));

}


 
if($find){
	$json = json_encode((object)$arr);
	echo $json;
}else{		
	$arr = array ();		
	array_push($arr, array('code' => 'not produce'));
	$json = json_encode((object)$arr);
	echo $json;
}
mysqli_close($conn);

?>