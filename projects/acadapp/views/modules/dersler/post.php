<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllCoursesFromDB':
        $allData = $db->from('tCourses')
                        ->where('cUserId', $_SESSION['uId'])
                        ->all();
        $i = 1;

        foreach ($allData as $data){
            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUpdateCourseCredit(\"".encrypt($data['cCourseYokId'])."\", this)'> <i class='fa fa-pencil'></i> Kredi Bilgisi Gir</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteRecord(\"".encrypt($data['cCourseYokId'])."\", \"".$data['cName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['cAcademicYear'],
                $data['cName'],
                $data['cLevel'],
                $data['cLanguage'],
                $data['cWeekTime'],
                $data['cCredit'],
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

    case 'getCourseCredit':
        $cId = decrypt($_POST['cId']);

        $courseInfo = $db->from('tCourses')
                         ->where('cCourseYokId',$cId)
                         ->first();

        $return = array(
            'type' => 'success',
            'cCredit' => $courseInfo['cCredit']
        );
        break;

    case 'updateCourseCredit':
        $cId = decrypt($_POST['cId']);

        $update = $db->update('tCourses')
                     ->where('cCourseYokId',$cId)
                     ->set([
                        'cCredit' => $_POST['cCredit']
                     ]);

        if($update){
            $return = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Ders kredi bilgisi başarıyla kaydedildi.',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veritabanı hatası oluştu, bilgiler güncellenemedi.',
            );
        }
        break;

    case 'getAllCoursesFromWebService':
        $allData = $yoksis->getirDersler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tCourses')
                            ->where('cCourseYokId',$data['ders_id'])
                            ->where('cUserId',$_SESSION['uId'])
                            ->first();

                if(!$control){
                    $insert = $db->insert('tCourses')
                        ->set([
                            'cUserId' => $_SESSION['uId'],
                            'cName' => $data['ders_ad'],
                            'cAcademicYear' => $data['ders_yil'],
                            'cLanguage' => $data['ders_dil'],
                            'cCourseYokId' => $data['ders_id'],
                            'cLevel' => $data['ders_seviye'],
                            'cWeekTime' => $data['ders_saat'],
                        ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm dersleriniz zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane dersiniz başarıyla sisteme eklendi.',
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
                    ->join('tCourses','%s.cId = tUserApplicationItems.uaiRelationRecordId')
                    ->where('uaiRelationRecordTableName','tCourses')
                    ->where('cCourseYokId',$recordId)
                    ->first();

        if($check){
            $cId = $check['cId'];

            if($deleteConfirm == 'true'){
                $delete = $db->delete('tCourses')
                    ->where('cCourseYokId',$recordId)
                    ->done();

                if($delete){
                    $deleteApplicationFormItem = $db->delete('tUserApplicationItems')
                        ->where('uaiRelationRecordTableName','tCourses')
                        ->where('uaiRelationRecordId',$cId)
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
            $delete = $db->delete('tCourses')
                ->where('cCourseYokId',$recordId)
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

        break;
}

echo json_encode($return);