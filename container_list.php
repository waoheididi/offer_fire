<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $containercode=$POST_['containercode'];
 $pages = $POST_['pages'];
 $pagemax = $POST_['pagemax'];
  
$pages=$pages-1;
$pages1=$pages*$pagemax;
$limit =' limit '.$pages1.','.$pagemax;
$ASCDESCTYPE="DESC";
$selectdbnum=0;

 
if($containercode==""){
	$query= mysqli_query($conn,"select * from container ORDER BY id $ASCDESCTYPE $limit");
   
	$query_= mysqli_query($conn,"select * from container");
}else{
	$query= mysqli_query($conn,"select * from container WHERE containercode='$containercode' ORDER BY id $ASCDESCTYPE $limit");
   
	$query_= mysqli_query($conn,"select * from container WHERE containercode='$containercode'");
}

 //$order_id=$POST_['order_id'];
 //$query= mysqli_query($conn,"select * from container WHERE name='$container'");
while ($row_ = mysqli_fetch_assoc($query_)) {
	$selectdbnum=$selectdbnum+1;
}
mysqli_free_result($query_);
 if(!$query){
	exit('find error');
 }
 $buyer="";
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$oid=$row["orderID"];
	if($oid!=""){
		$query1= mysqli_query($conn,"select * from price WHERE order_id='$oid'");
		if(!$query1){
			//exit('find error');
		}
		while ($row1=mysqli_fetch_assoc($query1)){
			$buyer=$row1["user"];
		}
	}

	 array_push($arr, array('page' => $selectdbnum,'id' => $row['id'],'buyer' => $buyer,'adduser' => $row['adduser'],'addtime' => $row['addtime'],
	 'containercode' => $row['containercode'],'containersize' => $row['containersize'],'orderID' => $row['orderID'],
	 'containernumber' => $row['containernumber'],'containerstatus' => $row['containerstatus'],'packinglocation' => $row['packinglocation'],
	 'packingdate' => $row['packingdate'],'datetooceanvessel' => $row['datetooceanvessel'],'nameofoceanvessel' => $row['nameofoceanvessel'],
	 'oceanshippingcompany' => $row['oceanshippingcompany'],'distination' => $row['distination'],'Importerofrecord' => $row['Importerofrecord'],
	 'consignee' => $row['consignee'],'deliverycontactname' => $row['deliverycontactname'],'contactcellphone' => $row['contactcellphone'],
	 'contactemail' => $row['contactemail'],'containerpackingliststatus' => $row['containerpackingliststatus'],'packinglistlink' => $row['packinglistlink'],
	 'invoicelink' => $row['invoicelink'],'custominformationlink' => $row['custominformationlink'],'internalpackinglist' => $row['internalpackinglist'],
	 'privatelabelproducts' => $row['privatelabelproducts'],'musthaveproducts' => $row['musthaveproducts'],'doesthiscontainercontains13G' => $row['doesthiscontainercontains13G'],
	 'status' => $row['status']));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>