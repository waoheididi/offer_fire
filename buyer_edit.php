<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){
	$idlock = 0;
	$sessionkey = rand(100000,1000000);

	//$username =$POST_['username'];
	$_id =$POST_['id'];
	$idlock = $POST_['idlock'];
	$nickname =$POST_['nickname'];
	$password = $POST_['password'];
	$type = $POST_['type'];
	$agreementname1 = $POST_['agreementname1'];
	$agreementname2 = $POST_['agreementname2'];
	$postal = $POST_['postal'];
	$bill = $POST_['bill'];
	$customremarks = $POST_['customremarks'];
	$contentremarks = $POST_['contentremarks'];
	$customemail1 = $POST_['customemail1'];
	$customemail2 = $POST_['customemail2'];
	$customemail3 = $POST_['customemail3'];
	$customphone1 = $POST_['customphone1'];
	$customphone2 = $POST_['customphone2'];
	$customphone3 = $POST_['customphone3'];
	$customFname1 = $POST_['customFname1'];
	$customFname2 = $POST_['customFname2'];
	$customFname3 = $POST_['customFname3'];
	$customLname1 = $POST_['customLname1'];
	$customLname2 = $POST_['customLname2'];
	$customLname3 = $POST_['customLname3'];
	$customaddress1 = $POST_['customaddress1'];
	$customaddress2 = $POST_['customaddress2'];
	$customaddress3 = $POST_['customaddress3'];
	$faxnumber1 = $POST_['faxnumber1'];
	$faxnumber2 = $POST_['faxnumber2'];
	$faxnumber3 = $POST_['faxnumber3'];
	$landlinetelephone1 = $POST_['landlinetelephone1'];
	$landlinetelephone2 = $POST_['landlinetelephone2'];
	$landlinetelephone3 = $POST_['landlinetelephone3'];
	$customercode = $POST_['customercode'];
	$FEIN = $POST_['FEIN'];
	$sales = $POST_['sales'];
	$companyphone = $POST_['companyphone'];
	$companyemail = $POST_['companyemail'];
	$companyaddress = $POST_['companyaddress'];

	$lineofcreditofyear = $POST_['lineofcreditofyear'];
	$lineofcredit = $POST_['lineofcredit'];
	$pickupcount = $POST_['pickupcount'];
	$unpaid = $POST_['unpaid'];
	$customhouseagent = $POST_['customhouseagent'];
	$orderspecialuselabel = $POST_['orderspecialuselabel'];
	$lineofcreditofquarter = $POST_['lineofcreditofquarter'];
	$importcount = $POST_['importcount'];
	$expectlineofcredit = $POST_['expectlineofcredit'];
	$paymentformurl = $POST_['paymentformurl'];
	$preferencetransportationcompany = $POST_['preferencetransportationcompany'];


	$find = false;

		/*$query= mysqli_query($conn,"select * from buyer WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);*/
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have buyer'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$logintime=date("Y-m-d H:i:s");
			$passwordmd5 = MD5($password);

			
			mysqli_query($conn,"UPDATE buyer SET idlock='$idlock' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET nickname='$nickname' WHERE id='$_id'");
			if($password!=""){
				mysqli_query($conn,"UPDATE buyer SET password='$passwordmd5' WHERE id='$_id'");
			}
			mysqli_query($conn,"UPDATE buyer SET type='$type' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET agreementname1='$agreementname1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET agreementname2='$agreementname2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET postal='$postal' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET bill='$bill' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customremarks='$customremarks' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET contentremarks='$contentremarks' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customemail1='$customemail1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customemail2='$customemail2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customemail3='$customemail3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customphone1='$customphone1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customphone2='$customphone2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customphone3='$customphone3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customFname1='$customFname1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customFname2='$customFname2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customFname3='$customFname3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customLname1='$customLname1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customLname2='$customLname2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customLname3='$customLname3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customaddress1='$customaddress1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customaddress2='$customaddress2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customaddress3='$customaddress3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET faxnumber1='$faxnumber1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET faxnumber2='$faxnumber2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET faxnumber3='$faxnumber3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET landlinetelephone1='$landlinetelephone1' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET landlinetelephone2='$landlinetelephone2' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET landlinetelephone3='$landlinetelephone3' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customercode='$customercode' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET FEIN='$FEIN' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET sales='$sales' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET companyphone='$companyphone' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET companyemail='$companyemail' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET companyaddress='$companyaddress' WHERE id='$_id'");
			
			mysqli_query($conn,"UPDATE buyer SET lineofcreditofyear='$lineofcreditofyear' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET lineofcredit='$lineofcredit' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET pickupcount='$pickupcount' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET unpaid='$unpaid' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET customhouseagent='$customhouseagent' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET orderspecialuselabel='$orderspecialuselabel' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET lineofcreditofquarter='$lineofcreditofquarter' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET importcount='$importcount' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET expectlineofcredit='$expectlineofcredit' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET paymentformurl='$paymentformurl' WHERE id='$_id'");
			mysqli_query($conn,"UPDATE buyer SET preferencetransportationcompany='$preferencetransportationcompany' WHERE id='$_id'");


			$_level = $_SESSION['level'];
			$_uid=$_SESSION['uid'];
			$_username=$_SESSION['username'];
				
			$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','buyer','register','$_username','$logintime')";
			mysqli_query($conn, $sql);
				
				
			$arr = array ();
			array_push($arr, array('code' => 'buyer_edit success'));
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