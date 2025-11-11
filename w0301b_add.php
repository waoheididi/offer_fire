<?php
 
require("getbase.php");
 $conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
 if (!$conn) {
     die("Connection failed: " . mysqli_connect_error());
 }
 mysqli_query($conn,'set names utf8');
 
 if(isset($_SESSION['username'])){

	$data = $POST_['data'];

	$find = false;
	$findvar3=$data[0]['var4'];
	$query= mysqli_query($conn,"select * from w0301b WHERE var3='$findvar3'");
	if(!$query){
	}
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
	}
	mysqli_free_result($query);

	for ($i = 0; $i < count($data); $i++) {
		if($find==false){

			$logintime=date("Y-m-d H:i:s");

			$var1=$data[$i]['var1'];
			$var2=$data[$i]['var2'];
			$var3=$data[$i]['var3'];
			$var4=$data[$i]['var4'];
			$var5=$data[$i]['var5'];
			$var6=$data[$i]['var6'];
			$var7=$data[$i]['var7'];
			$var8=$data[$i]['var8'];
			$var9=$data[$i]['var9'];
			$var10=$data[$i]['var10'];
			$var11=$data[$i]['var11'];
			$var12=$data[$i]['var12'];
			$var13=$data[$i]['var13'];
			$var14=$data[$i]['var14'];
			$var15=$data[$i]['var15'];
			$var16=$data[$i]['var16'];
			$var17=$data[$i]['var17'];
			$var18=$data[$i]['var18'];
			$var19=$data[$i]['var19'];
			$var20=$data[$i]['var20'];
			$var21=$data[$i]['var21'];
			$var22=$data[$i]['var22'];
			$var23=$data[$i]['var23'];
			$var24=$data[$i]['var24'];
			$var25=$data[$i]['var25'];
			$var26=$data[$i]['var26'];
			$var27=$data[$i]['var27'];
			$var28=$data[$i]['var28'];
			$var29=$data[$i]['var29'];
			$var30=$data[$i]['var30'];
			$var31=$data[$i]['var31'];
			$var32=$data[$i]['var32'];
			$var33=$data[$i]['var33'];
			$var34=$data[$i]['var34'];
			$var35=$data[$i]['var35'];
			$var36=$data[$i]['var36'];
			$var37=$data[$i]['var37'];
			$var38=$data[$i]['var38'];
			$var39=$data[$i]['var39'];
			$var40=$data[$i]['var40'];
			$labelCheck=$data[$i]['labelCheck'];
				
			$sql = "INSERT INTO w0301b (time,labelCheck,var1,var2,var3,var4,var5,var6,var7,var8,var9,var10,var11,var12,var13,var14,var15,var16,var17,var18,var19,var20,var21,var22,var23,var24,var25,var26,var27,var28,var29,var30,var31,var32,var33,var34,var35,var36,var37,var38,var39,var40)
			VALUES ('$logintime','$labelCheck',
			'$var1','$var2','$var3','$var4','$var5','$var6','$var7','$var8','$var9','$var10',
			'$var11','$var12','$var13','$var14','$var15','$var16','$var17','$var18','$var19','$var20',
			'$var21','$var22','$var23','$var24','$var25','$var26','$var27','$var28','$var29','$var30',
			'$var31','$var32','$var33','$var34','$var35','$var36','$var37','$var38','$var39','$var40'
			)";
			mysqli_query($conn, $sql);
		
		}
	}
	$arr = array ();
	array_push($arr, array('code' => 'add success'));
	$json = json_encode((object)$arr);
	echo $json;

	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
