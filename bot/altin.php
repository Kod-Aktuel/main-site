<?php
error_reporting(0);
$url ="https://api.genelpara.com/iframe/?symbol=altin&altin=GA,C,Y,T,CMR";
$curl = curl_init();
curl_setopt_array($curl,[
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
]);

$data = curl_exec($curl);
$doc = new DOMDocument();
$doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$data);
$xpath = new DOMXpath($doc);
$veri  = $xpath->query('//*/div/div/div/ul');

foreach ($veri as $a)
{
    $kisaltma = $xpath->query('li[1]', $a)->item(0)->nodeValue;
    $isim = $xpath->query('li[2]', $a)->item(0)->nodeValue;
    $deger = $xpath->query('li[3]/span', $a)->item(0)->nodeValue;

    $sonuc[$kisaltma] = [
        'isim' => $isim,
        'deger' => $deger,
    ];
}
echo '<pre>';
print_r($sonuc);

//echo $data;


/*
    $temp_dom = new DOMDocument();
    $temp_dom->loadHTML($data);

    // As loadHTML() adds a DOCTYPE as well as <html> and <body> tag, let’s create another DOMDocument and import just the nodes we want
    $dom = new DOMDocument();
    $first_div = $temp_dom->getElementsByTagName('a');
    foreach ($first_div-> as $a)
    {
        var_dump($a);
    }*/

/*
$doc = new DOMDocument();
$doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$data);
$xpath = new DOMXpath($doc);
$resim  = $xpath->query('//*');

//*[@id="k-0"]/div/div/div[2]/div/div[3]/text()
foreach ($resim as $a)
{
    $aa = $xpath->query('@href', $a)->item(0)->nodeValue;
    $a1 = $xpath->query('text()', $a)->item(0)->nodeValue;
    var_dump($a1);
}
*/

