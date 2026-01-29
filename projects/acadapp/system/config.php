<?php
	// session_cache_expire(1);
	session_start();
	//session_destroy();
	// header('Content-Type: text/html; charset=ISO-8859-9');
	echo !defined("GUVENLIK") ? die("ERİŞİM ENGELLENDİ !") : null;

	#Hataları Göstermeme
	error_reporting(1);

	require 'lib/BasicDB.php';
	/* Bağlantı Parametreleri */
	$config['db'] = [
		'host' => 'localhost',
		'name' => 'koda_acadapp_db',
		'user' => 'koda_db_admin',
		'pass' => 'p942hLymp133nK!q',
	];

	/*
	 	'host' => 'localhost',
		'name' => 'koda_acadapp',
		'user' => 'koda_acadapp_db',
		'pass' => 'M-E9psKzr37D2Nb0',
	 * */

	/* Bağlanıyoruz ... */
	try {
		//$db = new PDO("mysql:Host=$server;Database=$database", $kullaniciadi, $sifre);
		$db = new BasicDB($config['db']['host'], $config['db']['name'], $config['db']['user'], $config['db']['pass']);
	} catch ( PDOException $e ){
		echo $e->getMessage();
	}

	/* Parametlerimizi tanımlıyoruz */
	define("URL","https://atama.atauni.edu.tr/");
	define("ROOT_PATH",__DIR__.'/..');

	define('CRYPTO_METHOD', 'AES-128-CBC');
	define('CRYPTO_KEY', '!Baum-2021.*ap.atauni');
?>
