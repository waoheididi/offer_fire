<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if(isset($_SESSION['username'])){

	$un=$_SESSION['username'];

	$tel = $POST_['tel'];
	$fax = $POST_['fax'];
	$containercode = $POST_['containercode'];
	$container_no = $POST_['container_no'];
	$buyer=$POST_['buyer'];
	$address=$POST_['address'];
	$ship_to=$POST_['ship_to'];
	$contact=$POST_['contact'];
	$email=$POST_['email'];
	$date=$POST_['date'];
	$invoice=$POST_['invoice'];
	$loading_port=$POST_['loading_port'];
	$destination_port=$POST_['destination_port'];
	$F_P_M_I_C=$POST_['F_P_M_I_C'];

	$payment_due_date=$POST_['payment_due_date'];
	$S_T_I_U_D=$POST_['S_T_I_U_D'];
	$note1=$POST_['note1'];
	$note2=$POST_['note2'];
	
	$sql = "delete from form2 WHERE containercode='$containercode'"; 
	mysqli_query($conn, $sql);
	
	$sql = "INSERT INTO form2 (tel,fax,buyer,address_,ship_to,contact,email,date_,invoice,loading_port,destination_port,payment_due_date,F_P_M_I_C,S_T_I_U_D,note1,note2,containercode,container_no)
	VALUES ('$tel','$fax','$buyer','$address','$ship_to','$contact','$email','$date','$invoice','$loading_port','$destination_port','$payment_due_date','$F_P_M_I_C','$S_T_I_U_D','$note1','$note2','$containercode','$container_no')";

	if(mysqli_query($conn, $sql)){

		$arr = array ();
		array_push($arr, array('code' => 'add Success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'add Error'));
		$json = json_encode((object)$arr);
		echo $json;
	}
	

}else{
		$arr = array ();
		array_push($arr, array('code' => 'login status error'));
		$json = json_encode((object)$arr);
		echo $json;
		exit;
 }

?>