<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	//if($_SESSION['level']==1) {
		
		$ASCDESCTYPE="DESC";
		$query= mysqli_query($conn,"select * from sale ORDER BY id $ASCDESCTYPE");
		
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'name' => $row['name'],'avatar' => $row['avatar'],'position' => $row['position'],'companyemail' => $row['companyemail'],'companyphone' => $row['companyphone'],'privatephone' => $row['privatephone'],'privateemail' => $row['privateemail'],'description' => $row['description']));
		}

		$json = json_encode((object)$arr);
		echo $json;
		mysqli_free_result($query);
		mysqli_close($conn);
	/*}else{
		$arr = array ();
		array_push($arr, array('code' => 'userlevel error'));
		$json = json_encode((object)$arr);
		echo $json;
	}*/
?>