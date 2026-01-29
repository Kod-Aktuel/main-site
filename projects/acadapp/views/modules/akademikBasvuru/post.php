<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'deleteApplicationForm':
        $uafId = decrypt($_POST['uafId']);

        $deleteApplicationForm = $db->delete('tUserApplicationForms')
            ->where('uafId',$uafId)
            ->where('uafUserId',$_SESSION['uId'])
            ->done();

        if($deleteApplicationForm){

            $deleteApplicationFormItems = $db->delete('tUserApplicationItems')
                ->where('uaiApplicationFormId',$uafId)
                ->done();

            if($deleteApplicationFormItems){
                $return = array(
                    'type' => 'success',
                    'title' => 'İşlem Başarılı',
                    'info' => 'Kayıt başarıyla silindi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Kayıt silinemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'tUserApplicationItems tablosundan veri silinemedi',
                );
            }
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Kayıt silinemedi, lütfen daha sonra tekrar deneyiniz.',
                'message' => 'tUserApplicationForms tablosundan veri silinemedi',
            );
        }

        break;
}

echo json_encode($return);