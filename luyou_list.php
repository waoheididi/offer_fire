<?php


require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

 
if($_SESSION['level']==1) {

	$query = mysqli_query($conn, "select * from luyoubiao");
	 if(!$query){
		exit('find error');
	 }
	 $arr = array ();
	 while ($row=mysqli_fetch_assoc($query)){
		array_push($arr, array('id' => $row['id'],'lujing' => $row['lujing'],'mingcheng' => $row['mingcheng'],'zujian' => $row['zujian'],'parent_id' => $row['parent_id'],'index_id' => $row['index_id'],'hidden' => $row['hidden'],'time' => $row['time']));
	 }
		 
	 $json = json_encode($arr);
	 echo $json;
	 mysqli_free_result($query);
	 mysqli_close($conn);
}else{
	$arr = array ();
	array_push($arr, array('code' => 'userlevel error'));
	$json = json_encode((object)$arr);
	echo $json;
}

?>