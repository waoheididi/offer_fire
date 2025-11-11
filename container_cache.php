<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$user=$_SESSION['username'];
	$container=$POST_['container'];
	$orderIDFIND=$container[0]['orderID'];
	
	$sql = "delete from container_cache WHERE orderID='$orderIDFIND'";
	mysqli_query($conn, $sql);
	
	
	$sql = "delete from place_cache WHERE order_id='$orderIDFIND'";
	mysqli_query($conn, $sql);
			
	for($i=0; $i<=count($container)-1; $i++){
		
		$containercode=$container[$i]['containercode'];
		$containersize=$container[$i]['containersize'];
		$orderID=$container[$i]['orderID'];
		$containernumber=$container[$i]['containernumber'];
		$containerstatus=$container[$i]['containerstatus'];
		$packinglocation=$container[$i]['packinglocation'];
		$packingdate=$container[$i]['packingdate'];
		$datetooceanvessel=$container[$i]['datetooceanvessel'];
		$nameofoceanvessel=$container[$i]['nameofoceanvessel'];
		$oceanshippingcompany=$container[$i]['oceanshippingcompany'];
		$distination=$container[$i]['distination'];
		$Importerofrecord=$container[$i]['Importerofrecord'];
		$consignee=$container[$i]['consignee'];
		$deliverycontactname=$container[$i]['deliverycontactname'];
		$contactcellphone=$container[$i]['contactcellphone'];
		$contactemail=$container[$i]['contactemail'];
		$containerpackingliststatus=$container[$i]['containerpackingliststatus'];
		$packinglistlink=$container[$i]['packinglistlink'];
		$invoicelink=$container[$i]['invoicelink'];
		$custominformationlink=$container[$i]['custominformationlink'];
		$internalpackinglist=$container[$i]['internalpackinglist'];
		$privatelabelproducts=$container[$i]['privatelabelproducts'];
		$musthaveproducts=$container[$i]['musthaveproducts'];
		$doesthiscontainercontains13G=$container[$i]['doesthiscontainercontains13G'];
		$shiptime=$container[$i]['shiptime'];
		$priority=$container[$i]['priority'];
		$toreal=$container[$i]['toreal'];
		$date1=$container[$i]['date1'];
		$date2=$container[$i]['date2'];
		$addtime=$container[$i]['addtime'];
		if($toreal=="-1"){
			$toreal=0;
		}
		
		if($addtime==""){
			$logintime=date("Y-m-d H:i:s", time());
		}else{
			$logintime=$addtime;
		}
		$find=false;

		

			$sql = "INSERT INTO container_cache (adduser,addtime,containercode,containersize,orderID
			,containernumber,containerstatus,packinglocation
			,packingdate,datetooceanvessel,nameofoceanvessel
			,oceanshippingcompany,distination,Importerofrecord
			,consignee,deliverycontactname,contactcellphone
			,contactemail,containerpackingliststatus,packinglistlink
			,invoicelink,custominformationlink,internalpackinglist
			,privatelabelproducts,musthaveproducts,doesthiscontainercontains13G,shiptime,priority,toreal,date1,date2)
			VALUES ('$user','$logintime','$containercode','$containersize','$orderID'
			,'$containernumber','$containerstatus','$packinglocation'
			,'$packingdate','$datetooceanvessel','$nameofoceanvessel'
			,'$oceanshippingcompany','$distination','$Importerofrecord'
			,'$consignee','$deliverycontactname','$contactcellphone'
			,'$contactemail','$containerpackingliststatus','$packinglistlink'
			,'$invoicelink','$custominformationlink','$internalpackinglist'
			,'$privatelabelproducts','$musthaveproducts','$doesthiscontainercontains13G','$shiptime','$priority','$toreal','$date1','$date2')";
			$itemcount=count($container[$i]['item']);
			if(mysqli_query($conn, $sql)){
				for ($k = 0; $k < $itemcount; $k++) {
					$producenumber = $container[$i]['item'][$k]['producenumber'];
					$order_id = $container[$i]['item'][$k]['order_id'];
					$productname = $container[$i]['item'][$k]['prod'];
					$prodA = $container[$i]['item'][$k]['prodA'];
					$placeqty = $container[$i]['item'][$k]['placeqty'];
					$baozhuang = "";
					$danweitiji = $container[$i]['item'][$k]['danweitiji'];
					$danweizhongliang = $container[$i]['item'][$k]['danweizhongliang'];
					$measurement = $danweitiji * $placeqty;
					$weight = $danweizhongliang * $placeqty;
					$EXhaoma = "";
					$containercode = $container[$i]['containercode'];
					$available = $container[$i]['item'][$k]['available'];
					 
					$sql = "INSERT INTO place_cache (producenumber, container, order_id, productname, prodA, placeqty, measurement, weight, baozhuang, danweitiji, danweizhongliang, EXhaoma, time, available)
							VALUES ('$producenumber', '$containercode', '$order_id', '$productname', '$prodA', '$placeqty', '$measurement', '$weight', '$baozhuang', '$danweitiji', '$danweizhongliang', '$EXhaoma', '$logintime', '$available')";
					mysqli_query($conn, $sql);
				}
			}

			
		}
	
			
		$arr = array ();
		array_push($arr, array('code' => 'add container_cache Success'));
		$json = json_encode((object)$arr);
		echo $json;
		
		
		/*{
  "page": 2,
  "ok": "0",
  "id": "90",
  "order_id": "226928",
  "status": "1",
  "user": "3032466037",
  "prod": "36 INCH GOLD SPARKLERS",
  "prodA": "FF009",
  "image": "FF009.jpg",
  "price": "34.60",
  "qty": "2000",
  "qtym": "0",
  "time": "2023-06-09 08:47:34",
  "orderinformation": "Joe LOPEZ",
  "contactperson": "Joe LOPEZ",
  "phone": "303-505-0215",
  "email": "joe36lopez@gmail.com",
  "date1": "1688108400000",
  "date2": "1690786800000",
  "importmode": "HTK import",
  "transportaddress": "5999 N PECOS ST DENVER, CO 80221",
  "description": "",
  "privateLabel": "no",
  "privateLabelRemarks": "",
  "danweitiji": "0.035",
  "danweizhongliang": "13",
  "quantity": 0,
  "produceplanlist": [],
  "available": 0,
  "fillqty": ""
}*/

		/*$containercode=$POST_['containercode'];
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
			array_push($arr, array('code' => 'add container Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}*/
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>