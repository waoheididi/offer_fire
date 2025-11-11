<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');


$prodA = $POST_['prodA'];

$servertime=date("Y");
$lYear = date('Y', strtotime("-1 year", strtotime($servertime)));
$llYear = date('Y', strtotime("-2 year", strtotime($servertime)));
$lllYear = date('Y', strtotime("-3 year", strtotime($servertime)));

$qty1=0;
$qty2=0;
$qty3=0;
$qty4=0;

// echo $servertime;
// echo $lYear;
// echo $llYear;
// echo $lllYear;

$sqldel = "delete from scjhzb_count"; 
mysqli_query($conn, $sqldel);

if($prodA==""){
	$query= mysqli_query($conn,"select * from basedata");
}else{
	$query= mysqli_query($conn,"select * from basedata where shangpinbianhao='$prodA'");
}
		
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){
	$shangpinbianhao=$row['shangpinbianhao'];
	$shangpinmingcheng=$row['shangpinmingcheng'];
	$baozhuang=$row['baozhuang'];
	$xsyczjdsl=$row['scjhzb'];
	$pinpai=$row['pinpai'];
	$sxjkc=0;
	$sxjwwcsl=0;
	$bxjkhddhz=0;
	$scddzsl=0;
	$khddslc=0;
	$jhscxds_t='';
	$jhscxds_q='';

	
	$query1= mysqli_query($conn,"select * from storehouse WHERE prodA='$shangpinbianhao' and status='0'");
	while ($row1=mysqli_fetch_assoc($query1)){
		$sxjkc=$sxjkc+$row1['quantity'];
	}
	mysqli_free_result($query1);

	$query1= mysqli_query($conn,"select * from price where prodA='$shangpinbianhao' and time like '%$servertime%'");
	while ($row1=mysqli_fetch_assoc($query1)){
		$qty1=$qty1+$row1['qty'];
	}
	mysqli_free_result($query1);
	$bxjkhddhz=$qty1;

	$query1= mysqli_query($conn,"select * from price where prodA='$shangpinbianhao' and time like '%$lYear%'");
	while ($row1=mysqli_fetch_assoc($query1)){
		$qty2=$qty2+$row1['qty'];
	}
	mysqli_free_result($query1);
	
	$query1= mysqli_query($conn,"select * from price where prodA='$shangpinbianhao' and time like '%$llYear%'");
	while ($row1=mysqli_fetch_assoc($query1)){
		$qty3=$qty3+$row1['qty'];
	}
	mysqli_free_result($query1);
	
	$query1= mysqli_query($conn,"select * from price where prodA='$shangpinbianhao' and time like '%$lllYear%'");
	while ($row1=mysqli_fetch_assoc($query1)){
		$qty4=$qty4+$row1['qty'];
	}
	mysqli_free_result($query1);

	$query11= mysqli_query($conn,"select * from productionschedule_n WHERE xiaoshouji='$lYear' and shangpinbianhao='$shangpinbianhao'");
	if($query11){

		while ($row1=mysqli_fetch_assoc($query11)){
			$n_sczt=$row1['n_sczt'];
			$n_shangjikucun=$row1['n_shangjikucun'];
			if($n_sczt!="" and $n_sczt!="货品已入库" and $n_sczt!='取消生产单'){
				$sxjwwcsl=$sxjwwcsl+$n_shangjikucun;
			}
			$scddzsl=$scddzsl+$n_shangjikucun;
		}
		mysqli_free_result($query11);
	}
	// mysqli_free_result($query1);

	$khddslc=$sxjkc+$bxjkhddhz+$scddzsl-$sxjwwcsl;
	
	
	$countrow=0;
	$query1= mysqli_query($conn,"select * from jhxds where prodA='$shangpinbianhao'");
	while ($row1=mysqli_fetch_assoc($query1)){
		if($countrow==0){
			$jhscxds_t=$row1['title'];
			$jhscxds_q=$row1['quantity'];
		}else{
			$jhscxds_t=$jhscxds_t.','.$row1['title'];
			$jhscxds_q=$jhscxds_q.','.$row1['quantity'];
		}
		$countrow=$countrow+1;
	}
	mysqli_free_result($query1);

	// 'shangpinbianhao' => $shangpinbianhao,
	// 'shangpinmingcheng' => $shangpinmingcheng,
	// 'baozhuang' => $baozhuang,
	// 'sxjkc' => $sxjkc,
	// 's3xjddsl' => $qty4,
	// 's2xjddsl' => $qty3,
	// 's1xjddsl' => $qty2,
	// 'sxjwwcsl' => $sxjwwcsl,
	// 'bxjkhddhz' => $bxjkhddhz,
	// 'xsyczjdsl' => $xsyczjdsl,
	// 'scddzsl' => $scddzsl,
	// 'khddslc' => $khddslc,
	// 'jhscxds_t' => $jhscxds_t,
	// 'jhscxds_q' => $jhscxds_q));
	
	$s3xjddsl=$qty4;
	$s2xjddsl=$qty3;
	$s1xjddsl=$qty2;
	
	$sql = "INSERT INTO scjhzb_count (shangpinbianhao,pinpai,shangpinmingcheng,baozhuang,sxjkc,s3xjddsl,s2xjddsl,s1xjddsl,sxjwwcsl,bxjkhddhz,xsyczjdsl,scddzsl,khddslc,jhscxds_t,jhscxds_q)
	VALUES ('$shangpinbianhao','$pinpai','$shangpinmingcheng','$baozhuang','$sxjkc','$s3xjddsl','$s2xjddsl','$s1xjddsl','$sxjwwcsl','$bxjkhddhz','$xsyczjdsl','$scddzsl','$khddslc','$jhscxds_t','$jhscxds_q')";
	mysqli_query($conn, $sql);


	
	// shangpinbianhao shangpinmingcheng baozhuang sxjkc s3xjddsl s2xjddsl s1jxddsl sxjwwcsl bxjkhddhz xsyczjdsl  scddzsl khddslc 计划生产下单数量

}
$arr = array ();
array_push($arr, array('code' => 'count Success'));
$json = json_encode((object)$arr);
echo $json;

mysqli_free_result($query);

mysqli_close($conn);

?>