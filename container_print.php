<?php


require("getbase.php");
$conn = mysqli_connect($_servername,$_username,$_password,$_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn,'set names utf8');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码
?>

<script src='/jquery/jquery-1.11.1.min.js'>
</script>
<style type="text/css">
        body{
            height:100% auto;
            width:100% auto;
			font-size:16px;
        }
        table{
            height:100% auto;
            width:100% auto;
			font-size:16px;
        }
</style>
<script>
        var tableToExcel = (function () {
            var uri = 'data:application/vnd.ms-excel;base64,',
                template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
                base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) },
                format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) };
            return function (table, name, filename) {
                if (!table.nodeType) table = document.getElementById(table)
                var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }
    
                document.getElementById("dlink").href = uri + base64(format(template, ctx));
                document.getElementById("dlink").download = filename;
                document.getElementById("dlink").click();
            }
        })()
</script>

<table class='context' border='0' width='150px'>
<tr>
<th width='150px'><a id="dlink"  style="display:none;"></a>
<input type="button" onclick="tableToExcel('tables', 'name', 'print.xls')" value="Excel"><br><br></th>
</tr>
</table>

<?php

$containercode = $POST_['containercode'];
//$containercode = 'ABC';
$ASCDESCTYPE="DESC";
$ASCDESCTYPE="ASC";
$countid=1;
$savetimeid=0;
$savetqty=0;
$savetALLCBM=0;
$savetallweight=0;
$allqty=0;
$allALLCBM=0;
$query= mysqli_query($conn,"select * from container_place WHERE containercode='$containercode' ORDER BY timeid $ASCDESCTYPE");
		
if(!$query){
	exit('查询失败');
}
echo "<table class='context' border='1' width='1700px' style='border-collapse:collapse;' class='table tableStyles' id='tables'>
<tr>
<th width='100px'><div>序号</div></th>
<th width='200px'><div>客户货号</div></th>
<th width='100px'><div>含量</div></th>
<th width='150px'><div>箱数</div></th>
<th width='150px'><div>CBM</div></th>
<th width='150px'><div>总CBM</div></th>
<th width='200px'><div>纸箱毛重</div></th>
<th width='100px'><div>总重量</div></th>
<th width='200px'><div>纸箱批次</div></th>
<th width='150px'><div>工厂</div></th>
<th width='200px'><div>备注</div></th>
</tr>";
while ($row=mysqli_fetch_assoc($query)){
	if($savetimeid!=0 && $savetimeid!=$row['timeid']){

		echo "<tr>";
		echo "<td align='center'></td>";
		echo "<td align='center'></td>";
		echo "<td align='center'></td>";
		echo "<td align='center'>" . $savetqty . "</td>";
		echo "<td align='center'></td>";
		echo "<td align='center'>" . $savetALLCBM . "</td>";
		echo "<td align='center'></td>";
		echo "<td align='center'>" . $savetallweight . "</td>";
		echo "<td align='center'></td>";
		echo "<td align='center'></td>";
		echo "<td align='center'></td>";
		echo "</tr>";
		$savetqty=0;
		$savetALLCBM=0;
		$savetallweight=0;
	}
	$savetimeid=$row['timeid'];
	echo "<tr>";
	echo "<td align='center'>" . $countid . "</td>";
	echo "<td align='center'>" . $row['prodA'] . "</td>";
	echo "<td align='center'>" . $row['content'] . "</td>";
	echo "<td align='center'>" . $row['qtym'] . "</td>";
	echo "<td align='center'>" . $row['CBM'] . "</td>";
	echo "<td align='center'>" . $row['ALLCBM'] . "</td>";
	echo "<td align='center'>" . $row['weight'] . "</td>";
	echo "<td align='center'>" . $row['allweight'] . "</td>";
	echo "<td align='center'>" . $row['batch'] . "</td>";
	echo "<td align='center'>" . $row['storehouse'] . "</td>";
	echo "<td align='center'>" . $row['notes'] . "</td>";
	echo "</tr>";
	$countid=$countid+1;
	$savetqty=$savetqty+$row['qtym'];
	$savetALLCBM=$savetALLCBM+$row['ALLCBM'];
	$savetallweight=$savetallweight+$row['allweight'];
	$allqty=$allqty+$row['qtym'];;
	$allALLCBM=$allALLCBM+$row['ALLCBM'];
}
mysqli_free_result($query);
echo "<tr>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'>" . $savetqty . "</td>";
echo "<td align='center'></td>";
echo "<td align='center'>" . $savetALLCBM . "</td>";
echo "<td align='center'></td>";
echo "<td align='center'>" . $savetallweight . "</td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "</tr>";

echo "<tr>";
echo "<td align='center' style='color:#ffffff'>_________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "<td align='center' style='color:#ffffff'>_________</td>";
echo "<td align='center' style='color:#ffffff'>_________</td>";
echo "<td align='center' style='color:#ffffff'>_________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "<td align='center' style='color:#ffffff'>_________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "<td align='center' style='color:#ffffff'>__________________</td>";
echo "</tr>";
echo "<tr>";
echo "<td align='center'>箱数共 " . $allqty . "</td>";
echo "<td align='center'>CBM共 " . $allALLCBM . "</td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "<td align='center'></td>";
echo "</tr>";

echo "</table>";

?>