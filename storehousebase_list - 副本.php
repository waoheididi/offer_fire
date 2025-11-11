<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 $name=$POST_['name'];

 if($name==""){
	$query1= mysqli_query($conn,"select * ,count(distinct name) from storehouse_base group BY name");
	$arrall = array ();
	while ($row1=mysqli_fetch_assoc($query1)){
		$name_=$row1['name'];
		$query= mysqli_query($conn,"select * from storehouse_base WHERE name='$name_'");
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){ 
			array_push($arr, array('id' => $row['id'],'fullname' => $row['fullname'],'nickname' => $row['nickname'],'contact' => $row['contact'],'phone' => $row['phone'],'address' => $row['address']));
		}
		array_push($arrall , array('name' => $name_, 'arr' => $arr));
		mysqli_free_result($query);
	}
	$json = json_encode((object)$arrall);
	echo $json;

	mysqli_free_result($query1);

 }else{
	$query= mysqli_query($conn,"select * from storehouse_base WHERE name='$name'");
	
	if(!$query){
		exit('find error');
	 }
	 $arrall = array ();
	 $arr = array ();
	 while ($row=mysqli_fetch_assoc($query)){
		array_push($arr, array('id' => $row['id'],'fullname' => $row['fullname'],'nickname' => $row['nickname'],'contact' => $row['contact'],'phone' => $row['phone'],'address' => $row['address']));
	}
	array_push($arrall , array('name' => $name, 'arr' => $arr));
	
	 $json = json_encode((object)$arrall);
	 echo $json;
	 
	 mysqli_free_result($query);
 }

 mysqli_close($conn);

?>