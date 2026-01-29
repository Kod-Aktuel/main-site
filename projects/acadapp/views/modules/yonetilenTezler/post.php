<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllManagedThesisFromDB':
        $allData = $db->from('tManagedThesis')
                    ->where('mtUserId', $_SESSION['uId'])
                    ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['mtThesisYokId'])."\", \"".$data['mtThesisName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['mtType'],
                $data['mtThesisName'],
                $data['mtAuthor'],
                $data['mtUniversity'],
                $data['mtInstitute'],
                $data['mtABD'],
                $data['mtStatus'],
                $data['mtThesisYear'],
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

    case 'getAllManagedThesisFromWebService':
        $allData = $yoksis->getirTezDanismanliklar($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tManagedThesis')
                    ->where('mtThesisYokId',$data['tez_kayit_id'])
                    ->where('mtUserId',$_SESSION['uId'])
                    ->first();

                if(!$control){
                    $insert = $db->insert('tManagedThesis')
                        ->set([
                            'mtUserId' => $_SESSION['uId'],
                            'mtThesisYokId' => $data['tez_kayit_id'],
                            'mtDataSource' => $data['tez_kaynak'],
                            'mtLocation' => $data['tez_yer_adi'],
                            'mtCountry' => $data['tez_ulke'],
                            'mtType' => $data['tez_tur'],
                            'mtThesisName' => $data['tez_ad'],
                            'mtThesisYear' => $data['tez_yil'],
                            'mtStatus' => $data['tez_durum'],
                            'mtAuthor' => $data['tez_yazar'],
                            'mtUniversity' => $data['tez_universite'],
                            'mtInstitute' => $data['tez_enstitu'],
                            'mtABD' => $data['tez_abd'],
                        ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Yönettiğiniz tüm tezler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane yönetilen tez başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tManagedThesis')
            ->where('mtThesisYokId',$recordId)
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