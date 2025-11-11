<?php

require 'vendor/autoload.php';
        
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

$reader = new Xlsx();

header('Access-Control-Allow-Origin:*');
header("Access-Control-Allow-Credentials:true");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码


$upfile = $_FILES['xlsx'];
 

function upload_file($reader,$files, $path = "C:/wamp64/www/upload_fire", $imagesExt = ['xlsx','upload'])
{
    // 判断错误号
    if (@$files['error'] == 00) {
        // 判断文件类型
        $ext = strtolower(pathinfo(@$files['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $imagesExt)) {
            return "非法文件类型";
        }
 
        // 判断是否存在上传到的目录
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
 
        // 生成唯一的文件名
        $fileName = 'db.' . $ext;
 
        // 将文件名拼接到指定的目录下
        $destName = $path . "/" . $fileName;
 
        // 进行文件移动
        if (!move_uploaded_file($files['tmp_name'], $destName)) {
            //return "文件上传失败！";
            
            $arr = array ();
            $arr['code']=400;
            $json = json_encode($arr);
            echo $json;
        }else{

                    
            // session_start();
            require("getbase.php");

            
            $spreadsheet = $reader->load($destName);
            $sheet = $spreadsheet->getSheet(0);
            $data = $sheet->toArray();


            $connection = mysqli_connect($_servername, $_username, $_password, $_dbname);
            // 检测连接
            if (!$connection) {
                        die("Connection failed: " . mysqli_connect_error());
            }
            $connection->set_charset("utf8mb4"); // 设置字符集为utf8mb

            $xiaoshouji='';
            $query = mysqli_query($connection, "select * from basedata limit 1");
            if (!$query) {
            }
            while ($row = mysqli_fetch_assoc($query)) {
                $xiaoshouji=$row['xiaoshouji'];
            }
            mysqli_free_result($query);

            $table_to_copy = "basedata";
            $new_table_name = "basedata_".$xiaoshouji;

            $result2 = $connection->query("SHOW TABLES LIKE '$new_table_name'");
            if ($result2 && $result2->num_rows > 0) {
                $sql = "DROP TABLE $new_table_name";
                $connection->query($sql);
            }
            $connection->query("CREATE TABLE SET utf8mb4 COLLATE utf8mb4_general_ci $_dbname.$new_table_name LIKE $_dbname.$table_to_copy");
            $connection->query("INSERT INTO $_dbname.$new_table_name SELECT * FROM $_dbname.$table_to_copy");

            $sql = "TRUNCATE TABLE $table_to_copy";
            $connection->query($sql);
            $countrow=0;
            // print_r(count($data));
            
            $arrnote = array ();
            for ($j = 22; $j <= count($data)-1; $j++) {
                // echo $data[$j][0]."<br>";

                $xiaoshouji=$data[$j][0];
                $zhuanzhao='';
                $pinpai=$data[$j][1];
                $shangpinbianhao=$data[$j][2];
                $shangpinmingcheng=$data[$j][3];
                $baozhuang=$data[$j][4];
                $danweitiji=$data[$j][7];
                $danweizhongliang=$data[$j][8];
                $danweichicun=$data[$j][9];
                $lianjiage=$data[$j][10];
                $yibanleibie=$data[$j][22];
                $chixushijian=$data[$j][13];
                $shangpinmiaoshu=$data[$j][14];
                $shangpintupian=$data[$j][16];
                $shangpinshipin=$data[$j][17];
                $ceshibaogao=$data[$j][12];
                $wuliaoUPCdaima=$data[$j][19];
                $zhixiangUPCdaima=$data[$j][18];
                $meixiangshangpinrongliang=$data[$j][21];
                $chanpinliebie1=$data[$j][23];
                $chanpinliebie2=$data[$j][35];
                $chanpinliebie3=$data[$j][36];
                $chanpinliebie4=$data[$j][26];
                $chanpinliebie5=$data[$j][28];
                $chanpinliebie6=$data[$j][29];
                $chanpinliebie7=$data[$j][33];
                $EXhaoma=$data[$j][39];
                $UNhaoma=$data[$j][40];
                $chanpinliebieCFRhaoma=$data[$j][41];
                $yuliutiaomu1=$data[$j][34];
                $yuliutiaomu2=$data[$j][37];
                $yuliutiaomu3=$data[$j][5];
                $yuliutiaomu4=$data[$j][6];
                $yuliutiaomu5=$data[$j][11];
                $yuliutiaomu6=$data[$j][20];
                $yuliutiaomu7=$data[$j][38];
                $yuliutiaomu8=$data[$j][42];
                $yuliutiaomu9=$data[$j][43];
                $yuliutiaomu10=$data[$j][24];
                $yuliutiaomu11=$data[$j][25];
                $yuliutiaomu12=$data[$j][27];
                $yuliutiaomu13=$data[$j][30];
                $yuliutiaomu14=$data[$j][31];
                $yuliutiaomu15=$data[$j][32];

                
                if($chanpinliebie1!=null and $chanpinliebie1!=''){
                    $chanpinliebie1 = mysqli_real_escape_string($connection, $chanpinliebie1);
                }
                if($chanpinliebie2!=null and $chanpinliebie2!=''){
                    $chanpinliebie2 = mysqli_real_escape_string($connection, $chanpinliebie2);
                }
                if($chanpinliebie3!=null and $chanpinliebie3!=''){
                    $chanpinliebie3 = mysqli_real_escape_string($connection, $chanpinliebie3);
                }
                if($chanpinliebie4!=null and $chanpinliebie4!=''){
                    $chanpinliebie4 = mysqli_real_escape_string($connection, $chanpinliebie4);
                }
                if($chanpinliebie5!=null and $chanpinliebie5!=''){
                    $chanpinliebie5 = mysqli_real_escape_string($connection, $chanpinliebie5);
                }
                if($chanpinliebie6!=null and $chanpinliebie6!=''){
                    $chanpinliebie6 = mysqli_real_escape_string($connection, $chanpinliebie6);
                }
                if($chanpinliebie7!=null and $chanpinliebie7!=''){
                    $chanpinliebie7 = mysqli_real_escape_string($connection, $chanpinliebie7);
                }
                if($yuliutiaomu1!=null and $yuliutiaomu1!=''){
                    $yuliutiaomu1 = mysqli_real_escape_string($connection, $yuliutiaomu1);
                }
                if($yuliutiaomu2!=null and $yuliutiaomu2!=''){
                    $yuliutiaomu2 = mysqli_real_escape_string($connection, $yuliutiaomu2);
                }
                if($yuliutiaomu3!=null and $yuliutiaomu3!=''){
                    $yuliutiaomu3 = mysqli_real_escape_string($connection, $yuliutiaomu3);
                }
                if($yuliutiaomu4!=null and $yuliutiaomu4!=''){
                    $yuliutiaomu4 = mysqli_real_escape_string($connection, $yuliutiaomu4);
                }
                if($yuliutiaomu5!=null and $yuliutiaomu5!=''){
                    $yuliutiaomu5 = mysqli_real_escape_string($connection, $yuliutiaomu5);
                }
                if($yuliutiaomu6!=null and $yuliutiaomu6!=''){
                    $yuliutiaomu6 = mysqli_real_escape_string($connection, $yuliutiaomu6);
                }
                if($yuliutiaomu7!=null and $yuliutiaomu7!=''){
                    $yuliutiaomu7 = mysqli_real_escape_string($connection, $yuliutiaomu7);
                }
                if($yuliutiaomu8!=null and $yuliutiaomu8!=''){
                    $yuliutiaomu8 = mysqli_real_escape_string($connection, $yuliutiaomu8);
                }
                if($yuliutiaomu9!=null and $yuliutiaomu9!=''){
                    $yuliutiaomu9 = mysqli_real_escape_string($connection, $yuliutiaomu9);
                }
                if($yuliutiaomu10!=null and $yuliutiaomu10!=''){
                    $yuliutiaomu10 = mysqli_real_escape_string($connection, $yuliutiaomu10);
                }
                if($yuliutiaomu11!=null and $yuliutiaomu11!=''){
                    $yuliutiaomu11 = mysqli_real_escape_string($connection, $yuliutiaomu11);
                }
                if($yuliutiaomu12!=null and $yuliutiaomu12!=''){
                    $yuliutiaomu12 = mysqli_real_escape_string($connection, $yuliutiaomu12);
                }
                if($yuliutiaomu13!=null and $yuliutiaomu13!=''){
                    $yuliutiaomu13 = mysqli_real_escape_string($connection, $yuliutiaomu13);
                }
                if($yuliutiaomu14!=null and $yuliutiaomu14!=''){
                    $yuliutiaomu14 = mysqli_real_escape_string($connection, $yuliutiaomu14);
                }
                if($yuliutiaomu15!=null and $yuliutiaomu15!=''){
                    $yuliutiaomu15 = mysqli_real_escape_string($connection, $yuliutiaomu15);
                }


                

                if($pinpai!=null and $pinpai!=''){
                    $pinpai = mysqli_real_escape_string($connection, $pinpai);
                }
                if($shangpinbianhao!=null and $shangpinbianhao!=''){
                    $shangpinbianhao = mysqli_real_escape_string($connection, $shangpinbianhao);
                }
                if($shangpinmingcheng!=null and $shangpinmingcheng!=''){
                    $shangpinmingcheng = mysqli_real_escape_string($connection, $shangpinmingcheng);
                }
                if($baozhuang!=null and $baozhuang!=''){
                    $baozhuang = mysqli_real_escape_string($connection, $baozhuang);
                }
                if($danweitiji!=null and $danweitiji!=''){
                    $danweitiji = mysqli_real_escape_string($connection, $danweitiji);
                }
                if($danweichicun!=null and $danweichicun!=''){
                    $danweichicun = mysqli_real_escape_string($connection, $danweichicun);
                }
                // if($lianjiage!=null and $lianjiage!=''){
                //     $lianjiage = mysqli_real_escape_string($connection, $lianjiage);
                // }
                if($yibanleibie!=null and $yibanleibie!=''){
                    $yibanleibie = mysqli_real_escape_string($connection, $yibanleibie);
                }
                if($chixushijian!=null and $chixushijian!=''){
                    $chixushijian = mysqli_real_escape_string($connection, $chixushijian);
                }
                if($shangpinmiaoshu!=null and $shangpinmiaoshu!=''){
                    $shangpinmiaoshu = mysqli_real_escape_string($connection, $shangpinmiaoshu);
                }
                if($shangpintupian!=null and $shangpintupian!=''){
                    $shangpintupian = mysqli_real_escape_string($connection, $shangpintupian);
                }
                if($shangpinshipin!=null and $shangpinshipin!=''){
                    $shangpinshipin = mysqli_real_escape_string($connection, $shangpinshipin);
                }
                if($ceshibaogao!=null and $ceshibaogao!=''){
                    $ceshibaogao = mysqli_real_escape_string($connection, $ceshibaogao);
                }
                if($wuliaoUPCdaima!=null and $wuliaoUPCdaima!=''){
                    $wuliaoUPCdaima = mysqli_real_escape_string($connection, $wuliaoUPCdaima);
                }
                if($zhixiangUPCdaima!=null and $shangpinshipin!=''){
                    $zhixiangUPCdaima = mysqli_real_escape_string($connection, $zhixiangUPCdaima);
                }
                if($meixiangshangpinrongliang!=null and $meixiangshangpinrongliang!=''){
                    $meixiangshangpinrongliang = mysqli_real_escape_string($connection, $meixiangshangpinrongliang);
                }
                if($EXhaoma!=null and $EXhaoma!=''){
                    $EXhaoma = mysqli_real_escape_string($connection, $EXhaoma);
                }
                if($UNhaoma!=null and $UNhaoma!=''){
                    $UNhaoma = mysqli_real_escape_string($connection, $UNhaoma);
                }
                if($chanpinliebieCFRhaoma!=null and $chanpinliebieCFRhaoma!=''){
                    $chanpinliebieCFRhaoma = mysqli_real_escape_string($connection, $chanpinliebieCFRhaoma);
                }


                $sql = "INSERT INTO basedata (xiaoshouji,zhuanzhao,pinpai,shangpinbianhao,shangpinmingcheng,
                baozhuang,danweitiji,danweizhongliang,danweichicun,lianjiage,
                yibanleibie,chixushijian,shangpinmiaoshu,shangpintupian,shangpinshipin,
                ceshibaogao,wuliaoUPCdaima,zhixiangUPCdaima,meixiangshangpinrongliang,chanpinliebie1,
                chanpinliebie2,chanpinliebie3,chanpinliebie4,chanpinliebie5,chanpinliebie6,
                chanpinliebie7,EXhaoma,UNhaoma,chanpinliebieCFRhaoma,yuliutiaomu1,
                yuliutiaomu2,yuliutiaomu3,yuliutiaomu4,yuliutiaomu5,yuliutiaomu6,
                yuliutiaomu7,yuliutiaomu8,yuliutiaomu9,yuliutiaomu10,
                yuliutiaomu11,yuliutiaomu12,yuliutiaomu13,yuliutiaomu14,yuliutiaomu15)
                VALUES ('$xiaoshouji','$zhuanzhao','$pinpai','$shangpinbianhao','$shangpinmingcheng',
                '$baozhuang','$danweitiji','$danweizhongliang','$danweichicun','$lianjiage',
                '$yibanleibie','$chixushijian','$shangpinmiaoshu','$shangpintupian','$shangpinshipin',
                '$ceshibaogao','$wuliaoUPCdaima','$zhixiangUPCdaima','$meixiangshangpinrongliang','$chanpinliebie1',
                '$chanpinliebie2','$chanpinliebie3','$chanpinliebie4','$chanpinliebie5','$chanpinliebie6',
                '$chanpinliebie7','$EXhaoma','$UNhaoma','$chanpinliebieCFRhaoma','$yuliutiaomu1',
                '$yuliutiaomu2','$yuliutiaomu3','$yuliutiaomu4','$yuliutiaomu5','$yuliutiaomu6',
                '$yuliutiaomu7','$yuliutiaomu8','$yuliutiaomu9','$yuliutiaomu10',
                '$yuliutiaomu11','$yuliutiaomu12','$yuliutiaomu13','$yuliutiaomu14','$yuliutiaomu15')"; 
                if(mysqli_query($connection, $sql)){
                    $countrow=$countrow+1;
                }else{
                    array_push($arrnote, array('row' => $j+1,'shangpinbianhao' => $shangpinbianhao));
                }
            }


            $arr = array ();
            $arr['code']=200;
            $arr['xiaoji']=$xiaoshouji;
            $arr['count']=(count($data)-22);
            $arr['insert']=$countrow;
            $arr['msg']=$arrnote;
            $json = json_encode($arr);
            echo $json;
            //return "文件上传成功！";
        }

    } else {
        // 根据错误号返回提示信息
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
upload_file($reader,$upfile);
//echo upload_file($upfile);

?>