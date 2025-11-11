<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $ASCDESCTYPE="DESC";
 $ASCDESCTYPE="ASC";
 $containercode=$POST_['containercode'];
 $query= mysqli_query($conn,"select * from container_place WHERE containercode='$containercode' ORDER BY timeid $ASCDESCTYPE");

 if(!$query){
	exit('find error');
 }
 $buyer="";
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	array_push($arr, array('order_id' => $row['order_id'],'date1' => $row['date1'],'date2' => $row['date2'],
	'meixiangshangpinrongliang' => $row['meixiangshangpinrongliang'],'containercode' => $row['containercode'],'timeid' => $row['timeid'],'prodA' => $row['prodA'],'producenumber' => $row['producenumber'],'content' => $row['content'],'qty' => $row['qty'],'qtym' => $row['qtym'],'CBM' => $row['CBM'],'ALLCBM' => $row['ALLCBM'],'weight' => $row['weight'],'allweight' => $row['allweight'],'batch' => $row['batch'],'storehouse' => $row['storehouse'],'notes' => $row['notes']));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>
