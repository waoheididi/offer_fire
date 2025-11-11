<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 	if (isset($_SESSION['username'])) {
	
		$order_id = $POST_['order_id'];
		$containercode = $POST_['containercode'];
		
		if($order_id!=""){
			$query= mysqli_query($conn,"select * from container WHERE container='$containercode' and order_id='$order_id'");
		}else{
			$query= mysqli_query($conn,"select * from container WHERE containercode='$containercode'");
		}
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],
			'adduser' => $row['adduser'],
			'containercode' => $row['containercode'],
			'containersize' => $row['containersize'],
			'orderID' => $row['orderID'],
			'containernumber' => $row['containernumber'],
			'containerstatus' => $row['containerstatus'],
			'packinglocation' => $row['packinglocation'],
			'packingdate' => $row['packingdate'],
			'datetooceanvessel' => $row['datetooceanvessel'],
			'nameofoceanvessel' => $row['nameofoceanvessel'],
			'oceanshippingcompany' => $row['oceanshippingcompany'],
			'distination' => $row['distination'],
			'Importerofrecord' => $row['Importerofrecord'],
			'consignee' => $row['consignee'],
			'deliverycontactname' => $row['deliverycontactname'],
			'contactcellphone' => $row['contactcellphone'],
			'contactemail' => $row['contactemail'],
			'containerpackingliststatus' => $row['containerpackingliststatus'],
			'packinglistlink' => $row['packinglistlink'],
			'invoicelink' => $row['invoicelink'],
			'custominformationlink' => $row['custominformationlink'],
			'internalpackinglist' => $row['internalpackinglist'],
			'privatelabelproducts' => $row['privatelabelproducts'],
			'musthaveproducts' => $row['musthaveproducts'],
			'doesthiscontainercontains13G' => $row['doesthiscontainercontains13G'],
			'status' => $row['status']));
		}
		
		$json = json_encode((object)$arr);
		echo $json;
		mysqli_free_result($query);
		mysqli_close($conn);
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'Login error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
?>