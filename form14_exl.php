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


if (!file_exists("form14.xlsx")) {
	exit("form14.xlsx file is null ." . EOL);
}

//echo date('H:i:s') , " Load from Excel2007 file" , EOL;
$callStartTime = microtime(true);

$objPHPExcel = PHPExcel_IOFactory::load("form14.xlsx");


$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;
//echo 'Call time to read Workbook was ' , sprintf('%.4f',$callTime) , " seconds" , EOL;
// Echo memory usage
//echo date('H:i:s') , ' Current memory usage: ' , (memory_get_usage(true) / 1024 / 1024) , " MB" , EOL;


//echo date('H:i:s') , " Write to Excel2007 format" , EOL;

$containercode = $POST_['containercode'];
//$containercode = 'CADEV24001-01';

$brand_add = 15;

$query = mysqli_query($conn, "select * from form14 WHERE containercode='$containercode'");
if (!$query) {
    //exit('find error');

}
while ($row = mysqli_fetch_assoc($query)) {
    
    $zongtiji=$row['zongtiji'];
    $zongtiji_ = explode(',', $zongtiji);
    $zongtiji_a = 0;
    for ($i = 0; $i < count($zongtiji_); $i++) {
		$zongtiji_a=$zongtiji_a+$zongtiji_[$i];
    }
    $shizhuangshuliang=$row['shizhuangshuliang'];
    $shizhuangshuliang_ = explode(',', $shizhuangshuliang);
    $shizhuangshuliang_a = 0;
    for ($i = 0; $i < count($shizhuangshuliang_); $i++) {
        if($shizhuangshuliang_[$i]!=null){
            $shizhuangshuliang_a=$shizhuangshuliang_a+$shizhuangshuliang_[$i];
        }
    }

    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('C3',$row['bianhao'])
    ->setCellValue('C4',$row['shenqingshijian'])
    ->setCellValue('C5',$row['lianxidianhua'])
    ->setCellValue('C6',$row['shenqingdanwei'])
    ->setCellValue('C7',$row['fahuoren'])
    ->setCellValue('H3',$row['zongjine'])
    ->setCellValue('H4',$row['shenbaozongshuliang'])
    ->setCellValue('H5',$row['nizhuangzongshuliang'])
    ->setCellValue('H6',$shizhuangshuliang_a)
    ->setCellValue('H7',$zongtiji_a)
    ->setCellValue('H8',$row['zongmaozhong'])
    ->setCellValue('K3',$row['mendianpaichechehao'])
    ->setCellValue('K4',$row['dingcangbianhao'])
    ->setCellValue('K5',$row['chuangongsi'])
    ->setCellValue('K6',$row['guixing'])
    ->setCellValue('K7',$row['chuanqi'])
    ->setCellValue('K8',$row['mudigang'])
    ->setCellValue('O3',$row['chukouguojia'])
    ->setCellValue('O4',$row['jizhuangxinaghao'])
    ->setCellValue('O5',$row['fengzhihao'])
    ->setCellValue('O6',$row['guanyuan'])
    ->setCellValue('O7',$row['shizhuangshijian'])
    ->setCellValue('O8',$row['fengweihuohao'])
    ->setCellValue('D10',$row['baizhu1'])
    ->setCellValue('D11',$row['baizhu2'])
    ->setCellValue('D12',$row['baizhu3'])
    ->setCellValue('D13',$row['baizhu4'])
    ->setCellValue('D14',$row['baizhu5'])
    ->setCellValue('D15',$row['baizhu6'])
    ->setCellValue('D16',$row['baizhu7'])
    ->setCellValue('D17',$row['baizhu8']);
}
mysqli_free_result($query);
$query = mysqli_query($conn, "select * from form14_datalist WHERE containercode='$containercode'");
if (!$query) {
                //exit('find error');
}

$num=0;
while ($row = mysqli_fetch_assoc($query)) {
    $objPHPExcel->setActiveSheetIndex(0)
    ->setCellValue('A'.($brand_add+5+$num), $num+1)
    ->setCellValue('B'.($brand_add+5+$num), $row['huanzhengdanhao'])
    ->setCellValue('C'.($brand_add+5+$num), $row['huohao'])
    ->setCellValue('D'.($brand_add+5+$num), $row['zihuohao'])
    ->setCellValue('E'.($brand_add+5+$num), $row['chanpindalei'])
    ->setCellValue('F'.($brand_add+5+$num), $row['chanpinxiaolei'])
    ->setCellValue('G'.($brand_add+5+$num), $row['chanpinjibie'])
    ->setCellValue('H'.($brand_add+5+$num), $row['chanpinguige'])
    ->setCellValue('I'.($brand_add+5+$num), $row['hanlinag'])
    ->setCellValue('J'.($brand_add+5+$num), $row['chukoupihao'])
    ->setCellValue('K'.($brand_add+5+$num), $row['shenbaoshuliang'])
    ->setCellValue('L'.($brand_add+5+$num), $row['maozhong'])
    ->setCellValue('M'.($brand_add+5+$num), $row['guojiweiguibiaojijipihao'])
    ->setCellValue('N'.($brand_add+5+$num), $row['lianheguobiaohaoyunshuweixiandengji'])
    ->setCellValue('O'.($brand_add+5+$num), $row['xianggui'])
    ->setCellValue('P'.($brand_add+5+$num), $row['nizhuangshuliang'])
    ->setCellValue('Q'.($brand_add+5+$num), $row['shizhuangshuliang'])
    ->setCellValue('R'.($brand_add+5+$num), $row['beizhu'])
    ->setCellValue('S'.($brand_add+5+$num), $row['weibaozhenghao'])
    ->setCellValue('T'.($brand_add+5+$num), $row['danjiantiji'])
    ->setCellValue('U'.($brand_add+5+$num), $row['zongtiji']);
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
