<?php

require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');

	//if($_SESSION['level']==1) {

		$order_id = $POST_['order_id'];
		
		$query= mysqli_query($conn,"select * from price WHERE order_id='$order_id'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$un = $POST_['user'];
		}
		mysqli_free_result($query);

		$query= mysqli_query($conn,"select * from buyer WHERE username='$un'");
		if(!$query){
			exit('find error');
		}
		
		$arr = array ();
		while ($row=mysqli_fetch_assoc($query)){
			array_push($arr, array('customemail1' => $row['customemail1'],'customemail2' => $row['customemail2'],'customemail3' => $row['customemail3'],'customphone1' => $row['customphone1'],'customphone2' => $row['customphone2'],'customphone3' => $row['customphone3'],'customFname1' => $row['customFname1'],'customFname2' => $row['customFname2'],'customFname3' => $row['customFname3']
			,'customLname1' => $row['customLname1'],'customLname2' => $row['customLname2'],'customLname3' => $row['customLname3']
			,'customaddress1' => $row['customaddress1'],'customaddress2' => $row['customaddress2'],'customaddress3' => $row['customaddress3']
			,'faxnumber1' => $row['faxnumber1'],'faxnumber2' => $row['faxnumber2'],'faxnumber3' => $row['faxnumber3']
			,'landlinetelephone1' => $row['landlinetelephone1'],'landlinetelephone2' => $row['landlinetelephone2'],'landlinetelephone3' => $row['landlinetelephone3']));
		}
		mysqli_free_result($query);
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