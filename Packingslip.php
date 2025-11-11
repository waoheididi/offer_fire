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
$messrs1 = $POST_['messrs1'];
$messrs2 = $POST_['messrs2'];
$messrs3 = $POST_['messrs3'];
$messrs4 = $POST_['messrs4'];
$invoice_no = $POST_['invoice_no'];
$date = $POST_['date'];
$loading_port = $POST_['loading_port'];
$destination = $POST_['destination'];
$container_no = $POST_['container_no'];
$container_list = $POST_['container_list'];
$ps1 = $POST_['ps1'];

$container = $POST_['container'];
$order_id = $POST_['order_id'];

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


if (!file_exists("Packingslip.xlsx")) {
	exit("Packingslip.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("Packingslip.xlsx");

$query1 = mysqli_query($conn, "select * from place WHERE order_id='$order_id' and container='$container'");
if (!$query1) {
    exit('find error');
}
$ALL_1=0;
$ALL_2=0;
$ALL_3=0;
$ALL_4=0;
$NB = 1;
while ($row1 = mysqli_fetch_assoc($query1)) {
    $order_id = $row1['order_id'];
    $placeqty = $row1['placeqty'];
    $prodA = $row1['prodA'];
    $query = mysqli_query($conn, "select * from price WHERE order_id='$order_id' and prodA='$prodA'");
    if (!$query) {
        //exit('find error');
    }
    while ($row = mysqli_fetch_assoc($query)) {
        $NB=$NB +1;
        $ALL_1=$ALL_1+$row1['placeqty'];
        $ALL_2=$ALL_2+$row1['danweitiji']*$row1['placeqty'];
        $ALL_3=$ALL_3+$row1['danweizhongliang']*$row1['placeqty'];
        $ALL_4=$ALL_4+$row1['danweizhongliang']*$row1['placeqty']-$row1['placeqty'];
    }
    mysqli_free_result($query);

}
mysqli_free_result($query1);

$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;

$callStartTime = microtime(true);
//$objPHPExcel->getActiveSheet()->insertNewRowBefore(1, 2);

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('B9', $messrs1)
            ->setCellValue('B10', $messrs2)
            ->setCellValue('B11',$messrs3)
            ->setCellValue('B12', 'Tel: '.$messrs4)
            ->setCellValue('G9', $invoice_no)
            ->setCellValue('F10', 'DATE:'.$date)
            ->setCellValue('G11', $loading_port)
            ->setCellValue('G12', $destination)
            ->setCellValue('A14', $ps1.'   FIREWORKS PGII  MADE  IN  CHINA')
            ->setCellValue('A19', 'CONTAINER NO.:'.$container_no)
            ->setCellValue('E22', $ALL_1)
            ->setCellValue('G22', $ALL_2)
            ->setCellValue('H22', $ALL_3)
            ->setCellValue('I22', $ALL_4)
            ->setCellValue('B24', 'QUANTITY: '.$ALL_1.' Cases')
            ->setCellValue('B25', 'G. WT. '.$ALL_3.' KGS')
            ->setCellValue('B26', 'N. WT. '.$ALL_4.' KGS')
            ->setCellValue('B27', 'MEASUREMENT: '.$ALL_2.' CBM');
            //->setCellValue('D20', $total_note);


                  
$query1 = mysqli_query($conn, "select * from place WHERE order_id='$order_id' and container='$container'");
if (!$query1) {
    exit('find error');
}
while ($row1 = mysqli_fetch_assoc($query1)) {
    $order_id = $row1['order_id'];
    $placeqty = $row1['placeqty'];
    $prodA = $row1['prodA'];
    $query = mysqli_query($conn, "select * from price WHERE order_id='$order_id' and prodA='$prodA'");
    if (!$query) {
        //exit('find error');
    }
    while ($row = mysqli_fetch_assoc($query)) {
        $NB=$NB -1;
        $objPHPExcel->getActiveSheet()->insertNewRowBefore(21, 1);

        $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A21', $NB )
                    ->setCellValue('B21', $row1['prodA'])
                    ->setCellValue('C21', $row1['productname'])
                    ->setCellValue('D21', $row1['baozhuang'])
                    ->setCellValue('E21', $row1['placeqty'])
                    ->setCellValue('F21', $row1['danweitiji'])
                    ->setCellValue('G21', $row1['danweitiji']*$row1['placeqty'])
                    ->setCellValue('H21', $row1['danweizhongliang']*$row1['placeqty'])
                    ->setCellValue('I21', $row1['danweizhongliang']*$row1['placeqty']-$row1['placeqty']);
    }
    mysqli_free_result($query);

}
mysqli_free_result($query1);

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
