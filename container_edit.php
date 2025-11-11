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
		$find=false;

		

		$query= mysqli_query($conn,"select * from container WHERE containercode='$containercode'");

		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
	 
		if($find){
			if($containersize!=""){
				mysqli_query($conn, "UPDATE container SET containersize='$containersize' WHERE containercode='$containercode'");
			}
			//if($orderID!=""){
				mysqli_query($conn, "UPDATE container SET orderID='$orderID' WHERE containercode='$containercode'");
			//}
			if($containernumber!=""){
				mysqli_query($conn, "UPDATE container SET containernumber='$containernumber' WHERE containercode='$containercode'");
			}
			if($containerstatus!=""){
				mysqli_query($conn, "UPDATE container SET containerstatus='$containerstatus' WHERE containercode='$containercode'");
			}
			if($packinglocation!=""){
				mysqli_query($conn, "UPDATE container SET packinglocation='$packinglocation' WHERE containercode='$containercode'");
			}
			if($packingdate!=""){
				mysqli_query($conn, "UPDATE container SET packingdate='$packingdate' WHERE containercode='$containercode'");
			}
			if($datetooceanvessel!=""){
				mysqli_query($conn, "UPDATE container SET datetooceanvessel='$datetooceanvessel' WHERE containercode='$containercode'");
			}
			if($nameofoceanvessel!=""){
				mysqli_query($conn, "UPDATE container SET nameofoceanvessel='$nameofoceanvessel' WHERE containercode='$containercode'");
			}
			if($oceanshippingcompany!=""){
				mysqli_query($conn, "UPDATE container SET oceanshippingcompany='$oceanshippingcompany' WHERE containercode='$containercode'");
			}
			if($distination!=""){
				mysqli_query($conn, "UPDATE container SET distination='$distination' WHERE containercode='$containercode'");
			}
			if($Importerofrecord!=""){
				mysqli_query($conn, "UPDATE container SET Importerofrecord='$Importerofrecord' WHERE containercode='$containercode'");
			}
			if($consignee!=""){
				mysqli_query($conn, "UPDATE container SET consignee='$consignee' WHERE containercode='$containercode'");
			}
			if($deliverycontactname!=""){
				mysqli_query($conn, "UPDATE container SET deliverycontactname='$deliverycontactname' WHERE containercode='$containercode'");
			}
			if($contactcellphone!=""){
				mysqli_query($conn, "UPDATE container SET contactcellphone='$contactcellphone' WHERE containercode='$containercode'");
			}
			if($contactemail!=""){
				mysqli_query($conn, "UPDATE container SET contactemail='$contactemail' WHERE containercode='$containercode'");
			}
			if($containerpackingliststatus!=""){
				mysqli_query($conn, "UPDATE container SET containerpackingliststatus='$containerpackingliststatus' WHERE containercode='$containercode'");
			}
			if($packinglistlink!=""){
				mysqli_query($conn, "UPDATE container SET packinglistlink='$packinglistlink' WHERE containercode='$containercode'");
			}
			if($invoicelink!=""){
				mysqli_query($conn, "UPDATE container SET invoicelink='$invoicelink' WHERE containercode='$containercode'");
			}
			if($custominformationlink!=""){
				mysqli_query($conn, "UPDATE container SET custominformationlink='$custominformationlink' WHERE containercode='$containercode'");
			}
			if($internalpackinglist!=""){
				mysqli_query($conn, "UPDATE container SET internalpackinglist='$internalpackinglist' WHERE containercode='$containercode'");
			}
			if($privatelabelproducts!=""){
				mysqli_query($conn, "UPDATE container SET privatelabelproducts='$privatelabelproducts' WHERE containercode='$containercode'");
			}
			if($musthaveproducts!=""){
				mysqli_query($conn, "UPDATE container SET musthaveproducts='$musthaveproducts' WHERE containercode='$containercode'");
			}
			if($doesthiscontainercontains13G!=""){
				mysqli_query($conn, "UPDATE container SET doesthiscontainercontains13G='$doesthiscontainercontains13G' WHERE containercode='$containercode'");
			}
			
			$arr = array ();
			array_push($arr, array('code' => 'edit container Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$arr = array ();
			array_push($arr, array('code' => 'find error'));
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