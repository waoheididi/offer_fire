<?php


require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

if (isset($_SESSION['username'])) {
	
	
	$shangpinbianhao = $POST_['shangpinbianhao'];
	$pages = $POST_['pages'];
	$pagemax = $POST_['pagemax'];
	
	$pages=$pages-1;
	$pages1=$pages*$pagemax;
	$limit =' limit '.$pages1.','.$pagemax;
	$ASCDESCTYPE="DESC";

	$pagecount=0;
	if($shangpinbianhao==''){
		$query= mysqli_query($conn,"select * from w0301e");
	}else{
		$query= mysqli_query($conn,"select * from w0301e WHERE shangpinbianhao='$shangpinbianhao'");
	}
	while ($row=mysqli_fetch_assoc($query)){
		$pagecount=$pagecount+1;
	}
	mysqli_free_result($query);
	
	if($shangpinbianhao==''){
		$query= mysqli_query($conn,"select * from w0301e ORDER BY id $ASCDESCTYPE $limit");
	}else{
		$query= mysqli_query($conn,"select * from w0301e WHERE shangpinbianhao='$shangpinbianhao' ORDER BY id $ASCDESCTYPE $limit");
	}
	if (!$query) {
		//exit('查询失败');
	}

	$arr = array();
	while ($row = mysqli_fetch_assoc($query)) {
		array_push($arr, array('pagecount' => $pagecount,'id' => $row['id'],'time' => $row['time'],
		'pinpai' => $row['pinpai'],'shangpinbianhao' => $row['shangpinbianhao'],'baozhuang' => $row['baozhuang'],'factory' => $row['factory'],'yibanleibie' => $row['yibanleibie'],'ciqbatch' => $row['ciqbatch'],'quantity' => $row['quantity'],'cartonGrossWeight' => $row['cartonGrossWeight'],'actualGrossWeight' => $row['actualGrossWeight'],'preProductionConfirmDate' => $row['preProductionConfirmDate'],
		'semiFinishedConfirmDate' => $row['semiFinishedConfirmDate'],'preSemiInspectionRecord' => $row['preSemiInspectionRecord'],'bulkInspectionDate' => $row['bulkInspectionDate'],'bulkInspectionResult' => $row['bulkInspectionResult'],'bulkInspectionRecord' => $row['bulkInspectionRecord'],'actualDosageRecord' => $row['actualDosageRecord'],'companyReportUpload' => $row['companyReportUpload'],'thirdPartyInspectionAgency' => $row['thirdPartyInspectionAgency'],'thirdPartyInspectionDate' => $row['thirdPartyInspectionDate'],'thirdPartyInspectionResult' => $row['thirdPartyInspectionResult'],
		'thirdPartyReportNumber' => $row['thirdPartyReportNumber'],'thirdPartyReportDate' => $row['thirdPartyReportDate'],'thirdPartyDosageRecord' => $row['thirdPartyDosageRecord'],'thirdPartyReportUpload' => $row['thirdPartyReportUpload'],'remarks' => $row['remarks'],'inspector' => $row['inspector'],'productionYearMonth' => $row['productionYearMonth']
	));
	}
	mysqli_free_result($query);

	$json = json_encode((object) $arr);
	echo $json;

	mysqli_close($conn);

}else{
	$arr = array ();
	array_push($arr, array('code' => 'Login error'));
	$json = json_encode((object)$arr);
	echo $json;
}	
?>