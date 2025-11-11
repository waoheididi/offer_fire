<?php

	// header('Access-Control-Allow-Origin:*');
	// header("Access-Control-Allow-Credentials:true");
	// header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
	// header('Access-Control-Allow-Methods: GET, POST, PUT,DELETE,OPTIONS');
	// header("Content-Type: text/html; charset=utf-8");//防止界面乱码

	session_start();
	date_default_timezone_set('PRC');
	$_servername = '127.0.0.1';
	$_username = "root";
	$_password = "";
	$_dbname = "offer_fire";
	
	$POST_ = json_decode(file_get_contents("php://input"),true);
?>