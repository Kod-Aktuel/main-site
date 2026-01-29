<?php

    define("EPOSTA_USERNAME","cabir@kodaktuel.com");
    define("EPOSTA_PASS","ucgnhnlctdrdnfju");
//define("EPOSTA_USERNAME","labsis@kodaktuel.com");
//define("EPOSTA_PASS","ihqsmwacbmnhryqb");
define("EPOSTA_HOST","smtp.yandex.com.tr");
define("EPOSTA_TITLE","Kod Aktüel Profesyonel Yazılım Evi");
define("EPOSTA_PORT",465);

function encrypt ($data){
    $ivlen = openssl_cipher_iv_length('AES-128-CBC');
    $iv = openssl_random_pseudo_bytes($ivlen);
    $iv = '123';

    $cryptedText = openssl_encrypt($data, 'AES-128-CBC', '!Kod-2021.*akt.!*9',$options=0,$iv);

    return str_replace('/','akt0618',$cryptedText);
}

function decrypt ($data){
    $ivlen = openssl_cipher_iv_length('AES-128-CBC');
    $iv = openssl_random_pseudo_bytes($ivlen);
    $iv = '123';

    $transformedText = str_replace(' ','+',str_replace('akt0618','/',$data));

    return openssl_decrypt($transformedText, 'AES-128-CBC', '!Kod-2021.*akt.!*9',$options=0,$iv);
}

function eposta($adsoyad, $eposta, $konu){

    $mailSablonu = file_get_contents('mail2.html');
    $unsubscribeLink = 'https://kodaktuel.com/mailGonder/unsubscribe.php?mail='.encrypt($eposta);
    $mailSablonu = str_replace('eposta_almak_istemiyorum',$unsubscribeLink,$mailSablonu);
    $mail = new PHPMailer();

    try {
        $mail->IsSMTP();
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Host = EPOSTA_HOST; //Sunucumuzun mail host adresi
        $mail->Port = EPOSTA_PORT; //Sunucumuzun mail port numarası
        $mail->Username = EPOSTA_USERNAME; //Alinin gönderdiği mesajı alacağımız mail adresi
        $mail->Password = EPOSTA_PASS; //Alinin gönderdiği mesajı alacağımız mailin şifresi
        $mail->SetFrom(EPOSTA_USERNAME, EPOSTA_TITLE);
        $mail->AddAddress($eposta, $adsoyad);
        // $mail->SetFrom($eposta, $adsoyad);
        // $mail->AddAddress(EPOSTA, 'KodAktuel');
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $konu;
        $mail->MsgHTML($mailSablonu);
        //$mail->Send();
        //return true;
        /**/
        if($mail->Send()) {
            // e-posta başarılı ile gönderildi
            return true;
        } else {
            // bir sorun var, sorunu ekrana bastıralım
            return $mail->ErrorInfo;
        }

    }catch (phpmailerException $e) {
        return $e->errorMessage(); //Pretty error messages from PHPMailer
    } catch (Exception $e) {
        return $e->getMessage(); //Boring error messages from anything else!
    }

}
