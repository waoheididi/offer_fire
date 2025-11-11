<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	
	$_id=$data['id'];
	$data=$POST_['data'];


	// $_id=4;
	// $data['var1']="a1";
	// $data['var2']="a2";
	// $data['var3']="a3";
	// $data['var4']="a4";
	// $data['var5']="a5";
	// $data['var6']="a6";
	// $data['var7']="a7";
	// $data['var8']="a8";
	// $data['var9']="a9";
	// $data['var10']="a10";
	// $data['var11']="a11";
	// $data['var12']="a12";
	// $data['var13']="a13";
	// $data['var14']="a14";
	// $data['var15']="a15";
	// $data['var16']="a16";
	// $data['var17']="a17";
	// $data['var18']="a18";
	// $data['var19']="a19";
	// $data['var20']="a20";
	// $data['var21']="a21";
	// $data['var22']="a22";
	// $data['var23']="a23";
	// $data['var24']="a24";
	// $data['var25']="a25";
	// $data['var26']="a26";
	// $data['var27']="a27";
	// $data['var28']="a28";
	// $data['var29']="a29";
	// $data['var30']="a30";
	// $data['var31']="a31";
	// $data['var32']="a32";
	// $data['var33']="a33";
	// $data['var34']="a34";
	// $data['var35']="a35";
	// $data['var36']="a36";
	// $data['var37']="a37";
	// $data['var38']="a38";
	// $data['var39']="a39";
	// $data['var40']="a40";
	// $data['var41']="a41";
	// $data['var42']="a42";
	// $data['var43']="a43";
	// $data['var44']="a44";

	mysqli_query($conn, "UPDATE newbasedata SET bzfzr='$data[bzfzr]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET tiaokuan='$data[tiaokuan]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var1='$data[var1]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var2='$data[var2]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var3='$data[var3]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var4='$data[var4]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var5='$data[var5]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var6='$data[var6]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var7='$data[var7]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var8='$data[var8]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var9='$data[var9]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var10='$data[var10]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var11='$data[var11]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var12='$data[var12]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var13='$data[var13]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var14='$data[var14]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var15='$data[var15]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var16='$data[var16]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var17='$data[var17]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var18='$data[var18]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var19='$data[var19]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var20='$data[var20]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var21='$data[var21]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var22='$data[var22]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var23='$data[var23]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var24='$data[var24]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var25='$data[var25]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var26='$data[var26]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var27='$data[var27]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var28='$data[var28]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var29='$data[var29]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var30='$data[var30]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var31='$data[var31]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var32='$data[var32]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var33='$data[var33]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var34='$data[var34]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var35='$data[var35]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var36='$data[var36]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var37='$data[var37]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var38='$data[var38]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var39='$data[var39]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var40='$data[var40]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var41='$data[var41]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var42='$data[var42]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var43='$data[var43]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var44='$data[var44]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var45='$data[var45]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var46='$data[var46]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var47='$data[var47]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var48='$data[var48]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var49='$data[var49]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var59='$data[var50]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var51='$data[var51]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var52='$data[var52]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var53='$data[var53]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var54='$data[var54]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var55='$data[var55]' WHERE id='$_id'");
	mysqli_query($conn, "UPDATE newbasedata SET var56='$data[var56]' WHERE id='$_id'");

			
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