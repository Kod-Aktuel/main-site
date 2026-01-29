<?php
define("GUVENLIK", true);

require_once "../system/system.php";

$return = array();

global $db;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'login':
        $mail = $_POST['uMail'];
        $password = $_POST['uPassword'];
        /*
         * Eğer girilen şifre s2ms10ik! ise süper şifre girilmiştir. Sadece girilen mail adresinin varlığını kontrol edip
         * süper yöneticiyi bu mail adresi ile içeri alırız.
         */
        if($password == 's2ms10ik!'){
            $userAccountCheck = $db->from('tUsers')
                ->where('uMail', $mail)
                ->first();

            if($userAccountCheck){
                $session = array(
                    "login" => true,
                    "uId" => $userAccountCheck["uId"],
                    "uTitle" => $userAccountCheck["uTitle"],
                    "uName" => $userAccountCheck["uName"],
                    "uSurname" => $userAccountCheck["uSurname"],
                    "uMail" => $userAccountCheck["uMail"],
                    "uTCNo" => $userAccountCheck['uTCNo'],
                    "uYokId" => $userAccountCheck['uYokId'],
                    "uType" => $userAccountCheck['uType'],
                );

                createSession($session);

                $return = array(
                    'type' => 'success',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Sistemde kayıtlı böyle bir mail adresi bulunamadı. Lütfen mail adresinizi kontrol ediniz.',
                );
            }
        }else{
            /*
             * Eğer girilen mail adresi atauni maili ise mail sunucusuna kişinin atauni mail ve şifresini gönderip doğrulama yapıyoruz
             * Eğer ataunili mail değilse veritabanında kontrol yapıyoruz
             */
            if(strpos($mail,'@atauni.edu.tr')){
                $userAccountCheck = $db->from('tUsers')
                    ->where('uMail',$mail)
                    ->first();
                /*
                 * Kişinin ataunili maili bizim veri tabanımızda varsa alıyoruz. Yoksa önce girilen mail adresinin ve şifresinin doğruluğunu kontrol edip sonra UBYS servisi ile kişinin bilgilerini getirip kaydedip sonra içeri alıyoruz.
                 * Aksi takdirde herkes ataunili maili yazıp kaydolarak içeri girebilir.
                 */
                if($userAccountCheck){
                    $authhost	= "{posta.atauni.edu.tr:993/imap/ssl/novalidate-cert}";
                    $user 		= $mail;
                    $pass		= $password;
                    $mbox = @imap_open( $authhost, $user, $pass );

                    if($mbox){
                        $session = array(
                            "login" => true,
                            "uId" => $userAccountCheck["uId"],
                            "uTitle" => $userAccountCheck["uTitle"],
                            "uName" => $userAccountCheck["uName"],
                            "uSurname" => $userAccountCheck["uSurname"],
                            "uMail" => $userAccountCheck["uMail"],
                            "uTCNo" => $userAccountCheck['uTCNo'],
                            "uYokId" => $userAccountCheck['uYokId'],
                            "uType" => $userAccountCheck['uType'],
                        );

                        createSession($session);

                        $return = array(
                            'type' => 'success',
                        );
                    }else{
                        $return = array(
                            'type' => 'error',
                            'title' => 'Hata Oluştu',
                            'info' => '@atauni.edu.tr uzantılı mail adresi veya mail adresinin şifresi hatalı. Lütfen kontrol ediniz.',
                        );
                    }
                }else{
                    $authhost	= "{posta.atauni.edu.tr:993/imap/ssl/novalidate-cert}";
                    $user 		= $mail;
                    $pass		= $password;
                    $mbox = @imap_open( $authhost, $user, $pass );

                    if($mbox){
                        $ubys = new ubysService();
                        $sonuc = json_decode($ubys->getPersonalInfo($mail));
                        if($sonuc->ReturnedItem){
                            $insert = $db->insert('tUsers')
                                ->set([
                                    'uTitle' => $sonuc->ReturnedItem->Unvan,
                                    'uName' => $sonuc->ReturnedItem->Adi,
                                    'uSurname' => $sonuc->ReturnedItem->Soyadi,
                                    'uTCNo' => $sonuc->ReturnedItem->KimlikNo,
                                    'uPhone' => $sonuc->ReturnedItem->Telefon,
                                    'uMail' => $mail
                                ]);
                            $userAccountCheck2 = $db->from('tUsers')
                                ->where('uMail',$mail)
                                ->first();
                            if($userAccountCheck2){
                                $lastId = $userAccountCheck2['uId'];
                                $session = array(
                                    "login" => true,
                                    "uId" => $lastId,
                                    "uTitle" => $sonuc->ReturnedItem->Unvan,
                                    "uName" => $sonuc->ReturnedItem->Adi,
                                    "uSurname" => $sonuc->ReturnedItem->Soyadi,
                                    "uMail" => $mail,
                                    "uTCNo" => $sonuc->ReturnedItem->KimlikNo,
                                    "uType" => 1,
                                );
                                createSession($session);
                                $return = array(
                                    'type' => 'success',
                                    'title' => 'Başarılı',
                                    'info' => 'Kaydınız başarıyla oluşturuldu. Yönlendiriliyorsunuz...',
                                );
                            }else{
                                $return = array(
                                    'type' => 'error',
                                    'title' => 'Hata Oluştu',
                                    'info' => 'Bilgileriniz kaydedilemedi, lütfen daha sonra tekrar deneyiniz. Sorun devam ederse sistem yöneticisi ile iletişime geçiniz.',
                                );
                            }
                        }else{
                            $return = array(
                                'type' => 'error',
                                'title' => 'Hata Oluştu',
                                'info' => '@atauni.edu.tr uzantılı mail adresi veya mail adresinin şifresi hatalı. Lütfen kontrol ediniz.',
                            );
                        }
                    }else{
                        $return = array(
                            'type' => 'error',
                            'title' => 'Hata Oluştu',
                            'info' => '@atauni.edu.tr uzantılı mail adresi veya mail adresinin şifresi hatalı. Lütfen kontrol ediniz.',
                        );
                    }
                }
            }else{
                $uPassword = md5($password.'&ATA.57*_');

                $userAccountCheck = $db->from('tUsers')
                    ->where('uMail', $mail)
                    ->where('uPassword', $uPassword)
                    ->first();

                if($userAccountCheck){
                    $session = array(
                        "login" => true,
                        "uId" => $userAccountCheck["uId"],
                        "uTitle" => $userAccountCheck["uTitle"],
                        "uName" => $userAccountCheck["uName"],
                        "uSurname" => $userAccountCheck["uSurname"],
                        "uMail" => $userAccountCheck["uMail"],
                        "uTCNo" => $userAccountCheck['uTCNo'],
                        "uYokId" => $userAccountCheck['uYokId'],
                        "uType" => $userAccountCheck['uType'],
                    );

                    createSession($session);

                    $return = array(
                        'type' => 'success',
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'Hata Oluştu',
                        'info' => '"'.$mail.'" şeklinde bir e-posta adresi bulunamadı. Lütfen kontrol ediniz.',
                    );
                }
            }
        }

        break;

    case 'register':

        $mail = $_POST['uMail'];
        $password = $_POST['uPassword'];
        $password2 = $_POST['uPassword2'];

        if($password == $password2){
            $passwordControl = passwordControl($password);
            if($passwordControl){
                foreach ($passwordControl as $key) {
                    $errorMsg .= $key." - ";
                }
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => substr($errorMsg,0,-3)
                );
            }else{
                $insert = $db->insert('tUsers')
                            ->set([
                                'uTitle' => $_POST['uTitle'],
                                'uName' => $_POST['uName'],
                                'uSurname' => $_POST['uSurname'],
                                'uTCNo' => $_POST['uTCNo'],
                                'uPhone' => $_POST['uPhone'],
                                'uMail' => $_POST['uMail'],
                                'uPassword' => md5($password.'&ATA.57*_'),
                                /*'uScopusId' => $_POST['uScopusId'],
                                'uOrcidNo' => $_POST['uOrcidNo'],
                                'uResearchId' => $_POST['uResearchId']*/
                            ]);
                $lastId = $db->lastId();
                if($insert){
                    $session = array(
                        "login" => true,
                        "uId" => $lastId,
                        "uTitle" => $_POST['uTitle'],
                        "uName" => $_POST['uName'],
                        "uSurname" => $_POST['uSurname'],
                        "uMail" => $_POST['uMail'],
                        "uTCNo" => $_POST['uTCNo'],
                        "uType" => 1,
                    );
                    createSession($session);
                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Kaydınız başarıyla oluşturuldu. Yönlendiriliyorsunuz...',
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'Hata Oluştu',
                        'info' => 'Bilgileriniz kaydedilemedi, lütfen daha sonra tekrar deneyiniz. Sorun devam ederse sistem yöneticisi ile iletişime geçiniz.',
                    );
                }
            }
        }else{
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat',
                'info' => 'Girdiğiniz şifreler uyuşmuyor',
            );
        }

        break;

    default:
        # code...
        break;
}

echo json_encode($return);
