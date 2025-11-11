<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $containercode=$POST_['containercode'];
 
 $ASCDESCTYPE="DESC";

 $query= mysqli_query($conn,"select * from storehouse WHERE status='$containercode' ORDER BY id $ASCDESCTYPE");

 if(!$query){
	exit('find error');
 }
 
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	 array_push($arr, array('id' => $row['id'],'target' => $row['target'],'productname' => $row['productname'],'prodA' => $row['prodA'],'storehousename' => $row['storehousename'],'position' => $row['position'],'quantity' => $row['quantity'],'testedby' => $row['testedby'],'detectiontime' => $row['detectiontime'],'warehousingtime' => $row['warehousingtime'],'CIQ' => $row['CIQ'],'baozhuang' => $row['baozhuang'],'CBM' => $row['CBM'],'ALLCBM' => $row['ALLCBM'],'weight' => $row['weight'],'allweight' => $row['allweight'],'meixiangshangpinrongliang' => $row['meixiangshangpinrongliang'],'box' => $row['box'],'notes' => $row['notes']));
 }
 mysqli_free_result($query);
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>