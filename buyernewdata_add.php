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

		$query= mysqli_query($conn,"select * from buyer_edit WHERE username='$username'");
		if(!$query){
			exit('find error');
		}
		while ($row=mysqli_fetch_assoc($query)){
			$find=true;
		}
		mysqli_free_result($query);
		if($find){
			
			mysqli_query($conn, "UPDATE buyer_edit SET nickname='$nickname' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET password='$password' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET type='$type' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET agreementname1='$agreementname1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET agreementname2='$agreementname2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET postal='$postal' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET bill='$bill' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customremarks='$customremarks' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET contentremarks='$contentremarks' WHERE username='$username'");

			mysqli_query($conn, "UPDATE buyer_edit SET customemail1='$customemail1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customemail2='$customemail2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customemail3='$customemail3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customphone1='$customphone1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customphone2='$customphone2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customphone3='$customphone3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customFname1='$customFname1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customFname2='$customFname2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customFname3='$customFname3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customLname1='$customLname1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customLname2='$customLname2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customLname3='$customLname3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customaddress1='$customaddress1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customaddress2='$customaddress2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customaddress3='$customaddress3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET faxnumber1='$faxnumber1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET faxnumber2='$faxnumber2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET faxnumber3='$faxnumber3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET landlinetelephone1='$landlinetelephone1' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET landlinetelephone2='$landlinetelephone2' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET landlinetelephone3='$landlinetelephone3' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customercode='$customercode' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET FEIN='$FEIN' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET sales='$sales' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET companyphone='$companyphone' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET companyemail='$companyemail' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET companyaddress='$companyaddress' WHERE username='$username'");

			mysqli_query($conn, "UPDATE buyer_edit SET lineofcreditofyear='$lineofcreditofyear' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET lineofcredit='$lineofcredit' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET pickupcount='$pickupcount' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET unpaid='$unpaid' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET customhouseagent='$customhouseagent' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET orderspecialuselabel='$orderspecialuselabel' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET lineofcreditofquarter='$lineofcreditofquarter' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET importcount='$importcount' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET expectlineofcredit='$expectlineofcredit' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET paymentformurl='$paymentformurl' WHERE username='$username'");
			mysqli_query($conn, "UPDATE buyer_edit SET preferencetransportationcompany='$preferencetransportationcompany' WHERE username='$username'");
			//mysqli_query($conn, "UPDATE buyer_edit SET username='$username' WHERE username='$username'");
		}else{
			$logintime=date("Y-m-d H:i:s");
			//$passwordmd5 = MD5($password);

			
			$sql = "INSERT INTO buyer_edit (nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3,customaddress1,customaddress2,customaddress3,faxnumber1,faxnumber2,faxnumber3,landlinetelephone1,landlinetelephone2,landlinetelephone3,customercode,FEIN,sales,companyphone,companyemail,companyaddress,lineofcreditofyear,lineofcredit,pickupcount,unpaid,customhouseagent,orderspecialuselabel,lineofcreditofquarter,importcount,expectlineofcredit,paymentformurl,preferencetransportationcompany,yesno,time)
			VALUES ('$nickname','$username','$password','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3','$customaddress1','$customaddress2','$customaddress3','$faxnumber1','$faxnumber2','$faxnumber3','$landlinetelephone1','$landlinetelephone2','$landlinetelephone3','$customercode','$FEIN','$sales','$companyphone','$companyemail','$companyaddress','$lineofcreditofyear','$lineofcredit','$pickupcount','$unpaid','$customhouseagent','$orderspecialuselabel','$lineofcreditofquarter','$importcount','$expectlineofcredit','$paymentformurl','$preferencetransportationcompany','0','$logintime')";
			
			//$sql = "INSERT INTO buyer_edit (nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3,customaddress1,customaddress2,customaddress3,faxnumber1,faxnumber2,faxnumber3,lineofcreditofyear,lineofcredit,pickupcount,unpaid,customhouseagent,orderspecialuselabel,lineofcreditofquarter,importcount,expectlineofcredit,paymentformurl,preferencetransportationcompany,yesno,time)
			//VALUES ('$nickname','$username','$password','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3','$customaddress1','$customaddress2','$customaddress3','$faxnumber1','$faxnumber2','$faxnumber3','$lineofcreditofyear','$lineofcredit','$pickupcount','$unpaid','$customhouseagent','$orderspecialuselabel','$lineofcreditofquarter','$importcount','$expectlineofcredit','$paymentformurl','$preferencetransportationcompany','0','$logintime')";
			
			//$sql = "INSERT INTO buyer_edit (nickname,username,password,type,agreementname1,agreementname2,postal,bill,customremarks,contentremarks,idlock,sessionkey,logintime,passtime,customemail1,customemail2,customemail3,customphone1,customphone2,customphone3,customFname1,customFname2,customFname3,customLname1,customLname2,customLname3,customaddress1,customaddress2,customaddress3,faxnumber1,faxnumber2,faxnumber3,landlinetelephone1,landlinetelephone2,landlinetelephone3,customercode,FEIN,sales,companyphone,companyemail,companyaddress,lineofcreditofyear,lineofcredit,pickupcount,unpaid,customhouseagent,orderspecialuselabel,lineofcreditofquarter,importcount,expectlineofcredit,paymentformurl,preferencetransportationcompany,yesno,time)
			//VALUES ('$nickname','$username','$password','$type','$agreementname1','$agreementname2','$postal','$bill','$customremarks','$contentremarks','$idlock','$sessionkey','$logintime','$logintime','$customemail1','$customemail2','$customemail3','$customphone1','$customphone2','$customphone3','$customFname1','$customFname2','$customFname3','$customLname1','$customLname2','$customLname3','$customaddress1','$customaddress2','$customaddress3','$faxnumber1','$faxnumber2','$faxnumber3','$landlinetelephone1','$landlinetelephone2','$landlinetelephone3','$customercode','$FEIN','$sales','$companyphone','$companyemail','$companyaddress','$lineofcreditofyear','$lineofcredit','$pickupcount','$unpaid','$customhouseagent','$orderspecialuselabel','$lineofcreditofquarter','$importcount','$expectlineofcredit','$paymentformurl','$preferencetransportationcompany','0','$logintime')";
				 
			mysqli_query($conn, $sql);
			
			
			$_level = $_SESSION['level'];
			$_uid=$_SESSION['uid'];
			$_username=$_SESSION['username'];
				
			$sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
			VALUES ('$_uid','$_username','$_level','buyer_edit','buyer_newdata','$_username','$logintime')";
			mysqli_query($conn, $sql);
				
		}
		$arr = array ();
		array_push($arr, array('code' => 'newdatasend success'));
		$json = json_encode((object)$arr);
		echo $json;
	 
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>