<?php

define('GUVENLIK',true);

ini_set("soap.wsdl_cache_enabled", 0);
error_reporting(0);

//function handleError($errno, $errstr,$error_file,$error_line) {
//	echo "<b>Error:</b> [$errno] $errstr - $error_file:$error_line";
//	echo "<br />";
//	echo "Terminating PHP Script";
//
//	die();
//}

//set error handler
//set_error_handler("handleError");
//function exception_handler($exception) {
//	echo "Uncaught exception: " , $exception->getMessage(), "\n";
//}

ob_start();

require realpath('.') . '/system/system.php';

//$_SESSION['tcKimlik'] = '26062715942';
//$_SESSION['kUnvan'] = 'Dr. Öğr. Ü.';
//$_SESSION['kAdi'] = 'Serdar';
//$_SESSION['kSoyadi'] = 'AYDIN';

if(isset($_SESSION['login'])){
    require realpath('.') . '/views/index.php';
}else{
    require realpath('.') . '/login/index.php';
}

