<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'updateFile':
        $applicationId = decrypt($_POST['applicationId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/criteriaCommissionerFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $isFileUploaded = $db->from('tCriteriaCommissionerFiles')
                    ->where('ccfAplicationId',$applicationId)
                    ->where('ccfCommissionerId',$_SESSION['uId'])
                    ->first();

                if($isFileUploaded){
                    $update = $db->update('tCriteriaCommissionerFiles')
                        ->where('ccfAplicationId',$applicationId)
                        ->where('ccfCommissionerId',$_SESSION['uId'])
                        ->set([
                            'ccfFiles' => $file
                        ]);

                    if($update){
                        if(file_exists($path.$pastFile))
                            unlink($path.$pastFile);

                        $return = array(
                            'type' => 'success',
                            'title' => 'Başarılı',
                            'info' => 'Rapor başarıyla yüklendi.',
                            'fileName' => $file,
                        );
                    }else{
                        $return = array(
                            'type' => 'error',
                            'title' => 'İşlem Başarısız',
                            'info' => 'Rapor yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                        );
                    }
                }else{
                    $insert = $db->insert('tCriteriaCommissionerFiles')
                        ->set([
                            'ccfCommissionerId' => $_SESSION['uId'],
                            'ccfAplicationId' => $applicationId,
                            'ccfFiles' => $file,
                        ]);

                    if($insert){
                        $return = array(
                            'type' => 'success',
                            'title' => 'Başarılı',
                            'info' => 'Rapor başarıyla yüklendi.',
                            'fileName' => $file,
                        );
                    }else{
                        $return = array(
                            'type' => 'error',
                            'title' => 'İşlem Başarısız',
                            'info' => 'Rapor yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                        );
                    }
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
        $applicationId = decrypt($_POST['applicationId']);
        $fileName = $_POST['fileName'];
        $path = ROOT_PATH.'/files/criteriaCommissionerFiles/';

        $update = $db->update('tCriteriaCommissionerFiles')
            ->where('ccfAplicationId',$applicationId)
            ->set([
                'ccfFiles' => ''
            ]);

        if($update){
            if(file_exists($path.$fileName))
                unlink($path.$fileName);

            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Rapor başarıyla silindi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Rapor silinemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;
}

echo json_encode($return);