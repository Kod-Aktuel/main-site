<?php

class ubysService{

    private $mail;
    private $Username;
    private $Password;
    private $wsdl;
    private $servis;

    public function __construct(){
        $this->Username = 'portaluser';
        $this->Password = '54ab2524';
        $this->wsdl = 'http://172.16.6.60:92/JsonServices/HRM.svc?wsdl';
        $this->servis = new SoapClient($this->wsdl, array());
    }

    private function parameter($mail){
        $this->mail = $mail;
        return array
            (
                "jsonAuthentication" =>
                    array
                    (
                        "Username"      => $this->Username,
                        "Password"      => $this->Password,
                    ),
                "mail" => $this->mail
            );
    }

    public function getPersonalInfo($mail){
        return $this->servis->PersonelBilgisiGetirV2($this->parameter($mail))->PersonelBilgisiGetirV2Result;
    }
}