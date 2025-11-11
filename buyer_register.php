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

	$username =$POST_['username'];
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

		$query= mysqli_query($conn,"select * from buyer WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);
		if($find){
			$arr = array ();
			array_push($arr, array('code' => 'have buyer'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			$logintime=date("Y-m-d H:i:s");
			$passwordmd5 = MD5($password);


			$sql = "INSERT INTO buyer (nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3,customaddress1,customaddress2,customaddress3,faxnumber1,faxnumber2,faxnumber3,landlinetelephone1,landlinetelephone2,landlinetelephone3,customercode,FEIN,sales,companyphone,companyemail,companyaddress,lineofcreditofyear,lineofcredit,pickupcount,unpaid,customhouseagent,orderspecialuselabel,lineofcreditofquarter,importcount,expectlineofcredit,paymentformurl,preferencetransportationcompany)
			VALUES ('$nickname','$username','$passwordmd5','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3','$customaddress1','$customaddress2','$customaddress3','$faxnumber1','$faxnumber2','$faxnumber3','$landlinetelephone1','$landlinetelephone2','$landlinetelephone3','$customercode','$FEIN','$sales','$companyphone','$companyemail','$companyaddress','$lineofcreditofyear','$lineofcredit','$pickupcount','$unpaid','$customhouseagent','$orderspecialuselabel','$lineofcreditofquarter','$importcount','$expectlineofcredit','$paymentformurl','$preferencetransportationcompany')";
				 
			//$sql = "INSERT INTO buyer (nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3,customaddress1,customaddress2,customaddress3)
			//VALUES ('$nickname','$username','$passwordmd5','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3','$customaddress1','$customaddress2','$customaddress3')";
				
			mysqli_query($conn, $sql);
			
			
			$_level = $_SESSION['level'];
			$_uid=$_SESSION['uid'];
			$_username=$_SESSION['username'];
				
			$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','buyer','register','$_username','$logintime')";
			mysqli_query($conn, $sql);
				
				
			$arr = array ();
			array_push($arr, array('code' => 'buyer success'));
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