<?php

session_start();
date_default_timezone_set('PRC');
header('Access-Control-Allow-Origin:*');
header("Access-Control-Allow-Credentials:true");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码


$upfile = $_FILES['upfile'];
 

function upload_file($files, $path = "C:/wamp64/www/xls/files", $imagesExt = ['xls','upload'])
{
    // 判断错误号
    if (@$files['error'] == 00) {
        // 判断文件类型
        $ext = strtolower(pathinfo(@$files['name'], PATHINFO_EXTENSION));
        // if (!in_array($ext, $imagesExt)) {
        //     return "非法文件类型";
        // }
 
        // 判断是否存在上传到的目录
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
 
        // 生成唯一的文件名
        $fileName = $files['name'];
 
        // 将文件名拼接到指定的目录下
        $destName = $path . "/" . $fileName;
 
        // 进行文件移动
        if (move_uploaded_file($files['tmp_name'], $destName)) {
            //return "文件上传失败！";
            
            echo '文件上传成功！';



            error_reporting(E_ALL);
            ini_set('display_errors', TRUE);
            ini_set('display_startup_errors', TRUE);
            define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');
            require_once dirname(__FILE__) . '/Classes/PHPExcel/IOFactory.php';
            if (!file_exists($destName)) {
                    exit("所选文件为空或文件读写权限不足！" . EOL);
            }
            
            $callStartTime = microtime(true);
            $objPHPExcel = PHPExcel_IOFactory::load($destName);
            
             
            $SheetNamas = $objPHPExcel->setActiveSheetIndex(1);
            $curSheet = $objPHPExcel->setActiveSheetIndex(1);
            $rows = $objPHPExcel->setActiveSheetIndex(1)->getHighestRow()-1;
            $cols = ['A','B','C','D','E','F','G','H','I','J','K','L','M'];
            
            
            $data = array();
            //大写字母A的ASCII值是65 A-Z对应65-90
            for ($j = 0; $j <= count($cols)-1; $j++) {
            
                $c = 0;
            
                for ($k = 1; $k <= $rows+1; $k++) {
                    $key = $cols[$j] . $k;
                    $key1 = $cols[$j];
                    $value = $curSheet->getCell($key)->getValue();
                    $data[$c][$key1] = $value;
            
                    $c++;
                }
            }
            
            
            $servername = "127.0.0.1";
            $username = "root";
            $password = "";
            $dbname = "xlsdata";
            $connection = mysqli_connect($servername, $username, $password, $dbname);
            $logintime=date("Y-m-d H:i:s");
            $fphm='NSINV';
            $fphm=$fphm.mt_rand(0,9);
            $randomUppercaseLetter = chr(random_int(65, 90));
            $fphm=$fphm.$randomUppercaseLetter;
            $fphm=$fphm.mt_rand(0,9);
            $randomUppercaseLetter = chr(random_int(65, 90));
            $fphm=$fphm.$randomUppercaseLetter;

            
                // 检测连接
            if (!$connection) {
                die("Connection failed: " . mysqli_connect_error());
            }
            mysqli_query($connection,'set names utf8');

            $SheetNamas0 = $objPHPExcel->setActiveSheetIndex(0);
            $curSheet0 = $objPHPExcel->setActiveSheetIndex(0);
            $rows0 = $objPHPExcel->setActiveSheetIndex(0)->getHighestRow()-1;
            $hetongadd1 = 0;
            $hetongadd2 = 0;
            $rid = 1;
            for ($k = 2; $k <= $rows0+1; $k++) {
                
                $hetongbianhao='';
                $qiandingriqi='';
                $jiafang='';
                $yifang='';
                $bingfang='';
                $bz='';
                $jwfhrgszcd='';
                $zhq='';
                $jhfs='买家自提';
                $zybj='乙方自行决定';
                $zyg='';
                $mdg='';
                $fktj='甲方应在货物到港后90天内将货物款项以电汇(T/T)支付给丙方，丙方收款信息：';
                $tj1='';
                $tj2='';
                $tj3='';
                $tj4='';
                $tj5='';

                $key = 'A' . $k;
                $onlybh = $curSheet0->getCell($key)->getValue();

                $key = 'B' . $k;
                $hetongbianhao = $curSheet0->getCell($key)->getValue();

                $key = 'I' . $k;
                $jiafang = $curSheet0->getCell($key)->getValue();

                $key = 'J' . $k;
                $yifang = $curSheet0->getCell($key)->getValue();

                $key = 'G' . $k;
                $bz = $curSheet0->getCell($key)->getValue();
                
                $key = 'K' . $k;
                $jwfhrgszcd = $curSheet0->getCell($key)->getValue();

                $key = 'E' . $k;
                $zyg = $curSheet0->getCell($key)->getValue();

                $key = 'D' . $k;
                $mdg = $curSheet0->getCell($key)->getValue();

                $key = 'C' . $k;
                $current_time = strtotime($curSheet0->getCell($key)->getValue());

                $key = 'L' . $k;
                $htzj = $curSheet0->getCell($key)->getValue();

                // 计算15天前的时间戳
                $days_ago1 = $current_time - (22 * 24 * 60 * 60); // 15天 * 24小时/天 * 60分钟/小时 * 60秒/分钟
                // 将时间戳转换为YYYY-MM-DD格式
                $days_ago2 = $current_time - (7 * 24 * 60 * 60); // 15天 * 24小时/天 * 60分钟/小时 * 60秒/分钟
                // 将时间戳转换为YYYY-MM-DD格式

                $qiandingriqi = date('Y-m-d', $days_ago1);
                $zhq = date('Y-m-d', $days_ago2);


                $find=0;
                $query= mysqli_query($connection,"select * from hetongbase where onlybh='$onlybh'");
                if(!$query){
                //exit('查询失败');
                }
                while ($row=mysqli_fetch_assoc($query)){
                    $find=1;
                    $hetongadd2 = $hetongadd2+1;
                }
                mysqli_free_result($query);

                if($find==0){
                    if(strlen($hetongbianhao)<3){
                        $fphm2='NS';
                        $fphm2=$fphm2.mt_rand(0,9);
                        $randomUppercaseLetter = chr(random_int(65, 90));
                        $fphm2=$fphm2.$randomUppercaseLetter;
                        $fphm2=$fphm2.mt_rand(0,9);
                        $randomUppercaseLetter = chr(random_int(65, 90));
                        $fphm2=$fphm2.$randomUppercaseLetter;
                        $hetongbianhao=$fphm2;
                    }
                    $strlength=strlen($onlybh);
                    if($strlength>5){
                        $sql = "INSERT INTO hetongbase (rid,filename,htzj,fphm,onlybh,hetongbianhao,qiandingriqi,jiafang,yifang,bingfang,bz,jwfhrgszcd,zhq,jhfs,zybj,zyg,mdg,fktj,tj1,tj2,tj3,tj4,tj5,time)
                        VALUES ('$rid','$fileName','$htzj','$fphm','$onlybh','$hetongbianhao','$qiandingriqi','$jiafang','$yifang','$bingfang','$bz','$jwfhrgszcd','$zhq','$jhfs','$zybj','$zyg','$mdg','$fktj','$tj1','$tj2','$tj3','$tj4','$tj5','$logintime')";
                        
                        if (mysqli_query($connection, $sql)) {
                            $rid = $rid+1;
                            $hetongadd1 = $hetongadd1+1;
    
                            $instruct = '写入海关编号合同：'.$onlybh;
                            $username_ = $_SESSION['username'];
                            
                            $sql = "INSERT INTO log (username,instruct,time)
                            VALUES ('$username_','$instruct','$logintime')";
                            mysqli_query($connection, $sql);
    
                        } else {
                            //echo "错误: " . $sql . "<br>" . mysqli_error($connection);
                        }
                    }

                }
            }
            echo '新写入了'.$hetongadd1.'份合同，存在'.$hetongadd2.'份同编号合同。';
            
            $sql2 = "delete from xlsfile where filename='$fileName'";
            if(mysqli_query($connection, $sql2)){

                for ($i = 1; $i <= count($data)-1; $i++) {
                    $A_ = addslashes($data[$i]['A']);
                    $B_ = addslashes($data[$i]['B']);
                    $C_ = addslashes($data[$i]['C']);
                    $D_ = addslashes($data[$i]['D']);
                    $E_ = addslashes($data[$i]['E']);
                    $F_ = addslashes($data[$i]['F']);
                    $G_ = addslashes($data[$i]['G']);
                    $H_ = addslashes($data[$i]['H']);
                    $I_ = addslashes($data[$i]['I']);
                    $J_ = addslashes($data[$i]['J']);
                    $K_ = addslashes($data[$i]['K']);
                    $L_ = addslashes($data[$i]['L']);
                    $M_ = addslashes($data[$i]['M']);
                
                    $sql = "INSERT INTO xlsfile (filename,A_,B_,C_,D_,E_,F_,G_,H_,I_,J_,K_,L_,M_)
                    VALUES ('$fileName','$A_','$B_','$C_','$D_','$E_','$F_','$G_','$H_','$I_','$J_','$K_','$L_','$M_')";
                    mysqli_query($connection, $sql);
                }

            }

        }else{
            echo '文件上传失败！';
        }

    } else {
        switch (@$files['error']) {
            case 1:
                echo "上传的文件超过了 php.ini 中 upload_max_filesize 选项限制的值";
                break;
            case 2:
                echo "上传文件的大小超过了 HTML 表单中 MAX_FILE_SIZE 选项指定的值";
                break;
            case 3:
                echo "文件只有部分被上传";
                break;
            case 4:
                echo "没有文件被上传";
                break;
            case 6:
            case 7:
                echo "系统错误";
                break;
        }
    }
 
}
?>
<div style='width:100%;text-align:center;'>
<?php
upload_file($upfile); 
//echo upload_file($upfile);
?>
<br>
<br>
<input type="button" value="确定返回上一页" onclick="window.location.href='hetong_select1.php';">
</div>