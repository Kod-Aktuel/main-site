<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllAdminExperiencesFromDB':
//        $allData = $yoksis->getirIdariGorevler($_SESSION['uTCNo']);

        $allData = $db->from('tAdminExperience')
            ->where('adeUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){

            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUpdateExperienceDates(\"".encrypt($data['adeId'])."\", \"".$data['adeJobName']."\", this)'> <i class='fa fa-pencil'></i> Tarih Bilgisini Düzenle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['adeId'])."\", \"".$data['adeJobName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['adeJobName'],
                $data['adeCountry'],
                $data['adeUniversityName'],
                $data['adeStartYear'],
                $data['adeEndYear'],
                $data['adeStartDate'],
                $data['adeEndDate'],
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

    case 'getAdminExperienceInfos':
        $adeId = decrypt($_POST['adeId']);

        $allData = $db->from('tAdminExperience')
            ->where('adeId', $adeId)
            ->first();

        $return = array(
            'type' => 'success',
            'adeStartDate' => $allData['adeStartDate'],
            'adeEndDate' => $allData['adeEndDate'],
        );
        break;

    case 'updateExperienceDates':
        $adeId = decrypt($_POST['adeId']);

        $update = $db->update('tAdminExperience')
                     ->where('adeId',$adeId)
                     ->set([
                        'adeStartDate' => $_POST['adeStartDate'],
                        'adeEndDate' => $_POST['adeEndDate']
                     ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Bilgiler başarıyla güncellendi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Bilgiler güncellenemedi, daha sonra tekrar deneyiniz.',
            );
        }

        break;

    case 'getAllAdminExperiencesFromWebService':

        $allData = $yoksis->getirIdariGorevler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tAdminExperience')
                              ->where('adeYokId',$data['idari_gorev_id'])
                              ->where('adeUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tAdminExperience')
                                ->set([
                                    'adeUserId'         => $_SESSION['uId'],
                                    'adeYokId'          => $data['idari_gorev_id'],
                                    'adeUniversityName' => $data['idari_gorev_kurulus'],
                                    'adeJobName'        => $data['idari_gorev_ad'],
                                    'adeCountry'        => $data['idari_gorev_ulke'],
                                    'adeStartYear'      => $data['idari_gorev_btarih'],
                                    'adeEndYear'        => $data['idari_gorev_starih'],
                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm idari görevler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane idari görev başarıyla sisteme eklendi.',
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
        $deleteConfirm = $_POST['deleteConfirm'];

        $check = $db->from('tUserApplicationItems')
            ->join('tUserApplicationForms','%s.uafId = %s.uaiApplicationFormId')
            ->join('tAcademicTitles','%s.atId = tUserApplicationForms.uafAcademicTitleId')
            ->join('tDepartmentArea','%s.daId = tUserApplicationForms.uafDepartmentAreaId')
            ->join('tAdminExperience','%s.adeId = tUserApplicationItems.uaiRelationRecordId')
            ->where('uaiRelationRecordTableName','tAdminExperience')
            ->where('uaiRelationRecordId',$recordId)
            ->where('uafUserId',$_SESSION['uId'])
            ->first();

        if($check){

            if($deleteConfirm == 'true'){
                $delete = $db->delete('tAdminExperience')
                    ->where('adeId',$recordId)
                    ->done();

                if($delete){
                    $deleteApplicationFormItem = $db->delete('tUserApplicationItems')
                        ->where('uaiRelationRecordTableName','tAdminExperience')
                        ->where('uaiRelationRecordId',$recordId)
                        ->done();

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
            }else{
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Silmeye çalıştığınız bu kayıt, '.$check['daName'].' alanında '.$check['atName'].' kadro tipinde '.tarihDonusturDBdenHTMLye($check['uafCreateDate']).' tarihinde oluşturduğunuz başvuru formunda kullanılmaktadır. Eğer silerseniz, ilgili kayıt başvuru formunuzdan da silinecektir. Yine de silmek istiyor musunuz?',
                );
            }
        }else{
            $delete = $db->delete('tAdminExperience')
                ->where('adeId',$recordId)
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
        }

        /*
        $recordId = decrypt($_POST['recordId']);

        $delete = $db->delete('tAdminExperience')
                     ->where('adeId',$recordId)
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
        */

        break;
}

echo json_encode($return);