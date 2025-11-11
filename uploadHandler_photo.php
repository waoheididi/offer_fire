<?php

header('Access-Control-Allow-Origin:*');
header("Access-Control-Allow-Credentials:true");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
header("Content-Type: text/html; charset=utf-8");//防止界面乱码

// 接收文件

//var_dump($_FILES); // 区别于$_POST、$_GET

//print_r($_FILES);

$file = $_FILES["img"];

// 先判断有没有错

if ($file["error"] == 0) {

 // 成功 

 // 判断传输的文件是否是图片，类型是否合适

 // 获取传输的文件类型

 $typeArr = explode("/", $file["type"]);

 if($typeArr[0]== "image"){

  // 如果是图片类型

  $imgType = array("png","jpg","jpeg");

  if(in_array($typeArr[1], $imgType)){ // 图片格式是数组中的一个

   // 类型检查无误，保存到文件夹内

   // 给图片定一个新名字 (使用时间戳，防止重复)

   $imgname = "C:/wamp64/www/uploadfile/firephoto/".time().".".$typeArr[1];

   // 将上传的文件写入到文件夹中

   // 参数1: 图片在服务器缓存的地址

   // 参数2: 图片的目的地址（最终保存的位置）

   // 最终会有一个布尔返回值
   $imgname=iconv("UTF-8","gb2312", $imgname);
   $bol = move_uploaded_file($file["tmp_name"], $imgname);

   if($bol){

	$arr = array ();
	array_push($arr, array('code' => '上传成功','imagename'=>time().".".$typeArr[1]));
	$json = json_encode((object)$arr);
	echo $json;
   } else {

	$arr = array ();
	array_push($arr, array('code' => '上传失败'));
	$json = json_encode((object)$arr);
	echo $json;

   };

  };

 } else {
  // 不是图片类型
	$arr = array ();
	array_push($arr, array('code' => '非可用图片格式'));
	$json = json_encode((object)$arr);
	echo $json;
 };

} else {

 // 失败

	$arr = array ();
	array_push($arr, array('code' => '文件错误','error'=>$file["error"]));
	$json = json_encode((object)$arr);
	echo $json;
	//echo $file["error"];

};

function resizeImage($im, $dest, $maxwidth, $maxheight) {
 $img = getimagesize($im);
 switch ($img[2]) {
 case 1:
  $im = @imagecreatefromgif($im);
  break;
 case 2:
  $im = @imagecreatefromjpeg($im);
  break;
 case 3:
  $im = @imagecreatefrompng($im);
  break;
 }
  
 $pic_width = imagesx($im);
 $pic_height = imagesy($im);
 $resizewidth_tag = false;
 $resizeheight_tag = false;
 if (($maxwidth && $pic_width > $maxwidth) || ($maxheight && $pic_height > $maxheight)) {
 if ($maxwidth && $pic_width > $maxwidth) {
  $widthratio = $maxwidth / $pic_width;
  $resizewidth_tag = true;
 }
  
 if ($maxheight && $pic_height > $maxheight) {
  $heightratio = $maxheight / $pic_height;
  $resizeheight_tag = true;
 }
  
 if ($resizewidth_tag && $resizeheight_tag) {
  if ($widthratio < $heightratio)
  $ratio = $widthratio;
  else
  $ratio = $heightratio;
 }
  
  
 if ($resizewidth_tag && !$resizeheight_tag)
  $ratio = $widthratio;
 if ($resizeheight_tag && !$resizewidth_tag)
  $ratio = $heightratio;
 $newwidth = $pic_width * $ratio;
 $newheight = $pic_height * $ratio;
  
 if (function_exists("imagecopyresampled")) {
  $newim = imagecreatetruecolor($newwidth, $newheight);
  imagecopyresampled($newim, $im, 0, 0, 0, 0, $newwidth, $newheight, $pic_width, $pic_height);
 } else {
  $newim = imagecreate($newwidth, $newheight);
  imagecopyresized($newim, $im, 0, 0, 0, 0, $newwidth, $newheight, $pic_width, $pic_height);
 }
  
 imagejpeg($newim, $dest);
 imagedestroy($newim);
 } else {
 imagejpeg($im, $dest);
 }
}


?>