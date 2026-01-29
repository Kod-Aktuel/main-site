<?php

class yoksisService {

    public $yoksisMainUrl = "https://akademik.yok.gov.tr";
    public $allUniversityUrl = "https://akademik.yok.gov.tr/AkademikArama/view/universityListview.jsp";
    public $cookie = "";

    public function curlYap ($url){

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HEADER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        if($this->cookie) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, array("Cookie:". $this->cookie));
        }

        $data = curl_exec($curl);
        // Bu if bloğu ile yöksis sayfasının bizi ikinci yönlendirdiği sayfaya ulaşabiliyoruz.
        // Bunu yazmazsak 302 yönlendirmesi alıyoruz.
        if(preg_match_all('/Location: (.*)/i',$data,$sonuclar) > 0) {
            $adres = str_replace(Array("\r","\n"),"",$sonuclar[1][0]);
            $data = $this->curlYap($adres);
        }
        curl_close($curl);
        unset($curl);

        return $data;
    }

    public function getAllUniversity(){

        $arr = array();
        $data = $this->curlYap($this->allUniversityUrl);

        preg_match_all('/JSESSIONID(.*?);/i',$data,$result);
        $_SESSION['yoksisCookie'] = $result[0][0];
        $this->cookie = $result[0][0];

        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$data);
        $xpath = new DOMXpath($doc);
        $tableRows = $xpath->query('//*[@class="table table-striped"]/tbody/tr');

        foreach ($tableRows as $row)
        {
            $universityUrl = $xpath->query('./td[1]/a/@href', $row)->item(0)->nodeValue;
            $universityUrl = $this->yoksisMainUrl.$universityUrl;

            $universityName = $xpath->query('./td[1]/a', $row)->item(0)->nodeValue;

            $arr[] = array(
                'universityName' => $universityName,
                'universityUrl' => $universityUrl,
            );
        }

        return $arr;
    }

    public function getAllPersonsFromUniversity($uniUrl){
        $arr = array();
        $this->cookie = $_SESSION['yoksisCookie'];
        $uniData = $this->curlYap($uniUrl);

        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$uniData);
        $xpath = new DOMXpath($doc);
        $tableRows = $xpath->query('//*[@id="authorlistTb"]/tbody/tr');

        foreach ($tableRows as $row){
            $mail = str_replace('mailto:','',$xpath->query('./td[4]/a/@href', $row)->item(0)->nodeValue);

            if($mail)
                $arr[] = $mail;
        }

        $nextUrl = $xpath->query('//*[@class="pagination"]/li[@class="active"]/following-sibling::li/a/@href')->item(0)->nodeValue;

        foreach ($tableRows as $row){
            $mail = str_replace('mailto:','',$xpath->query('./td[4]/a/@href', $row)->item(0)->nodeValue);

            if($mail)
                $arr[] = $mail;
        }

        return array(
            'data' => $arr,
            'nextUrl' => $nextUrl
        );
    }
}