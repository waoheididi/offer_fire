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


if (!file_exists("form6.xlsx")) {
	exit("form6.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("form6.xlsx");


$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;


//$containercode = 'CADEV24001-01';
//$importer = true;
$A = $POST_['A'];
$B = $POST_['B'];
$C = $POST_['C'];
$D = $POST_['D'];
$E = $POST_['E'];
$F = $POST_['F'];
$G = $POST_['G'];
$H_1 = $POST_['H_1'];
$H_2 = $POST_['H_2'];
$H_3 = $POST_['H_3'];
$H_4 = $POST_['H_4'];
$H_5 = $POST_['H_5'];
$H_6 = $POST_['H_6'];
$H_7 = $POST_['H_7'];
$H_8 = $POST_['H_8'];
$H_9 = $POST_['H_9'];
$H_10 = $POST_['H_10'];
$H_11 = $POST_['H_11'];
$H_12 = $POST_['H_12'];
$I = $POST_['I'];
$J = $POST_['J'];


$objPHPExcel->setActiveSheetIndex(0)
->setCellValue('A5',$A)
->setCellValue('E5',$B)
->setCellValue('A7',$C)
->setCellValue('E7',$D)
->setCellValue('A9',$E)
->setCellValue('E9',$F)
->setCellValue('A11',$G)
->setCellValue('E10','8. Master bill of lading:'.$H_1)
->setCellValue('E11','House bill of lading: '.$H_2)
->setCellValue('E12','AMS bill of lading(include SCAC): '.$H_3)
->setCellValue('E13','Carrier name:'.$H_4)
->setCellValue('E14','Vessel/Voyage: '.$H_5)
->setCellValue('E15','Container # '.$H_6)
->setCellValue('G16',$H_7)
->setCellValue('H16','ETD:'.$H_8)
->setCellValue('G17',$H_9)
->setCellValue('H17','ETA:'.$H_10)
->setCellValue('G18',$H_11)
->setCellValue('H18','ETA:'.$H_12)
->setCellValue('A25',$I)
->setCellValue('F25',$J);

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
