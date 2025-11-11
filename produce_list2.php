<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

		$starttime=$POST_['starttime'];
		$endtime=$POST_['endtime']; 
		//starttime，endtime改为空，添加销售季度及大批次号索引
		$goodsname =$POST_['goodsname'];
		$producenumber = $POST_['producenumber'];
		$pages = $POST_['pages'];
		$pagemax = $POST_['pagemax'];
		
		
		$pages=$pages-1;
		$pages1=$pages*$pagemax;
		$limit =' limit '.$pages1.','.$pagemax;
		$ASCDESCTYPE="DESC";
		$selectdbnum = 0;
		
		if($producenumber=="" and $goodsname==""){
			$arr = array ();
			array_push($arr, array('code' => 'null'));
			$json = json_encode((object)$arr);
			echo $json;
			mysqli_close($conn);
			exit;
		}
		if(strlen($starttime)>5){
			//$starttime1=date('Y-m-d H:i:s',$starttime);
			//$endtime1=date('Y-m-d H:i:s',$endtime); 
			if($goodsname=="" and $producenumber!=""){
				$query= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
			}else if($goodsname!="" and $producenumber==""){
				$query= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and goodsname='$goodsname' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and goodsname='$goodsname' ORDER BY updatetime $ASCDESCTYPE $limit");
			}else{
				$query= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and goodsname='$goodsname' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE updatetime BETWEEN '$starttime' AND '$endtime' and goodsname='$goodsname' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
			}
		}else{
			if($goodsname=="" and $producenumber!=""){
				$query= mysqli_query($conn,"select * from productionschedule WHERE producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				//$mode = 1;
			}else if($goodsname!="" and $producenumber==""){
				$query= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$goodsname' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$goodsname' ORDER BY updatetime $ASCDESCTYPE $limit");
				//$mode = 2;
			}else{
				$query= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$goodsname' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				$query1= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$goodsname' and producenumber='$producenumber' ORDER BY updatetime $ASCDESCTYPE $limit");
				//$mode = 3;
			}
		}
	
		
		//echo 'mode:'.$mode;
		if(!$query){
			exit('find error');
		}
		
		while ($row1=mysqli_fetch_assoc($query1)){
			$selectdbnum = $selectdbnum+1;
		}
		mysqli_free_result($query1);
		
		
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('selectdbnum' => $selectdbnum,'id' => $row['id'],'username' => $row['username'],'goodsname' => $row['goodsname'],'goodsnumber' => $row['goodsnumber'],'productname' => $row['productname'],'lowergoodsnumber' => $row['lowergoodsnumber'],'raccoonnumber' => $row['raccoonnumber'],'producenumber' => $row['producenumber'],'status' => $row['status'],'producefactory' => $row['producefactory'],'packingfactory' => $row['packingfactory'],'estimatequantity' => $row['estimatequantity'],'realityquantity' => $row['realityquantity'],'CIQ' => $row['CIQ'],'estimatedtimeofcompletion' => $row['estimatedtimeofcompletion'],'updatetime' => $row['updatetime'],'storehousename' => $row['storehousename'],'updateremarks' => $row['updateremarks'],'testreporturl' => $row['testreporturl'],'caseid' => $row['caseid']));
		}
		mysqli_free_result($query);
			
		$json = json_encode((object)$arr);
		echo $json;
		
		mysqli_close($conn);
		exit;

?>