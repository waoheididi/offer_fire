<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');

if (isset($_SESSION['username'])) {
		
	$data=$POST_['data'];
	$_id=$POST_['_id'];
	
	
	$sql = "delete from w0301e where id='$_id'"; 
	if(mysqli_query($conn, $sql)){
		for ($i = 0; $i < count($data); $i++) {
	
			$logintime=date("Y-m-d H:i:s");

			$var1=$data[$i]['pinpai'];
			$var2=$data[$i]['shangpinbianhao'];
			$var3=$data[$i]['baozhuang'];
			$var4=$data[$i]['factory'];
			$var5=$data[$i]['yibanleibie'];
			$var6=$data[$i]['ciqbatch'];
			$var7=$data[$i]['quantity'];
			$var8=$data[$i]['cartonGrossWeight'];
			$var9=$data[$i]['actualGrossWeight'];
			$var10=$data[$i]['preProductionConfirmDate'];
			$var11=$data[$i]['semiFinishedConfirmDate'];
			$var12=$data[$i]['preSemiInspectionRecord'];
			$var13=$data[$i]['bulkInspectionDate'];
			$var14=$data[$i]['bulkInspectionResult'];
			$var15=$data[$i]['bulkInspectionRecord'];
			$var16=$data[$i]['actualDosageRecord'];
			$var17=$data[$i]['companyReportUpload'];
			$var18=$data[$i]['thirdPartyInspectionAgency'];
			$var19=$data[$i]['thirdPartyInspectionDate'];
			$var20=$data[$i]['thirdPartyInspectionResult'];
			$var21=$data[$i]['thirdPartyReportNumber'];
			$var22=$data[$i]['thirdPartyReportDate'];
			$var23=$data[$i]['thirdPartyDosageRecord'];
			$var24=$data[$i]['thirdPartyReportUpload'];
			$var25=$data[$i]['remarks'];
			$var26=$data[$i]['inspector'];
			$var27=$data[$i]['productionYearMonth'];
				
			$sql = "INSERT INTO w0301e (time,
			pinpai,
			shangpinbianhao,
			baozhuang,
			factory,
			yibanleibie,
			ciqbatch,
			quantity,
			cartonGrossWeight,
			actualGrossWeight,
			preProductionConfirmDate,
			semiFinishedConfirmDate,
			preSemiInspectionRecord,
			bulkInspectionDate,
			bulkInspectionResult,
			bulkInspectionRecord,
			actualDosageRecord,
			companyReportUpload,
			thirdPartyInspectionAgency,
			thirdPartyInspectionDate,
			thirdPartyInspectionResult,
			thirdPartyReportNumber,
			thirdPartyReportDate,
			thirdPartyDosageRecord,
			thirdPartyReportUpload,
			remarks,
			inspector,
			productionYearMonth)
			VALUES ('$logintime',
			'$var1','$var2','$var3','$var4','$var5','$var6','$var7','$var8','$var9','$var10',
			'$var11','$var12','$var13','$var14','$var15','$var16','$var17','$var18','$var19','$var20',
			'$var21','$var22','$var23','$var24','$var25','$var26','$var27'
			)";
			if(mysqli_query($conn, $sql)){
				$arr = array ();
				array_push($arr, array('code' => 'edit success'));
				$json = json_encode((object)$arr);
				echo $json;
			}else{
				$arr = array ();
				array_push($arr, array('code' => 'edit error'));
				$json = json_encode((object)$arr);
				echo $json;
			}
		
		
		}
	}else{
		$arr = array ();
		array_push($arr, array('code' => 'edit error'));
		$json = json_encode((object)$arr);
		echo $json;
	}

}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	

?>