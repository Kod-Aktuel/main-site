<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllArtisticActivityFromDB':
        $allData = $db->from('tArtisticActivity')
                        ->where('aaUserId', $_SESSION['uId'])
                        ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['aaYokId'])."\", \"".trim($data['aaActivityName'])."\", \"".$data['aaFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['aaYokId'])."\", \"".$data['aaActivityName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['aaActivityName'],
                $data['aaScope'],
                $data['aaMainType'],
                $data['aaActivityPlace'],
                $data['aaActivityStartDate'],
                $data['aaActivityEndDate'],
                $data['aaUniversityName'],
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

    case 'getAllArtisticActivityFromWebService':
        $allData = $yoksis->getirSanatsalFaalietler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tArtisticActivity')
                                ->where('aaYokId',$data['faal_id'])
                                ->where('aaUserId',$_SESSION['uId'])
                                ->first();

                if(!$control){
                    $insert = $db->insert('tArtisticActivity')
                        ->set([
                            'aaUserId' => $_SESSION['uId'],
                            'aaYokId' => $data['faal_id'],
                            'aaMainType' => $data['faal_ana_tur'],
                            'aaScope' => $data['faal_kapsam'],
                            'aaTypeName' => $data['faal_tip'],
                            'aaActivityName' => $data['faal_etkinlik'],
                            'aaActivityPlace' => $data['faal_etklinlik_yeri'],
                            'aaActivityEndDate' => $data['faal_bit_tarihi'],
                            'aaActivityCountry' => $data['faal_ulke'],
                            'aaActivityLang' => $data['faal_dil'],
                            'aaPersonCount' => $data['faal_kisi_sayisi'],
                            'aaPersonQueue' => $data['faal_kisi_sirasi'],
                            'aaActivityStartDate' => $data['faal_bas_tarihi'],
                            'aaActivityTime' => $data['faal_sure'],
                            'aaUniversityName' => $data['faal_kurum_adi'],
                            'aaActivityTypeName' => $data['faal_etkinlik_turu'],
                        ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm sanatsal faaliyetleriniz zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane sanatsal faaliyetiniz başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tArtisticActivity')
                    ->where('aaYokId',$recordId)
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
        $path = ROOT_PATH.'/files/artisticFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tArtisticActivity')
                    ->where('aaYokId',$recordId)
                    ->set([
                        'aaFile' => $file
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
        $path = ROOT_PATH.'/files/artisticFiles/';

        $update = $db->update('tArtisticActivity')
            ->where('aaYokId',$recordId)
            ->set([
                'aaFile' => ''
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