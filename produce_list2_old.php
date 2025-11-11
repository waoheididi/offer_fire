<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 		$goodsnumber = $POST_['goodsnumber'];
 		$username = $POST_['username'];
		
		if($username==""){
			$query= mysqli_query($conn,"select * from productionschedule WHERE goodsnumber='$goodsnumber'");
		}else{
			$query= mysqli_query($conn,"select * from productionschedule WHERE username='$username' and goodsnumber='$goodsnumber'");
		}
		if(!$query){
			exit('find error');
		}

		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'username' => $row['username'],'goodsname' => $row['goodsname'],'goodsnumber' => $row['goodsnumber'],'productname' => $row['productname'],'lowergoodsnumber' => $row['lowergoodsnumber'],'raccoonnumber' => $row['raccoonnumber'],'producenumber' => $row['producenumber'],'status' => $row['status'],'producefactory' => $row['producefactory'],'packingfactory' => $row['packingfactory'],'estimatequantity' => $row['estimatequantity'],'realityquantity' => $row['realityquantity'],'CIQ' => $row['CIQ'],'estimatedtimeofcompletion' => $row['estimatedtimeofcompletion'],'updatetime' => $row['updatetime'],'storehousename' => $row['storehousename'],'updateremarks' => $row['updateremarks'],'testreporturl' => $row['testreporturl'],'caseid' => $row['caseid']));
		}
			
		$json = json_encode((object)$arr);
		echo $json;
		
		mysqli_close($conn);

?>