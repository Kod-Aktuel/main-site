<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;
$dilServis = new personelPuanBilgileri;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'addManualScore':
        $examName = $_POST['examYear'].' ALES-'.$_POST['examPeriod'];

        if($_POST['examId']){
            $examId = decrypt($_POST['examId']);

            $update = $db->update('tUserALESScores')
                         ->where('uasId',$examId)
                         ->set([
                             'uasExamName' => $examName,
                             'uasExamDate' => $_POST['examDate'],
                             'uasExamYear' => $_POST['examYear'],
                             'uasExamSAYScore' => $_POST['examScoreSay'],
                             'uasExamSOZScore' => $_POST['examScoreSoz'],
                             'uasExamEAScore' => $_POST['examScoreEa'],
                         ]);

            if($update){
                $return = array(
                    'type' => 'success',
                    'title' => 'İşlem Başarılı',
                    'info' => 'Sınav bilgileri başarıyla güncellendi',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Sınav bilgileri güncellenemedi',
                );
            }
        }else{
            $insert = $db->insert('tUserALESScores')
                ->set([
                    'uasUserId' => $_SESSION['uId'],
                    'uasExamName' => $examName,
                    'uasExamDate' => $_POST['examDate'],
                    'uasExamYear' => $_POST['examYear'],
                    'uasExamSAYScore' => $_POST['examScoreSay'],
                    'uasExamSOZScore' => $_POST['examScoreSoz'],
                    'uasExamEAScore' => $_POST['examScoreEa'],
                    'uasSource' => 'manual',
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
        }



        break;

    case 'getExamInfo':
        $examId = decrypt($_POST['examId']);

        $examInfo = $db->from('tUserALESScores')
                       ->where('uasId',$examId)
                       ->first();

        if($examInfo){
            $examPeriod = explode('-',$examInfo['uasExamName'])[1];
            $return = array(
                'type' => 'success',
                'examId' => encrypt($examInfo['uasId']),
                'examYear' => $examInfo['uasExamYear'],
                'examPeriod' => $examPeriod,
                'examDate' => $examInfo['uasExamDate'],
                'examScoreSay' => $examInfo['uasExamSAYScore'],
                'examScoreSoz' => $examInfo['uasExamSOZScore'],
                'examScoreEa' => $examInfo['uasExamEAScore'],
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi',
            );
        }

        break;

    case 'getAllScoresFromDB':
        $allData = $db->from('tUserALESScores')
            ->where('uasUserId', $_SESSION['uId'])
            ->where('uasStatus', 1)
            ->all();
        $i = 1;

        foreach ($allData as $data){
            if($data['uasSource'] == 'manual'){
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUpdateExam(\"".encrypt($data['uasId'])."\", this)'> <i class='fa fa-pencil'></i> Düzenle</button>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['uasId'])."\", \"".$data['uasExamName']."\", \"".$data['uasExamFile']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteScores(\"".encrypt($data['uasId'])."\", \"".$data['uasExamName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }else{
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='deleteScores(\"".encrypt($data['uasId'])."\", \"".$data['uasExamName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
            }
            $dataSource = $data['uasSource'] == 'service' ? 'ÖSYM' : 'Manuel Ekleme';

            $returnData[] = array(
                $i,
                $data['uasExamName'],
                $data['uasExamYear'],
                $data['uasExamDate'],
                $data['uasExamSAYScore'],
                $data['uasExamSOZScore'],
                $data['uasExamEAScore'],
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
//        $allData = $dilServis->getirAlesPuanlari('45793049270');
        $allData = $dilServis->getirAlesPuanlari($_SESSION['uTCNo']);

        $str = '';
        $i = 1;
        foreach ($allData as $data){
            $sinavAdi = 'YÖKDİL '.$data->SinavAdi;
            $sinavAdi = str_replace(' Sonuçları','',$data->SinavAdi);
            $sinavAdi = str_replace('-',' ',$sinavAdi);
            $sinavAdi = str_replace('/','-',$sinavAdi);
            $sinavYili = explode('-',$data->SinavAdi)[0];
            $sinavTarihi = convertDate($data->SonucTarih);

            $check = $db->from('tUserALESScores')
                        ->where('uasUserId',$_SESSION['uId'])
                        ->where('uasExamName',$sinavAdi)
                        ->where('uasStatus',1)
                        ->first();
            if(!$check)
                $button = '<button class="btn btn-success btn-xs btn-round" onclick="saveScoreToDB(\''.$sinavAdi.'\',\''.$sinavTarihi.'\','.$sinavYili.','.$data->SayPuan.','.$data->SozPuan.','.$data->EaPuan.', this)"> <i class="fa fa-plus"></i> </button>';
            else
                $button = '<button class="btn btn-success btn-xs btn-round"> <i class="fa fa-check"></i> Eklendi</button>';

            $str .= '<tr>';
            $str .= '<td>'.$i.'</td>';
            $str .= '<td>'.$sinavAdi.'</td>';
            $str .= '<td>'.$sinavYili.'</td>';
            $str .= '<td>'.$sinavTarihi.'</td>';
            $str .= '<td>'.$data->SayPuan.'</td>';
            $str .= '<td>'.$data->SozPuan.'</td>';
            $str .= '<td>'.$data->EaPuan.'</td>';
            $str .= '<td>'.$button.'</td>';
            $str .= '</tr>';

            $i++;
        }
        $return = array(
            'type' => 'success',
            'returnData' => $str,
        );
        break;

    case 'saveScoreToDB':

        $insert = $db->insert('tUserALESScores')
            ->set([
                'uasUserId' => $_SESSION['uId'],
                'uasExamName' => $_POST['examName'],
                'uasExamDate' => $_POST['examDate'],
                'uasExamYear' => $_POST['examYear'],
                'uasExamSAYScore' => (float)$_POST['examScoreSay'],
                'uasExamSOZScore' => (float)$_POST['examScoreSoz'],
                'uasExamEAScore' => (float)$_POST['examScoreEa'],
                'uasSource' => 'service',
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
                $update = $db->update('tUserALESScores')
                    ->where('uasId',$usId)
                    ->set([
                        'uasExamFile' => $file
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

        $update = $db->update('tUserALESScores')
            ->where('uasId',$usId)
            ->set([
                'uasStatus' => 0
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