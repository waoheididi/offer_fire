<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	
	$data=$POST_['data'];
	// $_id=$POST_['_id'];
	$var=$data[0]['var3'];

	for ($i = 0; $i < count($data); $i++) {
	
				$logintime=date("Y-m-d H:i:s");
	
				$_id=mysqli_real_escape_string($conn,$data[$i]['id']);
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

				if($_id!=""){
					mysqli_query($conn, "UPDATE newbasedata SET var1='$var1' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var2='$var2' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var3='$var3' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var4='$var4' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var5='$var5' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var6='$var6' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var7='$var7' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var8='$var8' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var9='$var9' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var10='$var10' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var11='$var11' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var12='$var12' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var13='$var13' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var14='$var14' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var15='$var15' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var16='$var16' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var17='$var17' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var18='$var18' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var19='$var19' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var20='$var20' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var21='$var21' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var22='$var22' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var23='$var23' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var24='$var24' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var25='$var25' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var26='$var26' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var27='$var27' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var28='$var28' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var29='$var29' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var30='$var30' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var31='$var31' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var32='$var32' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var33='$var33' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var34='$var34' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var35='$var35' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var36='$var36' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var37='$var37' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var38='$var38' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var39='$var39' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var40='$var40' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var41='$var41' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var42='$var42' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var43='$var43' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var44='$var44' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var45='$var45' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var46='$var46' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var47='$var47' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var48='$var48' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var49='$var49' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var50='$var50' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var51='$var51' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var52='$var52' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var53='$var53' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var54='$var54' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var55='$var55' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var56='$var56' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var57='$var57' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var58='$var58' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var59='$var59' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var60='$var60' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var61='$var61' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var62='$var62' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var63='$var63' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var64='$var64' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var65='$var65' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET var66='$var66' WHERE id='$_id'");
					mysqli_query($conn, "UPDATE newbasedata SET labelCheck='$labelCheck' WHERE id='$_id'");
				}else{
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
					
			
			
		
	}
			
	$arr = array ();
	array_push($arr, array('code' => 'newbasedata_edit Success'));
	$json = json_encode((object)$arr);
	echo $json;
}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>