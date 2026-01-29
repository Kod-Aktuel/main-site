<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllRefereeingsFromDB':
        $allData = $db->from('tRefereeings')
            ->where('rUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){

            if($data['rSource'] == 'YÖKSİS'){
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['rId'])."\", \"".$data['rPublishPlace']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }else{
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['rId'])."\", \"".$data['rFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <button class='dropdown-item' onclick='openMdlUpdateRefereeing(\"".encrypt($data['rId'])."\", \"".$data['rPublishPlace']."\", this)'> <i class='fa fa-pencil'></i> Düzenle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['rId'])."\", \"".$data['rPublishPlace']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }

            $returnData[] = array(
                $i,
                $data['rPublishPlace'],
                $data['rField'],
                $data['rType'],
                $data['rScope'],
                $data['rLanguage'],
                $data['rIndex'],
                $data['rSource'],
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

    case 'getAllRefereeingsFromWebService':

        $allData = $yoksis->getirHakemlikler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tRefereeings')
                              ->where('rYokId',$data['hakemlik_id'])
                              ->where('rUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tRefereeings')
                                ->set([
                                    'rUserId'       => $_SESSION['uId'],
                                    'rScope'        => $data['hakemlik_kapsam'],
                                    'rType'         => $data['hakemlik_tur'],
                                    'rCount'        => $data['hakemlik_sayi'],
                                    'rLanguage'     => $data['hakemlik_yayin_dil'],
                                    'rIndex'        => $data['hakemlik_endeks'],
                                    'rPublishPlace' => $data['hakemlik_yayin_ev'],
                                    'rField'        => $data['hakemlik_alan'],
                                    'rYokId'        => $data['hakemlik_id'],
                                    'rSource'       => 'YÖKSİS',

                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm hakemlikler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane hakemlik başarıyla sisteme eklendi.',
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

    case 'addManualRefereeing':
        if($_POST['rId']){
            $rId = decrypt($_POST['rId']);
            $update = $db->update('tRefereeings')
                         ->where('rId',$_POST['rId'])
                         ->set([
                             'rScope' => $_POST['rScope'],
                             'rType' => $_POST['rType'],
                             'rCount' => $_POST['rCount'],
                             'rLanguage' => $_POST['rLanguage'],
                             'rIndex' => $_POST['rIndex'],
                             'rPublishPlace' => $_POST['rPublishPlace'],
                             'rField' => $_POST['rField'],
                         ]);

            if($update){
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Bilgiler başarıyla güncellendi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Veritabanı hatası oluştu, bilgiler kaydedilemedi. Lütfen daha sonra tekrar deneyiniz.',
                );
            }
        }else{
            $insert = $db->insert('tRefereeings')
                         ->set([
                            'rUserId' => $_SESSION['uId'],
                            'rScope' => $_POST['rScope'],
                            'rType' => $_POST['rType'],
                            'rCount' => $_POST['rCount'],
                            'rLanguage' => $_POST['rLanguage'],
                            'rIndex' => $_POST['rIndex'],
                            'rPublishPlace' => $_POST['rPublishPlace'],
                            'rField' => $_POST['rField'],
                            'rSource' => 'Manuel',
                         ]);

            if($insert){
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Bilgiler başarıyla kaydedildi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Veritabanı hatası oluştu, bilgiler kaydedilemedi. Lütfen daha sonra tekrar deneyiniz.',
                );
            }
        }
        break;

    case 'getRefereeingInfos':

        $rId = decrypt($_POST['rId']);
        $refereeingInfo = $db->from('tRefereeings')->where('rId',$rId)->first();

        $return = array(
            'type' => 'success',
            'rScope' => $refereeingInfo['rScope'],
            'rType' => $refereeingInfo['rType'],
            'rLanguage' => $refereeingInfo['rLanguage'],
            'rCount' => $refereeingInfo['rCount'],
            'rIndex' => $refereeingInfo['rIndex'],
            'rPublishPlace' => $refereeingInfo['rPublishPlace'],
            'rField' => $refereeingInfo['rField'],
        );
        break;

    case 'deleteRecord':
        $recordId = decrypt($_POST['recordId']);

        $delete = $db->delete('tRefereeings')
                     ->where('rId',$recordId)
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
        $rId = decrypt($_POST['rId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/refereeingFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tRefereeings')
                    ->where('rId',$rId)
                    ->set([
                        'rFile' => $file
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
        $rId = decrypt($_POST['rId']);
        $fileName = $_POST['fileName'];
        $path = ROOT_PATH.'/files/refereeingFiles/';

        $update = $db->update('tRefereeings')
            ->where('rId',$rId)
            ->set([
                'rFile' => ''
            ]);

        if($update){
            if(file_exists($path.$fileName))
                unlink($path.$fileName);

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