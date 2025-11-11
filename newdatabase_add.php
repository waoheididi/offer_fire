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
	$findvar3=$data[0]['var3'];
	$query= mysqli_query($conn,"select * from newbasedata WHERE var3='$findvar3'");
	if(!$query){
	}
	while ($row=mysqli_fetch_assoc($query)){
		$find=true;
	}
	mysqli_free_result($query);

	if($find==false){
		for ($i = 0; $i < count($data); $i++) {
			$logintime=date("Y-m-d H:i:s");
			$bzfzr=mysqli_real_escape_string($conn,$data[$i]['bzfzr']);
			$tiaokuan=mysqli_real_escape_string($conn,$data[$i]['tiaokuan']);
			$labelCheck=mysqli_real_escape_string($conn,$data[$i]['labelCheck']);
			$var1=mysqli_real_escape_string($conn,$data[$i]['var1']);
			$var2=mysqli_real_escape_string($conn,$data[$i]['var2']);
			$var3=mysqli_real_escape_string($conn,$data[$i]['var3']);
			$var4=mysqli_real_escape_string($conn,$data[$i]['var4']);
			$var5=mysqli_real_escape_string($conn,$data[$i]['var5']);
			$var6=mysqli_real_escape_string($conn,$data[$i]['var6']);
			$var7=mysqli_real_escape_string($conn,$data[$i]['var7']);
			$var8=mysqli_real_escape_string($conn,$data[$i]['var8']);
			$var9=mysqli_real_escape_string($conn,$data[$i]['var9']);
			$var10=mysqli_real_escape_string($conn,$data[$i]['var10']);
			$var11=mysqli_real_escape_string($conn,$data[$i]['var11']);
			$var12=mysqli_real_escape_string($conn,$data[$i]['var12']);
			$var13=mysqli_real_escape_string($conn,$data[$i]['var13']);
			$var14=mysqli_real_escape_string($conn,$data[$i]['var14']);
			$var15=mysqli_real_escape_string($conn,$data[$i]['var15']);
			$var16=mysqli_real_escape_string($conn,$data[$i]['var16']);
			$var17=mysqli_real_escape_string($conn,$data[$i]['var17']);
			$var18=mysqli_real_escape_string($conn,$data[$i]['var18']);
			$var19=mysqli_real_escape_string($conn,$data[$i]['var19']);
			$var20=mysqli_real_escape_string($conn,$data[$i]['var20']);
			$var21=mysqli_real_escape_string($conn,$data[$i]['var21']);
			$var22=mysqli_real_escape_string($conn,$data[$i]['var22']);
			$var23=mysqli_real_escape_string($conn,$data[$i]['var23']);
			$var24=mysqli_real_escape_string($conn,$data[$i]['var24']);
			$var25=mysqli_real_escape_string($conn,$data[$i]['var25']);
			$var26=mysqli_real_escape_string($conn,$data[$i]['var26']);
			$var27=mysqli_real_escape_string($conn,$data[$i]['var27']);
			$var28=mysqli_real_escape_string($conn,$data[$i]['var28']);
			$var29=mysqli_real_escape_string($conn,$data[$i]['var29']);
			$var30=mysqli_real_escape_string($conn,$data[$i]['var30']);
			$var31=mysqli_real_escape_string($conn,$data[$i]['var31']);
			$var32=mysqli_real_escape_string($conn,$data[$i]['var32']);
			$var33=mysqli_real_escape_string($conn,$data[$i]['var33']);
			$var34=mysqli_real_escape_string($conn,$data[$i]['var34']);
			$var35=mysqli_real_escape_string($conn,$data[$i]['var35']);
			$var36=mysqli_real_escape_string($conn,$data[$i]['var36']);
			$var37=mysqli_real_escape_string($conn,$data[$i]['var37']);
			$var38=mysqli_real_escape_string($conn,$data[$i]['var38']);
			$var39=mysqli_real_escape_string($conn,$data[$i]['var39']);
			$var40=mysqli_real_escape_string($conn,$data[$i]['var40']);
			$var41=mysqli_real_escape_string($conn,$data[$i]['var41']);
			$var42=mysqli_real_escape_string($conn,$data[$i]['var42']);
			$var43=mysqli_real_escape_string($conn,$data[$i]['var43']);
			$var44=mysqli_real_escape_string($conn,$data[$i]['var44']);
			$var45=mysqli_real_escape_string($conn,$data[$i]['var45']);
			$var46=mysqli_real_escape_string($conn,$data[$i]['var46']);
			$var47=mysqli_real_escape_string($conn,$data[$i]['var47']);
			$var48=mysqli_real_escape_string($conn,$data[$i]['var48']);
			$var49=mysqli_real_escape_string($conn,$data[$i]['var49']);
			$var50=mysqli_real_escape_string($conn,$data[$i]['var50']);
			$var51=mysqli_real_escape_string($conn,$data[$i]['var51']);
			$var52=mysqli_real_escape_string($conn,$data[$i]['var52']);
			$var53=mysqli_real_escape_string($conn,$data[$i]['var53']);
			$var54=mysqli_real_escape_string($conn,$data[$i]['var54']);
			$var55=mysqli_real_escape_string($conn,$data[$i]['var55']);
			$var56=mysqli_real_escape_string($conn,$data[$i]['var56']);
			$var57=mysqli_real_escape_string($conn,$data[$i]['var57']);
			$var58=mysqli_real_escape_string($conn,$data[$i]['var58']);
			$var59=mysqli_real_escape_string($conn,$data[$i]['var59']);
			$var60=mysqli_real_escape_string($conn,$data[$i]['var60']);
			$var61=mysqli_real_escape_string($conn,$data[$i]['var61']);
			$var62=mysqli_real_escape_string($conn,$data[$i]['var62']);
			$var63=mysqli_real_escape_string($conn,$data[$i]['var63']);
			$var64=mysqli_real_escape_string($conn,$data[$i]['var64']);
			$var65=mysqli_real_escape_string($conn,$data[$i]['var65']);
			$var66=mysqli_real_escape_string($conn,$data[$i]['var66']);
				
			$sql = "INSERT INTO newbasedata (bzfzr,time,tiaokuan,labelCheck,var1,var2,var3,var4,var5,var6,var7,var8,var9,var10,var11,var12,var13,var14,var15,var16,var17,var18,var19,var20,var21,var22,var23,var24,var25,var26,var27,var28,var29,var30,var31,var32,var33,var34,var35,var36,var37,var38,var39,var40,var41,var42,var43,var44,var45,var46,var47,var48,var49,var50,var51,var52,var53,var54,var55,var56,var57,var58,var59,var60,var61,var62,var63,var64,var65,var66)
			VALUES ('$bzfzr','$logintime','$tiaokuan','$labelCheck',
			'$var1','$var2','$var3','$var4','$var5','$var6','$var7','$var8','$var9','$var10',
			'$var11','$var12','$var13','$var14','$var15','$var16','$var17','$var18','$var19','$var20',
			'$var21','$var22','$var23','$var24','$var25','$var26','$var27','$var28','$var29','$var30',
			'$var31','$var32','$var33','$var34','$var35','$var36','$var37','$var38','$var39','$var40',
			'$var41','$var42','$var43','$var44','$var45','$var46','$var47','$var48','$var49','$var50',
			'$var51','$var52','$var53','$var54','$var55','$var56','$var57','$var58','$var59','$var60',
			'$var61','$var62','$var63','$var64','$var65','$var66'
			)";
			mysqli_query($conn, $sql);
		
		}

		$arr = array ();
		array_push($arr, array('code' => 'newbasedata_add success'));
		$json = json_encode((object)$arr);
		echo $json;
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'havedata'));
		$json = json_encode((object)$arr);
		echo $json;
	}

	

	// $sql = "INSERT INTO newbasedata (var1,var2,var3,var4,var5,var6,var7,var8,var9,var10,var11,var12,var13,var14,var15,var16,var17,var18,var19,var20,var21,var22,var23,var24,var25,var26,var27,var28,var29,var30,var31,var32,var33,var34,var35,var36,var37,var38,var39,var40,var41,var42,var43,var44)
	// VALUES (
	// 'var1','var2','var3','var4','var5','var6','var7','var8','var9','var10',
	// 'var11','var12','var13','var14','var15','var16','var17','var18','var19','var20',
	// 'var21','var22','var23','var24','var25','var26','var27','var28','var29','var30',
	// 'var31','var32','var33','var34','var35','var36','var37','var38','var39','var40',
	// 'var41','var42','var43','var44'
	// )";

	
	// if(mysqli_query($conn, $sql)){
	// 	$id=mysqli_insert_id($conn);
	// 	$arr = array ();
	// 	array_push($arr, array('code' => 'newbasedata_add success','id' => $id));
	// 	$json = json_encode((object)$arr);
	// 	echo $json;
	// }else{
	// 	$arr = array ();
	// 	array_push($arr, array('code' => 'newbasedata_add error'));
	// 	$json = json_encode((object)$arr);
	// 	echo $json;
	// }
	// $arr = array ();
	// array_push($arr, array('code' => 'newbasedata_add success'));
	// $json = json_encode((object)$arr);
	// echo $json;
		
	exit;
 }else{
	$arr = array ();
	array_push($arr, array('code' => 'login status error'));
	$json = json_encode((object)$arr);
	echo $json;
	exit;
 }
?>
