<?php
error_reporting(1);
//@session_start();
class personelPuanBilgileri {

    private $username;
    private $password;
    private $wsdl;
    private $servis;

    function __construct() {

//        $this->username  = "PersonelAdmin";
//        $this->password  = "!2021PersonelSevices..!";
//        //$this->wsdl             = 'http://servisler.yok.gov.tr/ws/ozgecmisv1?wsdl';
//        $this->wsdl      = 'https://obs.atauni.edu.tr/PersonelPuanBilgileriServisi/PersonelSinavSorgulamaServisi.asmx?wsdl';
//        //$this->servis           = new SOAPClient($this->wsdl,['stream_context' => $context]);
//        $this->servis = new SoapClient($this->wsdl, array());
//        $auth = array(
//            'UserName'=>'PersonelAdmin',
//            'Password'=>'!2021PersonelSevices..!',
//        );
//        $header = new SoapHeader('http://tempuri.org/','AuthHeader',$auth,false);
//        $this->servis->__setSoapHeaders($header);

    }

    function getirYabanciDilPuanlari($tc)
    {
        $xml_data = '
        <soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:tem="http://tempuri.org/">
           <soap:Header>
              <tem:AuthHeader>
                 <!--Optional:-->
                 <tem:Username>PersonelAdmin</tem:Username>
                 <!--Optional:-->
                 <tem:Password>!2021PersonelSevices..!</tem:Password>
              </tem:AuthHeader>
           </soap:Header>
           <soap:Body>
              <tem:GetSon5YilDilPuanlari>
                 <!--Optional:-->
                 <tem:TCNo>'.$tc.'</tem:TCNo>
              </tem:GetSon5YilDilPuanlari>
           </soap:Body>
        </soap:Envelope>
        ';
        $headers = array(
            'Content-Type: text/xml;charset=UTF-8',
            "Content-length: ".strlen($xml_data),
        );

        $url = 'https://obs.atauni.edu.tr/PersonelPuanBilgileriServisi/PersonelSinavSorgulamaServisi.asmx?wsdl';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_data);

        $reply = curl_exec($ch);
        error_reporting(E_ALL);
//        return XMLtoArray($reply);
        return json_decode(XMLtoArray($reply)['SOAP:ENVELOPE']['SOAP:BODY']['GETSON5YILDILPUANLARIRESPONSE']['GETSON5YILDILPUANLARIRESULT']);
    }

    function getirAlesPuanlari($tc)
    {
        $xml_data = '
        <soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tem="http://tempuri.org/">
           <soapenv:Header>
              <tem:AuthHeader>
                 <!--Optional:-->
                 <tem:Username>PersonelAdmin</tem:Username>
                 <!--Optional:-->
                 <tem:Password>!2021PersonelSevices..!</tem:Password>
              </tem:AuthHeader>
           </soapenv:Header>
           <soapenv:Body>
              <tem:GetSon5YilAlesPuanlari>
                 <!--Optional:-->
                 <tem:TCNo>'.$tc.'</tem:TCNo>
              </tem:GetSon5YilAlesPuanlari>
           </soapenv:Body>
        </soapenv:Envelope>
        ';
        $headers = array(
            'Content-Type: text/xml;charset=UTF-8',
            "Content-length: ".strlen($xml_data),
        );

        $url = 'https://obs.atauni.edu.tr/PersonelPuanBilgileriServisi/PersonelSinavSorgulamaServisi.asmx?wsdl';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_data);

        $reply = curl_exec($ch);
        error_reporting(E_ALL);
//        return XMLtoArray($reply);
        return json_decode(XMLtoArray($reply)['SOAP:ENVELOPE']['SOAP:BODY']['GETSON5YILALESPUANLARIRESPONSE']['GETSON5YILALESPUANLARIRESULT']);
    }

}

 function XMLtoArray($XML)
        {
            $xml_parser = xml_parser_create();
            xml_parse_into_struct($xml_parser, $XML, $vals);
            xml_parser_free($xml_parser);
            // wyznaczamy tablice z powtarzajacymi sie tagami na tym samym poziomie
            $_tmp='';
            foreach ($vals as $xml_elem) {
                $x_tag=$xml_elem['tag'];
                $x_level=$xml_elem['level'];
                $x_type=$xml_elem['type'];
                if ($x_level!=1 && $x_type == 'close') {
                    if (isset($multi_key[$x_tag][$x_level]))
                        $multi_key[$x_tag][$x_level]=1;
                    else
                        $multi_key[$x_tag][$x_level]=0;
                }
                if ($x_level!=1 && $x_type == 'complete') {
                    if ($_tmp==$x_tag)
                        $multi_key[$x_tag][$x_level]=1;
                    $_tmp=$x_tag;
                }
            }
            // jedziemy po tablicy
            foreach ($vals as $xml_elem) {
                $x_tag=$xml_elem['tag'];
                $x_level=$xml_elem['level'];
                $x_type=$xml_elem['type'];
                if ($x_type == 'open')
                    $level[$x_level] = $x_tag;
                $start_level = 1;
                $php_stmt = '$xml_array';
                if ($x_type=='close' && $x_level!=1)
                    $multi_key[$x_tag][$x_level]++;
                while ($start_level < $x_level) {
                    $php_stmt .= '[$level['.$start_level.']]';
                    if (isset($multi_key[$level[$start_level]][$start_level]) && $multi_key[$level[$start_level]][$start_level])
                        $php_stmt .= '['.($multi_key[$level[$start_level]][$start_level]-1).']';
                    $start_level++;
                }
                $add='';
                if (isset($multi_key[$x_tag][$x_level]) && $multi_key[$x_tag][$x_level] && ($x_type=='open' || $x_type=='complete')) {
                    if (!isset($multi_key2[$x_tag][$x_level]))
                        $multi_key2[$x_tag][$x_level]=0;
                    else
                        $multi_key2[$x_tag][$x_level]++;
                    $add='['.$multi_key2[$x_tag][$x_level].']';
                }
                if (isset($xml_elem['value']) && trim($xml_elem['value'])!='' && !array_key_exists('attributes', $xml_elem)) {
                    if ($x_type == 'open')
                        $php_stmt_main=$php_stmt.'[$x_type]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
                    else
                        $php_stmt_main=$php_stmt.'[$x_tag]'.$add.' = $xml_elem[\'value\'];';
                    eval($php_stmt_main);
                }
                if (array_key_exists('attributes', $xml_elem)) {
                    if (isset($xml_elem['value'])) {
                        $php_stmt_main=$php_stmt.'[$x_tag]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
                        eval($php_stmt_main);
                    }
                    foreach ($xml_elem['attributes'] as $key=>$value) {
                        $php_stmt_att=$php_stmt.'[$x_tag]'.$add.'[$key] = $value;';
                        eval($php_stmt_att);
                    }
                }
            }
            return $xml_array;
        }


?>
