<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
		$user=$_SESSION['username'];

		$containercode=$POST_['containercode'];
		$containersize=$POST_['containersize'];
		$orderID=$POST_['orderID'];
		$containernumber=$POST_['containernumber'];
		$containerstatus=$POST_['containerstatus'];
		$packinglocation=$POST_['packinglocation'];
		$packingdate=$POST_['packingdate'];
		$datetooceanvessel=$POST_['datetooceanvessel'];
		$nameofoceanvessel=$POST_['nameofoceanvessel'];
		$oceanshippingcompany=$POST_['oceanshippingcompany'];
		$distination=$POST_['distination'];
		$Importerofrecord=$POST_['Importerofrecord'];
		$consignee=$POST_['consignee'];
		$deliverycontactname=$POST_['deliverycontactname'];
		$contactcellphone=$POST_['contactcellphone'];
		$contactemail=$POST_['contactemail'];
		$containerpackingliststatus=$POST_['containerpackingliststatus'];
		$packinglistlink=$POST_['packinglistlink'];
		$invoicelink=$POST_['invoicelink'];
		$custominformationlink=$POST_['custominformationlink'];
		$internalpackinglist=$POST_['internalpackinglist'];
		$privatelabelproducts=$POST_['privatelabelproducts'];
		$musthaveproducts=$POST_['musthaveproducts'];
		$doesthiscontainercontains13G=$POST_['doesthiscontainercontains13G'];
		$logintime=date("Y-m-d H:i:s", time());
		$find=false;

		$query= mysqli_query($conn,"select * from container WHERE orderID='$orderID'");

		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
	 
		if($find){

			$arr = array ();
			array_push($arr, array('code' => 'have containername'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{

			$sql = "INSERT INTO container_cache (adduser,addtime,containercode,containersize,orderID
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
			array_push($arr, array('code' => 'add container_cache Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>