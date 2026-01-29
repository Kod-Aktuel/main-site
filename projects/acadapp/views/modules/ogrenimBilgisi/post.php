<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllEducationInfoFromDB':
        $allData = $db->from('tEducationInfos')
            ->where('eiUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['eiEducationYokId'])."\", \"".$data['eiDegree']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['eiDegree'],
                $data['eiUniversity'],
                $data['eiFaculty'],
                $data['eiProgram'],
                $data['eiABD'],
                $data['eiThesis'],
                $data['eiStartYear'].'-'.$data['eiEndYear'],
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

    case 'getAllEducationInfoFromWebService':
        $allData = $yoksis->getirOgrenimBilgiler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tEducationInfos')
                    ->where('eiEducationYokId',$data['ogrenim_id'])
                    ->first();

                if(!$control){
                    $insert = $db->insert('tEducationInfos')
                        ->set([
                            'eiUserId' => $_SESSION['uId'],
                            'eiEducationYokId' => $data['ogrenim_id'],
                            'eiDegree' => $data['ogrenim_seviye'],
                            'eiUniversity' => $data['ogrenim_universite'],
                            'eiFaculty' => $data['ogrenim_fakulte'],
                            'eiProgram' => $data['ogrenim_bolum'],
                            'eiABD' => $data['ogrenim_abd'],
                            'eiThesis' => $data['ogrenim_tez'],
                            'eiStartYear' => $data['ogrenim_byil'],
                            'eiEndYear' => $data['ogrenim_syil'],
                        ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm öğrenim bilgileriniz zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane öğrenim bilginiz başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tEducationInfos')
            ->where('eiEducationYokId',$recordId)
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
}

echo json_encode($return);