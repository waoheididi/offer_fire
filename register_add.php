<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

		$CNAME=$POST_['CNAME'];
		$CADDRESS=$POST_['CADDRESS'];
		$CEMAIL=$POST_['CEMAIL'];
		$CPHONE=$POST_['CPHONE'];
		$FNAME=$POST_['FNAME'];
		$LNAME=$POST_['LNAME'];
		$EMAIL=$POST_['EMAIL'];
		$PHONE=$POST_['PHONE'];
		$logintime=date("Y-m-d H:i:s");

		
		$sql = "INSERT INTO register (CNAME,CADDRESS,CEMAIL,CPHONE,FNAME,LNAME,EMAIL,PHONE,YESNO,time)
		VALUES ('$CNAME','$CADDRESS','$CEMAIL','$CPHONE','$FNAME','$LNAME','$EMAIL','$PHONE','0','$logintime')";
		if(mysqli_query($conn, $sql)){

			$arr = array ();
			array_push($arr, array('code' => 'add place Success'));
			$json = json_encode((object)$arr);
			echo $json;
		}else{
			
			$arr = array ();
			array_push($arr, array('code' => 'add place Error','CNAME' => $CNAME,'CADDRESS' => $CADDRESS,'CEMAIL' => $CEMAIL,'CPHONE' =>$CPHONE,'FNAME' => $FNAME,'LNAME' => $LNAME,'EMAIL' => $EMAIL,'PHONE' => $PHONE,'logintime' => $logintime));
			$json = json_encode((object)$arr);
			echo $json;
		}
		
		

	

?>