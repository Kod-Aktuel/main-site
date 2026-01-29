<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllPatentsFromDB':
        $allData = $yoksis->getirPatentler($_SESSION['uTCNo']);

        $allData = $db->from('tPatent')
            ->where('pUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){

            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['pId'])."\", \"".$data['pTitle']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['pTitle'],
                $data['pYear'],
                $data['pApplicants'],
                $data['pNumberOfPatentees'],
                $data['pIncentiveScore'],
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

    case 'getAllPatentsFromWebService':

        $allData = $yoksis->getirPatentler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tPatent')
                              ->where('pYokId',$data['patent_id'])
                              ->where('pUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tPatent')
                                ->set([
                                    'pUserId'               => $_SESSION['uId'],
                                    'pYear'                 => $data['patent_tarih'],
                                    'pTitle'                => $data['patent_ad'],
                                    'pApplicants'           => $data['patent_basvuru_sahipler'],
                                    'pNumberOfPatentees'    => $data['patent_kisi_sayi'],
                                    'pIncentiveScore'       => $data['patent_tesvik_puan'],
                                    'pPatentee'             => $data['patent_bulus_sahipler'],
                                    'pPatentCategory'       => $data['patent_kategori'],
                                    'pApplicationType'      => $data['patent_kapsam'],
                                    'pPatentClass'          => $data['patent_sinif'],
                                    'pPatentNo'             => $data['patent_no'],
                                    'pYokId'                => $data['patent_id'],
                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm patentler zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane patent başarıyla sisteme eklendi.',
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

        $delete = $db->delete('tPatent')
                     ->where('pId',$recordId)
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