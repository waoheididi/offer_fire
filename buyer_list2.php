<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	
 	if(isset($_SESSION['username'])){
		$username=$_SESSION['username'];
		$query= mysqli_query($conn,"select * from buyer WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			if($row['customemail1']!=""){
				array_push($arr, array('id' => $row['id'],'customemail1' => $row['customemail1'],'customphone1' => $row['customphone1'],'customFname1' => $row['customFname1'],'customLname1' => $row['customLname1'],'customaddress1' => $row['customaddress1']));
			}
			if($row['customemail2']!=""){
				array_push($arr, array('id' => $row['id'],'customemail2' => $row['customemail2'],'customphone2' => $row['customphone2'],'customFname2' => $row['customFname2'],'customLname2' => $row['customLname2'],'customaddress2' => $row['customaddress2']));
			}
			if($row['customemail3']!=""){
				array_push($arr, array('id' => $row['id'],'customemail3' => $row['customemail3'],'customphone3' => $row['customphone3'],'customFname3' => $row['customFname3'],'customLname3' => $row['customLname3'],'customaddress3' => $row['customaddress3']));
			}
		}
		$json = json_encode((object)$arr);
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