<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	$order_id = $POST_['order_id'];
	
	$arr = array ();
	array_push($arr, array('code' => 'nodata'));
	$json = json_encode((object)$arr);
	
	$query= mysqli_query($conn,"select * from container_cache WHERE orderID='$order_id' ORDER BY addtime DESC");
	$arr = array ();
	if($query){
		while ($row=mysqli_fetch_assoc($query)){
			$containercode=$row["containercode"];
			$date1=intval($row["date1"]);
			$date2=intval($row["date2"]);
			$query1= mysqli_query($conn,"select * from place_cache WHERE container='$containercode'");
			$arr1 = array ();
			if($query1){
				while ($row1=mysqli_fetch_assoc($query1)){
					array_push($arr1, array('id' => $row1['id'],'producenumber' => $row1['producenumber'],'container' => $row1['container'],'order_id' => $row1['order_id'],'prod' => $row1['productname'],'prodA' => $row1['prodA'],'placeqty' => $row1['placeqty'],'measurement' => $row1['measurement'],'weight' => $row1['weight'],'baozhuang' => $row1['baozhuang'],'danweitiji' => $row1['danweitiji'],'danweizhongliang' => $row1['danweizhongliang'],'EXhaoma' => $row1['EXhaoma'],'time' => $row1['time'],'batch' => $row1['batch'],'location' => $row1['location'],'available' => $row1['available'],'toreal' => $row1['toreal']));
				}
			}
			mysqli_free_result($query1);
			array_push($arr, array('item' => $arr1,'id' => $row['id'],
			'date1' => $date1,
			'date2' => $date2,
			'adduser' => $row['adduser'],
			'addtime' => $row['addtime'],
			'containercode' => $row["containercode"],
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
			'shiptime' => $row['shiptime'],
			'priority' => $row['priority'],
			'toreal' => $row['toreal'],
			'status' => $row['status']));
			
			/*$arr['container_cache']=array(
			'item' => $arr1,
			'id' => $row['id'],
			'adduser' => $row['adduser'],
			'addtime' => $row['addtime'],
			'containercode' => $row["containercode"],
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
			'status' => $row['status']);*/
			$json = json_encode((object)$arr);
		}
	}
	mysqli_free_result($query);
	echo $json;
  
 
 mysqli_close($conn);

?>