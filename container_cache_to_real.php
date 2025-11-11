<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) { 

	$user=$_SESSION['username'];
	$logintime=date("Y-m-d H:i:s", time());
	$container=$POST_['containercode'];
	$find=0;
	$query= mysqli_query($conn,"select * from container WHERE containercode='$container'");
	if(!$query){
	}else{
		while ($row=mysqli_fetch_assoc($query)){
			// $arr = array ();
			// array_push($arr, array('code' => 'have containercode'));
			// $json = json_encode((object)$arr);
			// echo $json;
			// mysqli_close($conn);
			// exit;

			$find=1;
		}
	}
	mysqli_free_result($query);
			
	$query= mysqli_query($conn,"select * from container_cache WHERE containercode='$container'");
	if($query){
		while ($row=mysqli_fetch_assoc($query)){
			$containercode=$row['containercode'];
			$containersize=$row['containersize'];
			$orderID=$row['orderID'];
			$containernumber=$row['containernumber'];
			$containerstatus=$row['containerstatus'];
			$packinglocation=$row['packinglocation'];
			$packingdate=$row['packingdate'];
			$datetooceanvessel=$row['datetooceanvessel'];
			$nameofoceanvessel=$row['nameofoceanvessel'];
			$oceanshippingcompany=$row['oceanshippingcompany'];
			$distination=$row['distination'];
			$Importerofrecord=$row['Importerofrecord'];
			$consignee=$row['consignee'];
			$deliverycontactname=$row['deliverycontactname'];
			$contactcellphone=$row['contactcellphone'];
			$contactemail=$row['contactemail'];
			$containerpackingliststatus=$row['containerpackingliststatus'];
			$packinglistlink=$row['packinglistlink'];
			$invoicelink=$row['invoicelink'];
			$custominformationlink=$row['custominformationlink'];
			$internalpackinglist=$row['internalpackinglist'];
			$privatelabelproducts=$row['privatelabelproducts'];
			$musthaveproducts=$row['musthaveproducts'];
			$doesthiscontainercontains13G=$row['doesthiscontainercontains13G'];
		}
	}
	mysqli_free_result($query);
	
	/*
	$query= mysqli_query($conn,"select * from place_cache WHERE container='$container'");
	if($query){
		while ($row=mysqli_fetch_assoc($query)){
			$container=$row['container'];
			$order_id=$row['order_id'];
			$productname=$row['productname'];
			$producenumber=$row['producenumber'];
			$prodA=$row['prodA'];
			$placeqty=$row['placeqty'];
			$measurement=$row['measurement'];
			$weight=$row['weight'];
			$danweitiji="";
			$danweizhongliang="";
			$baozhuang="";
			$EXhaoma="";
			
			$sql = "INSERT INTO place (producenumber,container,order_id,productname,prodA,placeqty,measurement,weight,baozhuang,danweitiji,danweizhongliang,EXhaoma,time)
			VALUES ('$producenumber','$container','$order_id','$productname','$prodA','$placeqty','$measurement','$weight','$baozhuang','$danweitiji','$danweizhongliang','$EXhaoma','$logintime')";
			mysqli_query($conn, $sql);
		}
	}
	mysqli_free_result($query);*/
	
			if($find==1){
				mysqli_query($conn, "UPDATE container SET adduser='$user' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET addtime='$logintime' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET containercode='$containercode' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET containersize='$containersize' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET orderID='$orderID' WHERE containercode='$containercode'");

				mysqli_query($conn, "UPDATE container SET containernumber='$containernumber' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET containerstatus='$containerstatus' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET packinglocation='$packinglocation' WHERE containercode='$containercode'");

				mysqli_query($conn, "UPDATE container SET packingdate='$packingdate' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET datetooceanvessel='$datetooceanvessel' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET nameofoceanvessel='$nameofoceanvessel' WHERE containercode='$containercode'");
				
				mysqli_query($conn, "UPDATE container SET oceanshippingcompany='$oceanshippingcompany' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET distination='$distination' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET Importerofrecord='$Importerofrecord' WHERE containercode='$containercode'");
				
				mysqli_query($conn, "UPDATE container SET consignee='$consignee' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET deliverycontactname='$deliverycontactname' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET contactcellphone='$contactcellphone' WHERE containercode='$containercode'");
				
				mysqli_query($conn, "UPDATE container SET contactemail='$contactemail' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET containerpackingliststatus='$containerpackingliststatus' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET packinglistlink='$packinglistlink' WHERE containercode='$containercode'");
				
				mysqli_query($conn, "UPDATE container SET invoicelink='$invoicelink' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET custominformationlink='$custominformationlink' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET internalpackinglist='$internalpackinglist' WHERE containercode='$containercode'");
				
				mysqli_query($conn, "UPDATE container SET privatelabelproducts='$privatelabelproducts' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET musthaveproducts='$musthaveproducts' WHERE containercode='$containercode'");
				mysqli_query($conn, "UPDATE container SET doesthiscontainercontains13G='$doesthiscontainercontains13G' WHERE containercode='$containercode'");

				$arr = array ();
				array_push($arr, array('code' => 'update cache to real Success'));
				$json = json_encode((object)$arr);
				echo $json;
			}else{
		
				$sql = "INSERT INTO container (adduser,addtime,containercode,containersize,orderID
				,containernumber,containerstatus,packinglocation
				,packingdate,datetooceanvessel,nameofoceanvessel
				,oceanshippingcompany,distination,Importerofrecord
				,consignee,deliverycontactname,contactcellphone
				,contactemail,containerpackingliststatus,packinglistlink
				,invoicelink,custominformationlink,internalpackinglist
				,privatelabelproducts,musthaveproducts,doesthiscontainercontains13G)
				VALUES ('$user','$logintime','$containercode','$containersize','$orderID'
				,'$containernumber','$containerstatus','$packinglocation'
				,'$packingdate','$datetooceanvessel','$nameofoceanvessel'
				,'$oceanshippingcompany','$distination','$Importerofrecord'
				,'$consignee','$deliverycontactname','$contactcellphone'
				,'$contactemail','$containerpackingliststatus','$packinglistlink'
				,'$invoicelink','$custominformationlink','$internalpackinglist'
				,'$privatelabelproducts','$musthaveproducts','$doesthiscontainercontains13G')";
				mysqli_query($conn, $sql);

				$arr = array ();
				array_push($arr, array('code' => 'add cache to real Success'));
				$json = json_encode((object)$arr);
				echo $json;
			}
			
			
			
			mysqli_query($conn,"UPDATE container_cache SET toreal=1 WHERE containercode='$container'");
			mysqli_query($conn,"UPDATE place_cache SET toreal=1 WHERE container='$container'");
			
	/*$sql = "delete from container_cache WHERE containercode='$container'";
	mysqli_query($conn, $sql);
	
	
	$sql = "delete from place_cache WHERE container='$container'";
	mysqli_query($conn, $sql);*/
	
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}
?>