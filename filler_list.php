<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

$containercode = $POST_['containercode'];

$query = mysqli_query($conn, "select * from filler WHERE containercode='$containercode'");
 if(!$query){
	exit('find error');
 }
 $arr = array ();
 while ($row=mysqli_fetch_assoc($query)){
	$danweitiji='';
	$danweizhongliang='';
	$baozhuang='';
	$shangpinbianhao = $row['shangpinbianhao'];
	$query2= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
	if(!$query2){
	}
	while ($row2=mysqli_fetch_assoc($query2)){
		$danweitiji=$row2['danweitiji'];
		$danweizhongliang=$row2['danweizhongliang'];
		$baozhuang=$row2['baozhuang'];
	}
	array_push($arr, array('id' => $row['id'],'order_id' => $row['order_id'],'ps' => $row['ps'],'prodA' => $row['shangpinbianhao'],'prod' => $row['prod'],'baozhuang' => $baozhuang,'placeqty' => $row['placeqty'],'danweitiji' => $danweitiji,'danweizhongliang' => $danweizhongliang,'time' => $row['time']));
 }
	 
 $json = json_encode((object)$arr);
 echo $json;
 
 mysqli_close($conn);

?>