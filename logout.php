<?php
 session_start();
 session_unset();
 session_destroy();
 
 $arr = array ();
 array_push($arr, array('code' => 'logout success'));
 $json = json_encode((object)$arr);
 echo $json;
 exit();
?>