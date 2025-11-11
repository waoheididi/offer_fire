<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $pname = $POST_['pname'];
 $find = false;
 $query= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$pname'");
if(!$query){
	exit('find error');
}
$arr = array ();
while ($row=mysqli_fetch_assoc($query)){
	$find=true;
	$target=$row['producenumber'];
	$quantity=0;
	$query2= mysqli_query($conn,"select * from storehouse WHERE target='$target'");
	if(!$query2){
	}
	while ($row2=mysqli_fetch_assoc($query2)){
		$quantity=$quantity+$row2['quantity'];
	}

	//array_push($arr, array('code' => 'have produce','1' => $row['goodsnumber'],'2' => $row['id']));
	array_push($arr, array('code' => 'have produce','quantity' => $quantity,'id' => $row['id'],'username' => $row['username'],'goodsname' => $row['goodsname'],'goodsnumber' => $row['goodsnumber'],'productname' => $row['productname'],'lowergoodsnumber' => $row['lowergoodsnumber'],'raccoonnumber' => $row['raccoonnumber'],'producenumber' => $row['producenumber'],'status' => $row['status'],'producefactory' => $row['producefactory'],'packingfactory' => $row['packingfactory'],'estimatequantity' => $row['estimatequantity'],'realityquantity' => $row['realityquantity'],'CIQ' => $row['CIQ'],'estimatedtimeofcompletion' => $row['estimatedtimeofcompletion'],'updatetime' => $row['updatetime'],'storehousename' => $row['storehousename'],'updateremarks' => $row['updateremarks'],'testreporturl' => $row['testreporturl'],'caseid' => $row['caseid']));
		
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