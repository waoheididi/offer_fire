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
$tel = $POST_['tel'];
$fax = $POST_['fax'];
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
$total_note = $POST_['total_note'];
$vessel_name = $POST_['vessel_name'];
$no_board_date = $POST_['no_board_date'];
$payment = $POST_['payment'];
$ExchangeRateAdjustmentText = $POST_['ExchangeRateAdjustmentText'];
$ExchangeRateAdjustmentNum = $POST_['ExchangeRateAdjustmentNum'];
$ps1 = $POST_['ps1'];
$ps2 = $POST_['ps2'];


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


if (!file_exists("INVOICE.xlsx")) {
	exit("INVOICE.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("INVOICE.xlsx");

$A3="TEL:+".$tel."   FAX:+".$fax;
$A22_1="Exchange Rate Adjustment:".$ExchangeRateAdjustmentText;
$A22_2=$ExchangeRateAdjustmentNum;
//$A3="TEL:+";

$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;

$callStartTime = microtime(true);
//$objPHPExcel->getActiveSheet()->insertNewRowBefore(1, 2);

$query1 = mysqli_query($conn, "select * from place WHERE order_id='$order_id' and container='$container'");
if (!$query1) {
    exit('find error');
}
$ALL_placeqty=0;
$ALL_price=0;
while ($row1 = mysqli_fetch_assoc($query1)) {
    $order_id = $row1['order_id'];
    $placeqty = $row1['placeqty'];
    $prodA = $row1['prodA'];
    $query = mysqli_query($conn, "select * from price WHERE order_id='$order_id' and prodA='$prodA'");
    if (!$query) {
        //exit('find error');
    }
    while ($row = mysqli_fetch_assoc($query)) {
        $ALL_placeqty=$ALL_placeqty+$row1['placeqty'];
        $ALL_price=$ALL_price+$row1['placeqty']*$row['price'];
    }
    mysqli_free_result($query);

}
mysqli_free_result($query1);

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A3', $A3)
            ->setCellValue('B8', $messrs1)
            ->setCellValue('B9', $messrs2)
            ->setCellValue('B10',$messrs3)
            ->setCellValue('B11', 'Tel: '.$messrs4)
            ->setCellValue('G8', $invoice_no)
            ->setCellValue('E9', 'DATE:'.$date)
            ->setCellValue('E10', 'LOADING PORT:'.$loading_port)
            ->setCellValue('E11', 'DESTINATION:'.$destination)
            ->setCellValue('A13', $ps1.'   FIREWORKS PGII  MADE  IN  CHINA')
            ->setCellValue('A16', 'CONTAINER NO.:'.$container_no)
            ->setCellValue('F18', $ALL_placeqty)
            ->setCellValue('H18', $ALL_price)
            ->setCellValue('D20', $total_note)
            ->setCellValue('A22', $A22_1)
            ->setCellValue('H22', $A22_2)
            ->setCellValue('A26', 'VESSEL NAME:'.$vessel_name)
            ->setCellValue('A27', 'ON BOARD DATE: '.$no_board_date)
            ->setCellValue('A28', 'PAYMENT:'.$payment)
            ->setCellValue('A30', $ps2);

            

            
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
        $objPHPExcel->getActiveSheet()->insertNewRowBefore(18, 1);

        $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A18', $row1['prodA'])
                    ->setCellValue('B18', $row1['EXhaoma'])
                    ->setCellValue('C18', $row1['producenumber'])
                    ->setCellValue('D18', $row1['productname'])
                    ->setCellValue('E18', $row1['baozhuang'])
                    ->setCellValue('F18', $row1['placeqty'])
                    ->setCellValue('G18', $row['price'])
                    ->setCellValue('H18',  $row1['placeqty']*$row['price']);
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
