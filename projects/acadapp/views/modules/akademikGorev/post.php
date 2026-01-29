<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllAcademicExperiencesFromDB':
        $allData = $db->from('tAcademicExperience')
            ->where('aeUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){
            $dataUnits = '';
            if($data['aeUniversity'])
            {
                $dataUnits = $data['aeUniversity'];
            }
            if($data['aeUnit'])
            {
                $dataUnits = $dataUnits." / ".$data['aeUnit'];
            }
            if($data['aeDepartment'])
            {
                $dataUnits = $dataUnits." / ".$data['aeDepartment'];
            }
            if($data['aeArea'])
            {
                $dataUnits = $dataUnits." / ".$data['aeArea'];
            }
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['aeId'])."\", \"".$dataUnits."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['aeTitle'],
                $dataUnits,
                $data['aeStartYear'],
                $data['aeEndYear'],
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

    case 'getAllAcademicExperiencesFromWebService':
        $allData = $yoksis->getirAkademikGorevler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tAcademicExperience')
                              ->where('aeYokId',$data['gorev_id'])
                              ->where('aeUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tAcademicExperience')
                                ->set([
                                    'aeUserId'      => $_SESSION['uId'],
                                    'aeYokId'       => $data['gorev_id'],
                                    'aeUniversity'  => $data['gorev_universite'],
                                    'aeUnit'        => $data['gorev_fakulte'],
                                    'aeDepartment'  => $data['gorev_bolum'],
                                    'aeArea'        => $data['gorev_alan'],
                                    'aeTitle'       => $data['gorev_unvan'],
                                    'aeCountry'     => $data['gorev_ulke'],
                                    'aeStartYear'   => $data['gorev_byil'],
                                    'aeEndYear'     => $data['gorev_syil'],

                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm akademik görevler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane akademik görev başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tAcademicExperience')
                     ->where('aeId',$recordId)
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