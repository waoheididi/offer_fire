<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
		
	$find=false;
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];
	
	$pages=$pages-1;
	$pages1=$pages*$pagemax;
	$limit =' limit '.$pages1.','.$pagemax;
	$ASCDESCTYPE="DESC";

	$query= mysqli_query($conn,"select * from register ORDER BY time $ASCDESCTYPE $limit");	
	if(!$query){
	}
	$arr = array ();
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
		array_push($arr, array('id' => $row['id'],'CNAME' => $row['CNAME'],'CADDRESS' => $row['CADDRESS'],'CEMAIL' => $row['CEMAIL'],'CPHONE' => $row['CPHONE'],'FNAME' => $row['FNAME'],'LNAME' => $row['LNAME'],'EMAIL' => $row['EMAIL'],'PHONE' => $row['PHONE'],'YESNO' => $row['YESNO'],'time' => $row['time']));
	}
	if($find){
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'not data'));
		$json = json_encode((object)$arr);
		echo $json;
	}

	mysqli_close($conn);

?>