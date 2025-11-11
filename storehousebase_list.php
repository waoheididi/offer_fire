<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $name=$POST_['name'];

 if($name==""){
	$query= mysqli_query($conn,"select * from storehouse_base");
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){ 
			
			array_push($arr, array('id' => $row['id'],'fullname' => $row['fullname'],'contact' => $row['contact'],'phone' => $row['phone'],'address' => $row['address'],'level' => $row['level'],'building' => $row['building'],'door' => $row['door'],'zone' => $row['zone'],'town' => $row['town'],'size' => $row['size'],'note' => $row['note']));
		}
	// array_push($arrall , array('name' => $name_, 'arr' => $arr));
	mysqli_free_result($query);
	$json = json_encode((object)$arr);
	echo $json;

 }else{
	$query= mysqli_query($conn,"select * from storehouse_base WHERE name='$name'");
	
	if(!$query){
		exit('find error');
	 }
	 $arrall = array ();
	 $arr = array ();
	 while ($row=mysqli_fetch_assoc($query)){
		array_push($arr, array('id' => $row['id'],'name' => $row['name'],'fullname' => $row['fullname'],'contact' => $row['contact'],'phone' => $row['phone'],'address' => $row['address'],'level' => $row['level'],'building' => $row['building'],'door' => $row['door'],'zone' => $row['zone'],'town' => $row['town'],'size' => $row['size'],'note' => $row['note']));
	}
	// array_push($arrall , array('name' => $name, 'arr' => $arr));
	
	 $json = json_encode((object)$arr);
	 echo $json;
	 
	 mysqli_free_result($query);
 }

 mysqli_close($conn);

?>