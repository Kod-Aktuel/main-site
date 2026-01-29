<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of yoksisAkademik
 *
 * @author Faruk
 */
class yoksisAkademik {
    //put your code here
    public $adres="https://akademik.yok.gov.tr/AkademikArama/AkademisyenArama";
    //  public $adres="https://akademik.yok.gov.tr/AkademikArama/AkademisyenArama";
    public $cerez="";
    /**
     *  ilgi arama tez makale akademisyen bilgilerini gerir
     *
     * */
    public function getirAkademikYokTurler($arama)
    {
        // return  $this->adres;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->adres);
        //   curl_setopt($ch, CURLOPT_URL, "https://akademik.yok.gov.tr/AkademikArama/");
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS,    "aramaTerim=". urlencode($arama)."&islem=1&yazarCheckbox=on&kitapCheckbox=on&PatentCheckbox=on&projeCheckbox=on&MakaeleCheckbox=on&BildiriCheckbox=on&SanatsalCheckbox=on&TezCheckbox=on");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $xml = curl_exec($ch);
        curl_close($ch);
        unset($ch);

        preg_match_all('/JSESSIONID(.*?);/i',$xml,$sonuclar);
        $_SESSION["akademikYok"] = $sonuclar[0][0];
        $this->cerez = $sonuclar[0][0];
//        $xml =  $this->curlYap($this->adres,"" , $this->cerez );
//        echo $xml;
        if( preg_match('/searchResultview/i',$xml)){
            $aramaSonuclari=$this->curlYap("https://akademik.yok.gov.tr/AkademikArama/view/searchResultview.jsp");
            preg_match_all("/\<a(.*?)AkademikArama(.*?)\">(.*)\<\/a>(.*)\<\/h3\>/", $aramaSonuclari,$kategoriler);
            $sonuclar =array();
            foreach ($kategoriler[0] as $key=>$deger)
            {
                if($kategoriler[3][$key] !="Projeler") //projeler tur eklemişler çalışmıyor
                {
                    $sonuclar[]=array(
                        "adres" => "/AkademikArama/".urlencode($kategoriler[2][$key]),
                        "ad"    => $kategoriler[3][$key]
                    );
                }
            }
            if(!$sonuclar){
                return array(array("Hata" => 1 , "Mesaj" => "Sonuç Yok"));
            }
            return $sonuclar;
        }else{
            return array(array("Hata" => 1 , "Mesaj" => "Sonuç Yok. Hata olduğunuz düşümüyor iseniz destekden yazınız. "));
        }
    }
    public function getriAkademikAramaSonuclari($tur ,$link )
    {
        $this->cerez = $_SESSION["akademikYok"];
        $veri= $this->curlYap("http://akademik.yok.gov.tr". urldecode($link));

        if($tur == "Akademisyenler")
        {
            $sonuc =   $this->akademisyen($veri, '//*[@id="authorlistTb"]/tbody/tr');
//            var_dump($sonuc);
//            return;
        }
        else if($tur == "Projeler")
        {
            if(!$veri)
            {
                $veri= $this->curlYap("http://akademik.yok.gov.tr/AkademikArama/view/searchResultviewListAuthor.jsp");
            }

            $sonuc =   $this->projeler($veri, '//*/table[@class="table table-striped"]/*/tr');
            if(!$sonuc)
            {
                return [];
            }
        }
        else if($tur == "Sanatsal faaliyetler")
        {
            $sonuc =   $this->sanatlar($veri, '//*[@class="baslika"]/../../../tr');
        }
        else if($tur == "Patentler")
        {
            $sonuc =   $this->Patentler($veri, '//*[@class="projectmain"]');
        }
        else if($tur == "Kitaplar")
        {
            $sonuc =   $this->kitaplar($veri, '//*[@class="baslika"]/../../../tr');
        }
        else
        {
            $sonuc =  $this->makaleler($veri, '//*[@class="baslika"]/../../../tr');
        }
        return $sonuc ? $sonuc  : [];
    }
    public function getirAkademisyenDetay($link)
    {
        $this->cerez =$_SESSION["akademikYok"];
        $html = $this->curlYap("http://akademik.yok.gov.tr".$link );
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$html);
        $xpath = new DOMXpath($doc);
        $resim  = $xpath->query('//*/div[@class="row borderLine"]/div/img/@src')->item(0)->nodeValue;
        $adSoyad  = $xpath->query('//*/div[@class="row borderLine"]/div/img/@alt')->item(0)->nodeValue;
        $unvan  = trim( $xpath->query('//*/table[@id="authorlistTb"]/tr/td/h4')->item(0)->nodeValue);
        //  $birim  = trim( $xpath->query('//*/div[@class="row borderLine"]/div[2]/text()[2]')->item(0)->nodeValue);
        // $birim  = trim( $xpath->query('//*/table[@id="authorlistTb"]/tr/td')->item(0)->nodeValue);
        $birim  = trim( $xpath->query('//*/table[@id="authorlistTb"]/tr/td/text()')->item(0)->nodeValue);
        //*[@id="authorInfo_10378"]/td/text()[1]
        preg_match_all('/(.*?)\//im', $birim ,$birimler);
        preg_match_all('/\((.*?):(.*\d)\)/im', $birim ,$yokId);
        $eposta  = $xpath->query('//*/table[@id="authorlistTb"]/tr/td/a[contains(@href,"mailto")]/@href')->item(0)->nodeValue;
        if($eposta)
        {
            $eposta = str_replace("mailto:", "", $eposta);
        }
        $resimDurum =  preg_match("/.*?https:/im",$resim);
        $sonuc = array(
            "resim" => $resimDurum == 1 ?  $resim :  "false",
            "adSoyad" =>trim($adSoyad),
            "unvan" => trim(str_replace($adSoyad, "", $unvan)),
            "universite" =>$birimler[1][0],
            "fakulte" =>$birimler[1][1],
            "bolum" =>$birimler[1][2],
            "program" =>$birimler[1][3],
            "yokId" =>trim($yokId[2][0]),
            "eposta" =>$eposta,
            "BirimUzunAd" =>$birim,
        );
        return $sonuc;
    }
    public function curlYap($adres,$post="",$cerez="") {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $adres);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        if($this->cerez) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Cookie:". $this->cerez));
        }
        $xml = curl_exec($ch);
        if(preg_match_all('/Location: (.*)/i',$xml,$sonuclar) > 0) {
            $adres=str_replace(Array("\r","\n"),"",$sonuclar[1][0]);
            $xml=$this->curlYap($adres);
        }
        curl_close($ch);
        unset($ch);
        return $xml;
    }
    public function akademisyen($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);
        $linkler = array();
        foreach ($sorgu as $deger)
        {
            $icerik =  $deger->nodeValue;
            $resim = $xpath->query('./td[2]/a/img/@src', $deger)->item(0)->nodeValue;
            $unvan = $xpath->query('./td[3]/h6', $deger)->item(0)->nodeValue;
            $isim = $xpath->query('./td[3]/h4', $deger)->item(0)->nodeValue;
            $eposta  = str_replace("mailto:","", $xpath->query('./td[4]/a/@href', $deger)->item(0)->nodeValue);
            $birim = $xpath->query('./td[3]/h6[2]', $deger)->item(0)->nodeValue;
            $adres = preg_replace("/sira\=.*\&/","islem=direct&",$xpath->query('./td[3]/h4/a/@href', $deger)->item(0)->nodeValue);
            $alanlar = $xpath->query('./td[3]/span/a', $deger);
            $alanDizi = "";
            foreach ($alanlar as $alan)
            {
                $alanDizi .= $alan->nodeValue.", ";
            }
            $linkler[] =array(
                "resim" =>$resim,
                "unvan" =>$unvan,
                "adSoyad" =>$isim,
                "birim" =>$birim,
                "baslik" => substr($alanDizi,0,-2),
                "adres" =>$adres,
                "eposta" =>$eposta,
            );
        }
        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }
        return array(
            "icerik" =>$linkler,
            "sayfalar" =>$sayfalar
        );
    }
    public function makaleler($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);
        $linkler = array();
        foreach ($sorgu as $deger)
        {
            // $icerik =  $deger->nodeValue;
            $baslik = $xpath->query('./td/span[@class="baslika"]', $deger)->item(0)->nodeValue;
            $turu = $xpath->query('./td/h6', $deger)->item(0)->nodeValue;
            $dergi = str_replace(Array("\r","\n"),"",$xpath->query('./td', $deger)->item(0)->C14N());
            preg_match_all('/\((.*?)&#xD;(.*?)<h6>/i', $dergi,$dergiler);
            $dergi=("(".$dergiler[1][0]);

            $yazarlar = $xpath->query('td/a[@id="popoverData"]', $deger);
            foreach ($yazarlar as $alan)
            {
                preg_match_all("/(\<\/b\>)(.*?)(\<b\>)/i", $xpath->query('./@data-content', $alan)->item(0)->nodeValue."<b>", $data);
                $yazarlarDizi[] =  array(
                    "adSoyad" =>$alan->nodeValue,
                    "birim" =>$dergi,
                    "baslik" => trim($baslik),
                    "unvan" => strip_tags($data[0][0]),
                    "adres" =>$xpath->query("./@href" , $alan)->item(0)->nodeValue,
                    "gorev" =>strip_tags($data[0][1]),
                    "aktifUnvan" =>strip_tags($data[0][2]),
                    "turu" => str_replace(Array("\r","\n"),"",substr(trim(implode(",",explode("\n\n",$turu))),0,-1)),
                );
            }


        }

        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }
        return array(
            "icerik" =>$yazarlarDizi,
            "sayfalar" =>$sayfalar
        );
    }
    public function sanatlar($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);
        $linkler = array();
        $yazarlarDizi = array();
        foreach ($sorgu as $deger)
        {
            $baslik = $xpath->query('./td[2]/h5/span', $deger)->item(0)->nodeValue;
            $dergi = $xpath->query('./td/h6', $deger)->item(0)->nodeValue;
            $yazarlar = $xpath->query('td[2]/h4/a', $deger);
            foreach ($yazarlar as $alan)
            {

                $yazarlarDizi[] =  array(
                    "adSoyad" =>$alan->nodeValue,
                    "adres" => $xpath->query("./@href" , $alan)->item(0)->nodeValue,
                    "baslik" => trim($baslik),
                    "birim" =>$dergi,
                    "unvan" =>"",
                );
            }
        }
        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }
        return array(
            "icerik" =>$yazarlarDizi,
            "sayfalar" =>$sayfalar
        );
    }
    public function Patentler($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);

        $linkler = array();
        $yazarlarDizi =array();
        foreach ($sorgu as $deger)
        {
            $baslik = trim($xpath->query('./h5[@class="projectTitle"]/strong', $deger)->item(0)->nodeValue);
            $dergi = trim($xpath->query('./div[@class="projectAuthor"]', $deger)->item(0)->nodeValue);
            $yazarlar = $xpath->query('./h5[@class="projectTitle"]/a', $deger);
            foreach ($yazarlar as $alan)
            {
                $yazarlarDizi[] =  array(
                    "adSoyad" =>$alan->nodeValue,
                    "adres" =>$xpath->query("./@href" , $alan)->item(0)->nodeValue,
                    "unvan" =>  $xpath->query('./@data-content', $alan)->item(0)->nodeValue,
                    "baslik" => trim($baslik),
                    "birim" =>$dergi,
                );
            }
        }
        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }
        return array(
            "icerik" =>$yazarlarDizi,
            "sayfalar" =>$sayfalar
        );
    }
    public function projeler($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);
        $yazarlarDizi =array();
        foreach ($sorgu as $deger)
        {
            $baslik = $xpath->query('./td/h5/span[@class="baslikp"]', $deger)->item(0)->nodeValue;
            $turu = $xpath->query('./td/h6', $deger)->item(0)->nodeValue;
            $dergi = trim($xpath->query('./td/h6[2]', $deger)->item(0)->nodeValue);
            $yazarlar = $xpath->query('td/a[@id="popoverData"]', $deger);
            foreach ($yazarlar as $alan)
            {

                $yazarlarDizi[] =  array(
                    "adSoyad" =>$alan->nodeValue,
                    "unvan" =>$xpath->query("./@data-content" , $alan)->item(0)->nodeValue,
                    "adres" =>$xpath->query("./@href" , $alan)->item(0)->nodeValue,
                    "baslik" => trim($baslik),
                    "birim" => str_replace(Array("\r","\n"),"",trim(implode(",",explode("\n\n",$dergi)))),
                );
            }
        }
        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }

        return array(
            "icerik" =>$yazarlarDizi,
            "sayfalar" =>$sayfalar
        );
    }
    public function kitaplar($xml, $sorgu)
    {
        $doc = new DOMDocument();
        $doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$xml);
        $xpath = new DOMXpath($doc);
        $sorgu = $xpath->query($sorgu);
        $linkler = array();
        $yazarlarDizi = array();
        foreach ($sorgu as $deger)
        {
            $baslik = $xpath->query('./td/span[@class="baslika"]', $deger)->item(0)->nodeValue;
            $turu = $xpath->query('./td/h6', $deger)->item(0)->nodeValue;
            $dergi = str_replace(Array("\r","\n"),"",$xpath->query('./td', $deger)->item(0)->C14N());
            preg_match_all('/(Yayın\sYeri\:)(.*?)<p>/i', $dergi,$dergiler);
            $dergi=("Yayın Yeri:".$dergiler[2][0]);

            $yazarlar = $xpath->query('td/a[@id="popoverData"]', $deger);
            foreach ($yazarlar as $alan)
            {
                $yazarlarDizi[] =  array(
                    "adSoyad" =>$alan->nodeValue,
                    "adres" =>$xpath->query("./@href" , $alan)->item(0)->nodeValue,
                    "unvan" =>$xpath->query("./@data-content" , $alan)->item(0)->nodeValue,
                    "baslik" => trim($baslik),
                    "birim" =>$dergi,
                );
            }

        }
        $sayfalar = array();
        $sorgu = $xpath->query('//*/ul[@class="pagination"]/li');
        foreach ($sorgu as $deger)
        {
            $href = $xpath->query('./a/@href', $deger)->item(0)->nodeValue;
            $sayfa = $xpath->query('./a', $deger)->item(0)->nodeValue;
            $aktif = $xpath->query('./@class', $deger)->item(0)->nodeValue;
            $sayfalar[] = array(
                "href" =>urlencode($href),
                "sayfa" =>$sayfa,
                "aktif" =>$aktif
            );
        }
        return array(
            "icerik" =>$yazarlarDizi,
            "sayfalar" =>$sayfalar
        );
    }


    /**
     *  Lisansüstü Juri Mail Gönderme
     *
     **/
    public function mailGonder($Bilgiler ,$hash)
    {

        $danisman = "";
        $danisman .= "<table border='0'>";
        $danisman .= "<tr>";
        $danisman .= "<th colspan='2'> Öğrencinin Danışmanı ve İletişim Bilgileri";
        $danisman .= "</th>";
        $danisman .= "</tr>";
        $danisman .= "<tr>";
        $danisman .= "<td> Unvanı, Adı ve Soyadı ";
        $danisman .= "</td>";
        $danisman .= "<td>";
        $danisman .= $Bilgiler[0]["danisman"];
        $danisman .= "</td>";
        $danisman .= "</tr>";
        foreach ($Bilgiler as $deger)
        {
            $danisman .= "<tr>";
            $danisman .= "<td>";
            $danisman .= ($deger["IletisimTip"] == 3 ? "Telefon" :"E-posta");
            $danisman .= "</td>";
            $danisman .= "<td>";
            $danisman .=  ($deger["IletisimTip"] == 3 ? "<a href='tel:".$deger["Numara"]."'>".$deger["Numara"]."</a>" : $deger["Numara"]);
            $danisman .= "</td>";
            $danisman .= "</tr>";
        }
        $danisman .= "</table>";
        $Bilgiler = $Bilgiler[0];
        //  $hash = $this->encrypt("Id:".$Bilgiler["Id"]."|EId:".$Bilgiler["EtkinlikId"], "JuriGorevi", "lisasnustu");
        $mesaj = "Sayın ".$Bilgiler["Unvan"]." ".$Bilgiler["AdiSoyadi"]." <br>";
        $mesaj.= " &emsp;Üniversitemiz ".$Bilgiler["ensAd"]." ".$Bilgiler["prgAd"]." Öğrencisi ".$Bilgiler["isim"]." ".$Bilgiler["soyad"] ;
        if($Bilgiler["EtkinlikTurInt"] ==1)
        {
            $mesaj.= " tarafından hazırlanacak olan  \"" .$Bilgiler["Baslik"]."\" konulu tez için " ;
        }else{
            $mesaj.= " \"" .$Bilgiler["EtkinlikTurStr"]."\" Jüri Görevine " ;

        }
        $mesaj.= "Enstitü Yönetim Kurulunun ".$Bilgiler["YKKTarihi"]." tarih ve ".$Bilgiler["YKKSayisi"]." sayılı kararı ile \"".$Bilgiler["GorevStr"]."\" olarak atanmış bulunmaktasınız."  ;
        $mesaj.= "<br><br>";
        $mesaj.= "&emsp;Bu görevi kabul ediyor iseniz <a href='".URL_YONELENDIR."/moduller/dis/login/juriGiris/".$hash."'>buradaki linki</a> kullanarak Öğrenci Bilgi Sistemine giriş yapabilirsiniz. Öğrenci Bilgi Sisteminde (OBS) daha önce, kullanıcı olarak bilgileriniz var ise “T.C / Kullanıcı Adı” ve “Şifreniz” ile sisteme giriş yapabilir, yok ise  “Kaydol” menüsü ile sisteme kullanıcı olarak kaydolabilirsiniz.<br><br>";
        $mesaj.= "&emsp;Öğrenci hakkında bilgi almak için aşağıdaki bilgileri kullanarak öğrencinin danışmanı ile iletişim kurabilirsiniz.<br> ";
        $mesaj .="<br>";
        $mesaj .=$danisman;

        //  return $mesaj;
        require_once PHPMAIL;
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            $mail->CharSet = "UTF-8";
            $mail->isSMTP();
            $mail->Host = 'posta.atauni.edu.tr';
            $mail->SMTPAuth = false;
            $mail->SMTPSecure = 'TLS';
            $mail->Port = 25;
            $mail->Priority = 1;
            $mail->AddCustomHeader("X-MSMail-Priority: High");
            $mail->AddCustomHeader("Importance: High");
            $mail->setFrom('obsdestek@atauni.edu.tr', 'ATATÜRK ÜNİVERSİTESİ ÖĞRENCİ BİLGİ SİSTEMİ DESTEK');
            $mail->setLanguage('tr');
            $mail->addAddress($Bilgiler["Eposta"],$Bilgiler["AdiSoyadi"]);
            if($_SESSION["BireyId"] == "263721")
                $mail->addBCC("f.kocyigit@atauni.edu.tr","faruk");
            //$mail->addAddress("f.kocyigit@atauni.edu.tr","faruk"); /////  bunu sonun da silecem ..................
            $mail->isHTML(true);
            $mail->Subject = "ATATÜRK ÜNİVERSİTESİ";
            $mail->Body    = $mesaj;
            $mail->AltBody ="ATATÜRK ÜNİVERSİTESİ ÖĞRENCİ BİLGİ SİSTEMİ";


            if($mail->send())
            {
                return array(array("Hata" =>0 , "Mesaj" =>"E-posta Gönderildi."));
            }else{
                return  array(array("Hata" =>1 , "Mesaj" =>"E-posta Gönderilmedi. Tekrar Deneyiniz."));
            }
        } catch (Exception $e) {
            return  array(array("Hata" =>1 , "Mesaj" =>"Teknik Bir Hata oluştu", 'error' =>$e, 'mail'=>$mail->ErrorInfo));
        }
    }

}
