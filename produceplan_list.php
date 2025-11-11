<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $prodA = $POST_['prodA'];
 
 $ASCDESCTYPE="DESC";

 $query= mysqli_query($conn,"select * from storehouse WHERE prodA='$prodA' ORDER BY id $ASCDESCTYPE");
 if(!$query){
	//exit('find error');
 }
 $storehouse_qty=0;
 while ($row=mysqli_fetch_assoc($query)){
	 $storehouse_qty=$storehouse_qty+$row['quantity'];
	 //$batch=$row['batch'];
 }
 mysqli_free_result($query);

  // $query= mysqli_query($conn,"select * from productionschedule WHERE goodsname='$prodA' ORDER BY id $ASCDESCTYPE"); 2023/12/10
  $query= mysqli_query($conn,"select * from productionschedule_n WHERE chanpindaima='$prodA' and shangjianpihao!='' ORDER BY id $ASCDESCTYPE");

 if(!$query){
	//exit('find error');
 }
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$goodsname=$row['chanpindaima'];
	$producenumber=$row['shangjianpihao'];
	//$estimatequantity=$row['estimatequantity'];
    //$realityquantity=$row['realityquantity'];
	//array_push($arr, array('code' => 'produceplanlist','producenumber' => $producenumber,'goodsname' => $goodsname,'estimatequantity' => $estimatequantity,'realityquantity' => $realityquantity,'storehouse_qty' => $storehouse_qty));
	array_push($arr, array('code' => 'produceplanlist','producenumber' => $producenumber,'goodsname' => $goodsname,'storehouse_qty' => $storehouse_qty));
 }
 $json = json_encode((object)$arr);
 echo $json;
 mysqli_free_result($query);
 
 mysqli_close($conn);

?>