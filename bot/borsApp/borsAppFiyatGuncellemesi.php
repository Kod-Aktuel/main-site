<?php

// db connection
$server = "89.252.159.194";
$database = "kodaktue_borsApp";
$kullaniciadi = "kodaktue_admin";
$sifre = "cimbom255325";

try {
    $db = new PDO("mysql:host=$server;dbname=$database;charset=utf8", $kullaniciadi, $sifre);
} catch ( PDOException $e ){
    echo $e->getMessage();
}

$curl = curl_init();

curl_setopt_array($curl, array(
    //CURLOPT_URL => "https://api.collectapi.com/economy/hisseSenedi",
    CURLOPT_URL => "https://api.collectapi.com/economy/liveBorsa",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => array(
        "authorization: apikey 67XskQLBM3GQ5pWeMKYTMd:3ueAinDnmo4DEJwzAKDqRa",
        "content-type: application/json"
    ),
));

$response = curl_exec($curl);
$response = json_decode($response);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
} else {
    echo 'başarılı';
    //echo '<pre>';
    //print_r($response->result);
    foreach ($response->result as $item):
        $arr[$item->name] = array(
            'fiyat' => $item->pricestr,
            'zaman' => date('d.m.Y').' '.$item->time,
        );
    endforeach;

    //echo '<pre>';
    //print_r($arr);

    file_put_contents('borsApp.json', json_encode($arr));
}