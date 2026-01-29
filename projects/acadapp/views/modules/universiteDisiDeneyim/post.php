<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllNonAcademicExperiencesFromDB':
        $allData = $yoksis->getirUnvanDisiDeneyimler($_SESSION['uTCNo']);

        $allData = $db->from('tNonAcademicExperience')
            ->where('naeUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){

            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['naeId'])."\", \"".$data['naeCompanyName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['naeCompanyName'],
                $data['naeMission'],
                $data['naeDetails'],
                $data['naeStartYear'],
                $data['naeEndYear'],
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

    case 'getAllNonAcademicExperiencesFromWebService':

        $allData = $yoksis->getirUnvanDisiDeneyimler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tNonAcademicExperience')
                              ->where('naeYokId',$data['deneyim_id'])
                              ->where('naeUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tNonAcademicExperience')
                                ->set([
                                    'naeUserId'         => $_SESSION['uId'],
                                    'naeYokId'          => $data['deneyim_id'],
                                    'naeCompanyName'    => $data['deneyim_kurum'],
                                    'naeMission'        => $data['deneyim_gorev'],
                                    'naeDetails'        => $data['deneyim_detay'],
                                    'naeStartYear'      => $data['deneyim_byil'],
                                    'naeEndYear'        => $data['deneyim_syil'],
                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm üniversite dışı deneyimler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane üniversite dışı deneyim sisteme eklendi.',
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

        $delete = $db->delete('tNonAcademicExperience')
                     ->where('naeId',$recordId)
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