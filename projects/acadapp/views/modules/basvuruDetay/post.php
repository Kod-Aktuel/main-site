<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {
    case 'deleteApplicationItemFromApplication':

        if(decrypt($_POST['uafUserId']) == $_SESSION['uId']){
            $delete = $db->delete('tUserApplicationItems')
                ->where('uaiId',decrypt($_POST['applicationItemId']))
                ->done();

            if($delete){
                $return = array(
                    'type' => 'success',
                    'title' => 'İşlem Başarılı',
                    'info' => 'Seçtiğiniz kriter, başvurunuzdan silindi',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Seçtiğiniz kriter silinemedi!',
                );
            }
        }else{
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat!',
                'info' => 'Başvuru formunda yer alan içeriği sadece başvuru sahibi silebilir!',
            );
        }

        break;

    case 'submitApplication':
        $update = $db->update('tUserApplications')
                     ->where('uaId',decrypt($_POST['applicationId']))
                     ->set([
                         'uaConfirmStatus' => 2
                     ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Başvurunuz tamamlandı ve kriter komisyonuna gönderildi. Yönlendiriliyorsunuz...',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Başvurunuz tamamlanamadı, lütfen daha sonra tekrar deneyiniz!',
            );
        }
        break;
}

echo json_encode($return);