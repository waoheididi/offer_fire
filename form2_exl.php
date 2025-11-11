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


if (!file_exists("form2.xlsx")) {
	exit("form2.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("form2.xlsx");


$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;


//$containercode = 'CADEV24001-01';
$containercode = $POST_['containercode'];
//$brand_add = 18;
$S_T_I_U_D='';
$note1='';
$note2='';
$importer = $POST_['importer'];
$brand_add = 22;

if($importer==false){
    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A8','')
    ->setCellValue('A9','')
    ->setCellValue('B8','')
    ->setCellValue('B9','');
}

$query = mysqli_query($conn, "select * from form2 WHERE containercode='$containercode'");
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
    ->setCellValue('I11',$row['date_'])
    ->setCellValue('I12',$row['invoice'])
    ->setCellValue('I13',$row['loading_port'])
    ->setCellValue('I14',$row['destination_port'])
    ->setCellValue('I15',$row['payment_due_date'])
    ->setCellValue('A17',$row['F_P_M_I_C'].' FIREWORKS PGII MADE IN CHINA')
    ->setCellValue('A20','CONTAINER NO.:'.$row['container_no']);
    $S_T_I_U_D=$row['S_T_I_U_D'];
    $note1=$row['note1'];
    $note2=$row['note2'];
}
mysqli_free_result($query);
$query = mysqli_query($conn, "select * from form14_fh_datalist WHERE containercode='$containercode'");
if (!$query) {
                //exit('find error');
}

$num=0;
$AMOUNT_USD=0;
$QUANTITY=0;
$Total_CBM=0;
while ($row = mysqli_fetch_assoc($query)) {
    $shangpinbianhao=$row['huohao'];

    $LOT_ID='';
    $query3= mysqli_query($conn,"select * from form15_datalist WHERE ProductNumber='$shangpinbianhao' and containercode='$containercode'");
    if(!$query3){
        //exit('查询失败');
    }
    while ($row3=mysqli_fetch_assoc($query3)){
        $LOT_ID=$row3['LOT_ID'];
    }
    mysqli_free_result($query3);
	$query3= mysqli_query($conn,"select * from basedata WHERE shangpinbianhao='$shangpinbianhao'");
	if(!$query3){
		exit('查询失败');
	}
	while ($row3=mysqli_fetch_assoc($query3)){
        $EXhaoma=$row3['EXhaoma'];
        $UNhaoma=$row3['UNhaoma'];
        $shangpinmingcheng=$row3['shangpinmingcheng'];
        $baozhuang=$row3['baozhuang'];
		$danweitiji=$row3['danweitiji'];
		$lianjiage=$row3['lianjiage'];
	}
	mysqli_free_result($query3);

    if($row['shizhuangshuliang']!="" and $row['shizhuangshuliang']>0){
        $objPHPExcel->getActiveSheet()->insertNewRowBefore($brand_add,1);
        $objPHPExcel->setActiveSheetIndex(0)
        ->setCellValue('A'.($brand_add), $row['huohao'])
        ->setCellValue('B'.($brand_add), $shangpinmingcheng)
        ->setCellValue('C'.($brand_add), $baozhuang)
        ->setCellValue('D'.($brand_add), $UNhaoma)
        ->setCellValue('E'.($brand_add), $EXhaoma)
        ->setCellValue('F'.($brand_add), $LOT_ID)

        ->setCellValue('G'.($brand_add), $row['shizhuangshuliang'])
        ->setCellValue('H'.($brand_add), $danweitiji)
        ->setCellValue('I'.($brand_add), $row['shizhuangshuliang']*$danweitiji)
        ->setCellValue('J'.($brand_add), $lianjiage)
        ->setCellValue('K'.($brand_add), $row['shizhuangshuliang']*$lianjiage);

        $AMOUNT_USD=$AMOUNT_USD+$row['shizhuangshuliang']*$lianjiage;
        $QUANTITY=$QUANTITY+$row['shizhuangshuliang'];
        $Total_CBM=$Total_CBM+$row['shizhuangshuliang']*$danweitiji;
        $num++;
    }
}
mysqli_free_result($query);

$objPHPExcel->setActiveSheetIndex(0)
->setCellValue('K'.($brand_add+1+$num), $AMOUNT_USD)
->setCellValue('J'.($brand_add+2+$num), 0.40)
->setCellValue('K'.($brand_add+2+$num), $QUANTITY*0.40)
->setCellValue('I'.($brand_add+3+$num), $Total_CBM)
->setCellValue('K'.($brand_add+3+$num), $AMOUNT_USD+$QUANTITY*0.40)
->setCellValue('A'.($brand_add+5+$num), 'SAY TOTAL IN US DOLLARS '.$S_T_I_U_D)
->setCellValue('A'.($brand_add+7+$num), 'OCEAN VESSEL:'.$note1)
->setCellValue('A'.($brand_add+8+$num), 'ON BOARD DATE:'.$note2);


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
