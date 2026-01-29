<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllResearchAndCertificateFromDB':
        $allData = $db->from('tResearhAndCertificate')
                        ->where('rcUserId', $_SESSION['uId'])
                        ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['rcYokId'])."\", \"".trim($data['rcName'])."\", \"".$data['rcFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['rcYokId'])."\", \"".$data['rcName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['rcName'],
                $data['rcType'],
                $data['rcContent'],
                $data['rcPlace'],
                $data['rcStartDate'],
                $data['rcEndDate'],
                $data['rcPersonCount'],
                $buttons
            );
            $i++;
        }

        $return = array(
            'type' => 'success',
            'title' => 'Başarılı',
            'info' => $returnData,
        );
        break;

    case 'getAllResearchAndCertificateFromWebService':
        $allData = $yoksis->getirArastirmaSertifikalar($_SESSION["uTCNo"]);

        if($allData){
        $i = 0;
        foreach ($allData as $data){
            $control = $db->from('tResearhAndCertificate')
                ->where('rcYokId',$data['sertifika_id'])
                ->where('rcUserId',$_SESSION['uId'])
                ->first();

            if(!$control){
                $insert = $db->insert('tResearhAndCertificate')
                    ->set([
                        'rcUserId' => $_SESSION['uId'],
                        'rcYokId' => $data['sertifika_id'],
                        'rcType' => $data['sertifika_tur'],
                        'rcName' => $data['sertifika_ad'],
                        'rcContent' => $data['sertifika_detay'],
                        'rcPlace' => $data['sertifika_yer'],
                        'rcScope' => $data['sertifika_kapsam'],
                        'rcStartDate' => $data['sertifika_btarih'],
                        'rcEndDate' => $data['sertifika_starih'],
                        'rcUserTitle' => $data['sertifika_unvan'],
                        'rcInstution' => $data['sertifika_kurum'],
                        'rcPersonCount' => $data['sertifika_kisi_say'],
                        'rcCountryCity' => $data['sertifika_ulke_sehir'],
                    ]);

                if($insert)
                    $i++;
            }
        }

        if($i == 0){
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat',
                'info' => 'Tüm araştırma / sertifikalarınız zaten sistemde mevcut.',
            );
        }else{
            $return = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => $i.' tane araştırma / sertifikanız başarıyla sisteme eklendi.',
            );
        }

        }else{
            $return = array(
                'type' => 'warning',
                'title' => 'Veri Bulunamadı',
                'info' => 'YÖKSİS servisinde tarafınıza ait veri bulunamadı',
            );
        }
        break;

    case 'deleteRecord':
        $recordId = decrypt($_POST['recordId']);

        $delete = $db->delete('tResearhAndCertificate')
            ->where('rcYokId',$recordId)
            ->done();

        if($delete){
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
            );
        }

        break;

    case 'updateFile':
        $recordId = decrypt($_POST['recordId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/certificateFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tResearhAndCertificate')
                    ->where('rcYokId',$recordId)
                    ->set([
                        'rcFile' => $file
                    ]);

                if($update){
                    if(file_exists($path.$pastFile))
                        unlink($path.$pastFile);

                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                        'fileName' => $file,
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }

        break;

    case 'deleteFile':
        $recordId = decrypt($_POST['recordId']);
        $recordFile = $_POST['recordFile'];
        $path = ROOT_PATH.'/files/certificateFiles/';

        $update = $db->update('tResearhAndCertificate')
            ->where('rcYokId',$recordId)
            ->set([
                'rcFile' => ''
            ]);

        if($update){
            if(file_exists($path.$recordFile))
                unlink($path.$recordFile);

            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Dosya başarıyla silindi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Dosya silinemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;
}

echo json_encode($return);