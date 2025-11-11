<?php
/**
 * PHPExcel
 *
 * Copyright (c) 2006 - 2015 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category   PHPExcel
 * @package    PHPExcel
 * @copyright  Copyright (c) 2006 - 2015 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license    http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt	LGPL
 * @version    ##VERSION##, ##DATE##
 */
$POST_ = json_decode(file_get_contents("php://input"),true);
require("getbase.php");
$conn = mysqli_connect($_servername, $_username, $_password, $_dbname);
if (!$conn) {
	die("Connection failed: " . mysqli_connect_error());
}
mysqli_query($conn, 'set names utf8');

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//date_default_timezone_set('Europe/London');

/** Include PHPExcel_IOFactory */
require_once dirname(__FILE__) . '/Classes/PHPExcel/IOFactory.php';


if (!file_exists("form1.xlsx")) {
	exit("form1.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("form1.xlsx");


$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;


//$containercode = 'CADEV24001-01';
//$importer = true;
$containercode = $POST_['containercode'];
$importer = $POST_['importer'];
$brand_add = 24;

if($importer==false){
    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A8','')
    ->setCellValue('A9','')
    ->setCellValue('B8','')
    ->setCellValue('B9','');
}

$query = mysqli_query($conn, "select * from form1 WHERE containercode='$containercode'");
if (!$query) {
    //exit('find error');
}

while ($row = mysqli_fetch_assoc($query)) {
    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A4','TEL:'.$row['tel'].'   FAX:'.$row['fax'])
    ->setCellValue('B11',$row['buyer'])
    ->setCellValue('B12',$row['address_'])
    ->setCellValue('B13',$row['ship_to'])
    ->setCellValue('B14',$row['contact'])
    ->setCellValue('B15',$row['email'])
    ->setCellValue('G11',$row['date_'])
    ->setCellValue('G12',$row['invoice'])
    ->setCellValue('G13',$row['loading_port'])
    ->setCellValue('G14',$row['destination_port'])
    ->setCellValue('A17',$row['F_P_M_I_C'].' FIREWORKS PGII MADE IN CHINA')
    ->setCellValue('A22','CONTAINER NO.:'.$row['container_no']);
}
mysqli_free_result($query);
$query = mysqli_query($conn, "select * from form14_datalist WHERE containercode='$containercode'");
if (!$query) {
                //exit('find error');
}

$num=0;
$QUANTITY=0;
$Total_Volume=0;
$GW=0;
$NW=0;
while ($row = mysqli_fetch_assoc($query)) {
    $shangpinbianhao=$row['huohao'];

	$query3= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
			
	if(!$query3){
		exit('查询失败');
	}
	while ($row3=mysqli_fetch_assoc($query3)){
        $shangpinmingcheng=$row3['shangpinmingcheng'];
        $baozhuang=$row3['baozhuang'];
		$danweitiji=$row3['danweitiji'];
		$danweizhongliang=$row3['danweizhongliang'];
	}
	mysqli_free_result($query3);

    if($row['shizhuangshuliang']!="" and $row['shizhuangshuliang']>0){
        $objPHPExcel->getActiveSheet()->insertNewRowBefore($brand_add,1);
        $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.($brand_add), $row['huohao'])
        ->setCellValue('B'.($brand_add), $shangpinmingcheng)
        ->setCellValue('C'.($brand_add), $baozhuang)
        ->setCellValue('D'.($brand_add), $row['shizhuangshuliang'])
        ->setCellValue('E'.($brand_add), $danweitiji)
        ->setCellValue('F'.($brand_add), $row['shizhuangshuliang']*$danweitiji)
        ->setCellValue('G'.($brand_add), $danweizhongliang)
        ->setCellValue('H'.($brand_add), $row['shizhuangshuliang']*$danweizhongliang);

        $QUANTITY=$QUANTITY+$row['shizhuangshuliang'];
        $Total_Volume=$Total_Volume+$row['shizhuangshuliang']*$danweitiji;
        $GW=$GW+$danweizhongliang;
        $NW=$NW+$row['shizhuangshuliang']*$danweizhongliang;
        $num++;
    }
}
mysqli_free_result($query);

$objPHPExcel->setActiveSheetIndex(0)
->setCellValue('D'.($brand_add+1+$num), $QUANTITY)
->setCellValue('F'.($brand_add+1+$num), $Total_Volume)
->setCellValue('G'.($brand_add+1+$num), $GW)
->setCellValue('H'.($brand_add+1+$num), $NW)
->setCellValue('A'.($brand_add+2+$num), 'TOTAL:  QUANTITY:'.$QUANTITY.'CARTONS')
->setCellValue('A'.($brand_add+3+$num), 'G. WT. :'. $Total_Volume.'KGS')
->setCellValue('A'.($brand_add+4+$num), 'N. WT. :'.$GW.'KGS')
->setCellValue('A'.($brand_add+5+$num), 'MEASUREMENT:'.$NW.'CBM');


$callStartTime = microtime(true);
//$objPHPExcel->getActiveSheet()->insertNewRowBefore(5, 1);


/*$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('C3', '1234');*/

            

            


//$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//$objWriter->save(str_replace('.php', '.xlsx', __FILE__));

$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;

/*echo date('H:i:s') , " File written to " , str_replace('.php', '.xlsx', pathinfo(__FILE__, PATHINFO_BASENAME)) , EOL;
echo 'Call time to write Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


// Echo memory peak usage
echo date('H:i:s') , " Peak memory usage: " , (memory_get_peak_usage(true) / 1024 / 1024) , " MB" , EOL;

// Echo done
echo date('H:i:s') , " Done writing file" , EOL;
echo 'File has been created in ' , getcwd() , EOL;*/

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="01simple.xlsx"');
header('Cache-Control: max-age=0');
// If you're serving to IE 9, then the following may be needed
header('Cache-Control: max-age=1');

// If you're serving to IE over SSL, then the following may be needed
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
