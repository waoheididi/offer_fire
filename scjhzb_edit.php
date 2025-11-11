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

	$shangpinbianhao =$POST_['shangpinbianhao'];
	$xsyczjdsl = $POST_['xsyczjdsl'];
	$jhscxds_t =$POST_['jhscxds_t'];
	$jhscxds_q =$POST_['jhscxds_q'];
		
	mysqli_query($conn,"UPDATE basedata SET scjhzb='$xsyczjdsl' WHERE shangpinbianhao='$shangpinbianhao'");

	$jhscxds_t_arr = explode(",", $jhscxds_t);
	$jhscxds_q_arr = explode(",", $jhscxds_q);
	
	for($i=0; $i<=count($jhscxds_t_arr)-1; $i++){
		$_jhscxds_t=$jhscxds_t_arr[$i];
		$_jhscxds_q=$jhscxds_q_arr[$i];

		mysqli_query($conn,"UPDATE jhxds SET quantity='$_jhscxds_q' WHERE prodA='$shangpinbianhao' and title='$_jhscxds_t'");
	}



	// $_level = $_SESSION['level'];
	// $_uid=$_SESSION['uid'];
	// $_username=$_SESSION['username'];
				
	// $sql = "INSERT INTO log (uid,username,level,targettable,instruct,var,time)
	// VALUES ('$_uid','$_username','$_level','supplier','edit','$_username','$logintime')";
	// mysqli_query($conn, $sql);
				
				
	$arr = array ();
	array_push($arr, array('code' => 'scjhzb_edit success'));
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