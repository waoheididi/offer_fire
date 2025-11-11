<?php

header('Access-Control-Allow-Origin:*');
header("Access-Control-Allow-Credentials:true");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码


$upfile = $_FILES['upfile'];
 

function upload_file($files, $path = "C:/wamp64/www/uploadfile/firefile", $imagesExt = ['xls','xlsx','pdf'])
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
        $fileName = md5(uniqid(microtime(true), true)) . '.' . $ext;
 
        // 将文件名拼接到指定的目录下
        $destName = $path . "/" . $fileName;
 
        // 进行文件移动
        if (!move_uploaded_file($files['tmp_name'], $destName)) {
            //return "文件上传失败！";
            
            $arr = array ();
            array_push($arr, array('code' => '上传失败'));
            $json = json_encode((object)$arr);
            echo $json;
        }
        //return "文件上传成功！";

        $arr = array ();
        array_push($arr, array('code' => '上传成功','imagename'=>$fileName,'filename'=>$files['name']));
        $json = json_encode((object)$arr);
        echo $json;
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
upload_file($upfile);
//echo upload_file($upfile);

?>