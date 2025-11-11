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

$A6 = $POST_['A6'];
$C6 = $POST_['C6'];
$A8 = $POST_['A8'];
$C8 = $POST_['C8'];
$E7 = $POST_['E7'];

$A10 = $POST_['A10'];
$E10 = $POST_['E10'];
$F10 = $POST_['F10'];
$G10 = $POST_['G10'];
$H10 = $POST_['H10'];

$A12 = $POST_['A12'];
$A13 = $POST_['A13'];
$A14 = $POST_['A14'];
$A15 = $POST_['A15'];
$E12 = $POST_['E12'];
$E13 = $POST_['E13'];
$E14 = $POST_['E14'];
$E15 = $POST_['E15'];

$A18 = $POST_['A18'];
$A19 = $POST_['A19'];
$A20 = $POST_['A20'];
$A21 = $POST_['A21'];
$E18 = $POST_['E18'];
$E19 = $POST_['E19'];
$E20 = $POST_['E20'];
$E21 = $POST_['E21'];


$A24 = $POST_['A24'];
$A25 = $POST_['A25'];
$A26 = $POST_['A26'];
$A27 = $POST_['A27'];
$E24 = $POST_['E24'];
$E25 = $POST_['E25'];
$E26 = $POST_['E26'];
$E27 = $POST_['E27'];

$A30 = $POST_['A30'];
$A31 = $POST_['A31'];
$A32 = $POST_['A32'];
$A33 = $POST_['A33'];
$E30 = $POST_['E30'];
$E31 = $POST_['E31'];
$E32 = $POST_['E32'];
$E33 = $POST_['E33'];

$A36 = $POST_['A36'];
$A37 = $POST_['A37'];
$A38 = $POST_['A38'];
$A39 = $POST_['A39'];
$E36 = $POST_['E36'];
$E37 = $POST_['E37'];
$E38 = $POST_['E38'];
$E39 = $POST_['E39'];

$A42 = $POST_['A42'];
$A43 = $POST_['A43'];
$A44 = $POST_['A44'];
$A45 = $POST_['A45'];
$E42 = $POST_['E42'];
$E43 = $POST_['E43'];
$E44 = $POST_['E44'];
$E45 = $POST_['E45'];

$A48 = $POST_['A48'];
$A49 = $POST_['A49'];
$A50 = $POST_['A50'];
$A51 = $POST_['A51'];
$E48 = $POST_['E48'];
$E49 = $POST_['E49'];
$E50 = $POST_['E50'];
$E51 = $POST_['E51'];

$A54 = $POST_['A54'];
$E54 = $POST_['E54'];
$E55 = $POST_['E55'];
$E56 = $POST_['E56'];
$E57 = $POST_['E57'];

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

//date_default_timezone_set('Europe/London');

/** Include PHPExcel_IOFactory */
require_once dirname(__FILE__) . '/Classes/PHPExcel/IOFactory.php';


if (!file_exists("ISF.xlsx")) {
	exit("ISF.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("ISF.xlsx");

//$A3="TEL:+".$tel."   FAX:+".$fax;
//$A3="TEL:+";

$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;

$callStartTime = microtime(true);
//$objPHPExcel->getActiveSheet()->insertNewRowBefore(1, 2);

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A6', $A6)
            ->setCellValue('C6', $C6)
            ->setCellValue('E7', $E7)
            ->setCellValue('A8', $A8)
            ->setCellValue('C8', $C8)

            ->setCellValue('A10', $A10)
            ->setCellValue('E10', $E10)
            ->setCellValue('F10', $F10)
            ->setCellValue('G10', $G10)
            ->setCellValue('H10', $H10)

            ->setCellValue('A12', $A12)
            ->setCellValue('A13', $A13)
            ->setCellValue('A14', $A14)
            ->setCellValue('A15', $A15)
            ->setCellValue('E12', $E12)
            ->setCellValue('E13', $E13)
            ->setCellValue('E14', $E14)
            ->setCellValue('E15', $E15)

            ->setCellValue('A18', $A18)
            ->setCellValue('A19', $A19)
            ->setCellValue('A20', $A20)
            ->setCellValue('A21', $A21)
            ->setCellValue('E18', $E18)
            ->setCellValue('E19', $E19)
            ->setCellValue('E20', $E20)
            ->setCellValue('E21', $E21)

            ->setCellValue('A24', $A24)
            ->setCellValue('A25', $A25)
            ->setCellValue('A26', $A26)
            ->setCellValue('A27', $A27)
            ->setCellValue('E24', $E24)
            ->setCellValue('E25', $E25)
            ->setCellValue('E26', $E26)
            ->setCellValue('E27', $E27)
            
            ->setCellValue('A30', $A30)
            ->setCellValue('A31', $A31)
            ->setCellValue('A32', $A32)
            ->setCellValue('A33', $A33)
            ->setCellValue('E30', $E30)
            ->setCellValue('E31', $E31)
            ->setCellValue('E32', $E32)
            ->setCellValue('E33', $E33)

            ->setCellValue('A36', $A36)
            ->setCellValue('A37', $A37)
            ->setCellValue('A38', $A38)
            ->setCellValue('A39', $A39)
            ->setCellValue('E36', $E36)
            ->setCellValue('E37', $E37)
            ->setCellValue('E38', $E38)
            ->setCellValue('E39', $E39)

            ->setCellValue('A42', $A42)
            ->setCellValue('A43', $A43)
            ->setCellValue('A44', $A44)
            ->setCellValue('A45', $A45)
            ->setCellValue('E42', $E42)
            ->setCellValue('E43', $E43)
            ->setCellValue('E44', $E44)
            ->setCellValue('E45', $E45)

            ->setCellValue('A48', $A48)
            ->setCellValue('A49', $A49)
            ->setCellValue('A50', $A50)
            ->setCellValue('A51', $A51)
            ->setCellValue('E48', $E48)
            ->setCellValue('E49', $E49)
            ->setCellValue('E50', $E50)
            ->setCellValue('E51', $E51)

            ->setCellValue('A54', $A54)
            ->setCellValue('E54', $E54)
            ->setCellValue('E55', $E55)
            ->setCellValue('E56', $E56)
            ->setCellValue('E57', $E57);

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
