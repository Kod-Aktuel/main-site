<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
//$yoksis = new yoksisProfilBilgi;
//$yoksisAkademik = new yoksisAkademik;
$dilServis = new personelPuanBilgileri;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'addManualScore':
        $examName = $_POST['examType'].' '.$_POST['examLang'].' ('.$_POST['examArea'].')';
        $insert = $db->insert('tUserLanguageScores')
                     ->set([
                        'usUserId' => $_SESSION['uId'],
                        'usExamName' => $examName,
                        'usExamDate' => $_POST['examDate'],
                        'usExamYear' => $_POST['examYear'],
                        'usExamScore' => $_POST['examScore'],
                        'usExamLang' => $_POST['examLang'],
                        'usSource' => 'manual',
                     ]);
        if($insert){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Sınav bilgileri başarıyla kaydedildi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Sınav bilgileri kaydedilemedi',
            );
        }
        break;

    case 'getAllScoresFromDB':
        $allData = $db->from('tUserLanguageScores')
                      ->where('usUserId', $_SESSION['uId'])
                      ->where('usStatus', 1)
                      ->all();
        $i = 1;

        foreach ($allData as $data){
            if($data['usSource'] == 'service'){
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteScores(\"".encrypt($data['usId'])."\", \"".$data['usExamName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }else{
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['usId'])."\", \"".$data['usExamName']."\", \"".$data['usExamFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteScores(\"".encrypt($data['usId'])."\", \"".$data['usExamName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }
            $dataSource = $data['usSource'] == 'service' ? 'ÖSYM' : 'Manuel Ekleme';

            $returnData[] = array(
                $i,
                '',
                $data['usExamName'],
                $data['usExamYear'],
                $data['usExamDate'],
                $data['usExamScore'],
                $dataSource,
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

    case 'getAllScoresFromWebService':
        $allData = $dilServis->getirYabanciDilPuanlari($_SESSION['uTCNo']);

        $str = '';
//        var_dump($allData);
//        die();
        foreach ($allData as $data){

//            if(strpos($data->SinavAdi, 'YDS')){
//                $sinavAdi = str_replace('-',' ',str_replace(' Sonuçları', '', $data->SinavAdi));
//                $sinavTuru = 'YDS';
//                $sinavYili = explode('-',explode(' ',$data->SinavAdi)[0])[0];
//            }
//            else{
//                $sinavYili = explode('-',$data->SonucTarih)[0];
//                $sinavTuru = 'YÖKDİL';
//                $sinavAdi = 'YÖKDİL '.$data->SinavAdi;
//            }
            $sinavAdi = str_replace('/','-',str_replace(' Sonuçları','',$data->SinavAdi));
            $sinavTarihi = convertDate($data->SonucTarih);
            $sinavPuani = $data->Puan;
            $sinavYili = explode('-',$data->SonucTarih)[0];

            $check = $db->from('tUserLanguageScores')
                        ->where('usUserId',$_SESSION['uId'])
                        ->where('usExamName',$sinavAdi)
                        ->where('usStatus',1)
                        ->first();
            if(!$check)
                $button = '<button class="btn btn-success btn-xs btn-round" onclick="saveScoreToDB(\''.$sinavAdi.'\',\''.$sinavTarihi.'\','.$sinavYili.','.$sinavPuani.', this)"> <i class="fa fa-plus"></i> </button>';
            else
                $button = '<button class="btn btn-success btn-xs btn-round"> <i class="fa fa-check"></i> Eklendi</button>';

            $str .= '<tr>';
            $str .= '<td>#</td>';
            $str .= '<td></td>';
            $str .= '<td>'.$sinavYili.'</td>';
            $str .= '<td>'.$sinavAdi.'</td>';
            $str .= '<td>'.$sinavTarihi.'</td>';
            $str .= '<td>'.$data->Puan.'</td>';
            $str .= '<td>'.$button.'</td>';
            $str .= '</tr>';
        }
        $return = array(
            'type' => 'success',
            'returnData' => $str,
        );
        break;

    case 'saveScoreToDB':
        $insert = $db->insert('tUserLanguageScores')
                     ->set([
                        'usUserId' => $_SESSION['uId'],
                        'usExamName' => $_POST['examName'],
                        'usExamDate' => $_POST['examDate'],
                        'usExamYear' => $_POST['examYear'],
                        'usExamScore' => $_POST['examScore'],
                        'usSource' => 'service',
                     ]);

        if($insert){
            $return = array(
                'type' => 'success'
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Sınav bilgileri kaydedilemedi',
            );
        }

        break;

    case 'updateExamFile':
        $usId = decrypt($_POST['examId']);
        $pastExamFile = $_POST['pastExamFile'];
        $path = ROOT_PATH.'/files/examFiles/';
        $updateArray = array();

        if($_FILES['examFile']){
            $file = uploadFileToPath($path, $_FILES["examFile"]);

            if($file){
                $update = $db->update('tUserLanguageScores')
                            ->where('usId',$usId)
                            ->set([
                                'usExamFile' => $file
                            ]);

                if($update){
                    if(file_exists($path.$pastExamFile))
                        unlink($path.$pastExamFile);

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
        $usId = decrypt($_POST['examId']);
        $fileName = $_POST['fileName'];
        $path = ROOT_PATH.'/files/examFiles/';

        $update = $db->update('tUserLanguageScores')
                    ->where('usId',$usId)
                    ->set([
                        'usExamFile' => ''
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

    case 'deleteExam':
        $usId = decrypt($_POST['examId']);

        $update = $db->update('tUserLanguageScores')
                    ->where('usId',$usId)
                    ->set([
                        'usStatus' => 0
                    ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Sınav kaydı başarıyla silindi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Sınav kaydı silinemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;
}

echo json_encode($return);