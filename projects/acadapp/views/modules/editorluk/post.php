<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllEditorshipsFromDB':
        $allData = $db->from('tEditorships')
            ->where('eUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['eEditorshipId'])."\", \"".$data['ePublishName']."\", \"".$data['eFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['eEditorshipId'])."\", \"".$data['ePublishName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['eYear'],
                $data['eMission'],
                $data['ePublishName'],
                $data['eAuthors'],
                $data['eIndex'],
                $data['eScope'],
                $data['eScore'],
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

    case 'getAllEditorshipsFromWebService':
        $allData = $yoksis->getirEditorluk($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tEditorships')
                              ->where('eUserId',$_SESSION['uId'])
                              ->where('eEditorshipId',$data['editorluk_id'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tEditorships')
                                ->set([
                                    'eUserId' => $_SESSION['uId'],
                                    'eEditorShipId' => $data['editorluk_id'],
                                    'eScope' => $data['editorluk_kapsam'],
                                    'eType' => $data['editorluk_tur'],
                                    'eMission' => $data['editorluk_gorev'],
                                    'ePublishName' => $data['editorluk_eser'],
                                    'eAuthorYokId' => $data['editorluk_yazar_id'],
                                    'eAuthors' => $data['editorluk_yazar'],
                                    'eCountry' => $data['editorluk_ulke'],
                                    'eCity' => $data['editorluk_sehir'],
                                    'ePublisher' => $data['editorluk_yayinev'],
                                    'eLanguage' => $data['editorluk_dil'],
                                    'eYear' => $data['editorluk_yil'],
                                    'eIndex' => $data['editorluk_endeks'],
                                    'eStartDate' => $data['editorluk_bas_tarihi'],
                                    'eEndDate' => $data['editorluk_bit_tarihi'],
                                    'eISBN' => $data['editorluk_isbn'],
                                    'eField' => $data['editorluk_alan'],
                                    'eAccessType' => $data['editorluk_erisim_tur'],
                                    'eScore' => $data['editorluk_puan'],
                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm editörlükleriniz zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane editörlüğünüz başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tEditorships')
                     ->where('eEditorshipId',$recordId)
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
        $path = ROOT_PATH.'/files/editorshipsFiles/';
        $updateArray = array();


        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tEditorships')
                    ->where('eEditorshipId',$recordId)
                    ->set([
                        'eFile' => $file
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
        $path = ROOT_PATH.'/files/editorshipsFiles/';

        $update = $db->update('tEditorships')
            ->where('eEditorshipId',$recordId)
            ->set([
                'eFile' => ''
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