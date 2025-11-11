<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	//if($_SESSION['level']==1) {
		$mode = $POST_['mode'];
	
		$query= mysqli_query($conn,"select * from supplier WHERE mode='$mode'");
		if(!$query){
			exit('find error');
		}
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('id' => $row['id'],'username' => $row['username'],'nickname' => $row['nickname'],'idlock' => $row['idlock'],'logintime' => $row['logintime'],'type' => $row['type'],'agreementname1' => $row['agreementname1'],'agreementname2' => $row['agreementname2'],'postal' => $row['postal'],'bill' => $row['bill'],'customremarks' => $row['customremarks'],'contentremarks' => $row['contentremarks'],'customemail1' => $row['customemail1'],'customemail2' => $row['customemail2'],'customemail3' => $row['customemail3'],'customphone1' => $row['customphone1'],'customphone2' => $row['customphone2'],'customphone3' => $row['customphone3'],'customFname1' => $row['customFname1'],'customFname2' => $row['customFname2'],'customFname3' => $row['customFname3'],'customLname1' => $row['customLname1'],'customLname2' => $row['customLname2'],'customLname3' => $row['customLname3']));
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