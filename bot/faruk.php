    <?php
    error_reporting(0);
    $url ="https://www.atauni.edu.tr";
    $url ="https://atauni.edu.tr/faruk-kocyigit";
    $url = 'https://uzem.ktu.edu.tr/?id=10';
    $curl = curl_init();
    curl_setopt_array($curl,[
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $data = curl_exec($curl);

    /**/
    preg_match_all('/([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9_-]+)/', $data, $result);
    curl_close($curl);
    var_dump($result);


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

