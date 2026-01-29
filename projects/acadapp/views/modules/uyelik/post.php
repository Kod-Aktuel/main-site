<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllMembershipFromDB':
        $allData = $db->from('tMembership')
            ->where('mUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['mYokId'])."\", \"".trim($data['mInstutionName'])."\", \"".$data['mFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['mYokId'])."\", \"".$data['mInstutionName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['mInstutionName'],
                $data['mMembershipStatus'],
                $data['mInstutionType'],
                $data['mStartYear'],
                $data['mEndYear'],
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

    case 'getAllMembershipFromWebService':
        $allData = $yoksis->getirUyelikler($_SESSION["uTCNo"]);

        if($allData){
        $i = 0;
        foreach ($allData as $data){
            $control = $db->from('tMembership')
                ->where('mYokId',$data['uyelik_id'])
                ->where('mUserId',$_SESSION['uId'])
                ->first();

            if(!$control){
                $insert = $db->insert('tMembership')
                    ->set([
                        'mUserId' => $_SESSION['uId'],
                        'mYokId' => $data['uyelik_id'],
                        'mInstutionName' => $data['uyelik_kurum'],
                        'mStartYear' => $data['uyelik_byil'],
                        'mEndYear' => $data['uyelik_syil'],
                        'mMembershipStatus' => $data['uyelik_pozisyon'],
                        'mInstutionType' => $data['kurulus_turu'],
                    ]);

                if($insert)
                    $i++;
            }
        }

        if($i == 0){
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat',
                'info' => 'Tüm üyelikleriniz zaten sistemde mevcut.',
            );
        }else{
            $return = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => $i.' tane üyeliğiniz başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tMembership')
            ->where('mYokId',$recordId)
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
        $path = ROOT_PATH.'/files/membershipFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tMembership')
                    ->where('mYokId',$recordId)
                    ->set([
                        'mFile' => $file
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
        $path = ROOT_PATH.'/files/membershipFiles/';

        $update = $db->update('tMembership')
            ->where('mYokId',$recordId)
            ->set([
                'mFile' => ''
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