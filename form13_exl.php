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


if (!file_exists("form13.xlsx")) {
	exit("form13.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("form13.xlsx");


$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;

$containercode = $POST_['containercode'];

$brand_add = 4;

$query = mysqli_query($conn, "select * from form13 WHERE containercode='$containercode'");
if (!$query) {
    //exit('find error');
}

while ($row = mysqli_fetch_assoc($query)) {
    $zongtiji=$row['zongzhongliang'];
    $zongtiji_ = explode(',', $zongtiji);
    $zongtiji_a = 0;
    for ($i = 0; $i < count($zongtiji_); $i++) {
		$zongtiji_a=$zongtiji_a+$zongtiji_[$i];
    }

    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('C3',$row['fahuoren'])
    ->setCellValue('C4',$row['kehumingcheng'])
    ->setCellValue('C5',$row['dingdanhao'])
    ->setCellValue('C6',$row['zhuanghuoriqi'])
    ->setCellValue('F3',$row['pinzhongzongshu'])
    ->setCellValue('F4',$row['zongxiangshu'])
    ->setCellValue('F5',$zongtiji_a)
    ->setCellValue('F6',$row['zonglifangshu'])
    ->setCellValue('I3',$row['chepaihaoma'])
    ->setCellValue('I4',$row['shijidianhua'])
    ->setCellValue('I5',$row['shifoupingui'])
    ->setCellValue('I6',$row['cangguanqianming'])
    ->setCellValue('K5',$row['heshuipin']);
}
mysqli_free_result($query);
$query = mysqli_query($conn, "select * from form13_datalist WHERE containercode='$containercode'");
if (!$query) {
                //exit('find error');
}

$num=0;
while ($row = mysqli_fetch_assoc($query)) {
    $shijifahuoxiangshu='';
    if($row['shijifahuoxiangshu']!=0 && $row['shijifahuoxiangshu']!="0"){
        $shijifahuoxiangshu=$row['shijifahuoxiangshu'];
    }
    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A'.($brand_add+5+$num), $num+1)
    ->setCellValue('B'.($brand_add+5+$num), $row['kehuhuohao'])
    ->setCellValue('C'.($brand_add+5+$num), $row['pinming'])
    ->setCellValue('D'.($brand_add+5+$num), $row['jihuafahuoxiangshu'])
    ->setCellValue('E'.($brand_add+5+$num), $shijifahuoxiangshu)
    ->setCellValue('F'.($brand_add+5+$num), $row['cbm'])
    ->setCellValue('G'.($brand_add+5+$num), $row['zongcbm'])
    ->setCellValue('H'.($brand_add+5+$num), $row['zhixiangmaozhong'])
    ->setCellValue('I'.($brand_add+5+$num), $row['zongzhongliang'])
    ->setCellValue('J'.($brand_add+5+$num), $row['zhixiangpici'])
    ->setCellValue('K'.($brand_add+5+$num), $row['cangku'])
    ->setCellValue('L'.($brand_add+5+$num), $row['paiwei']);
    $num++;
}
mysqli_free_result($query);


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
