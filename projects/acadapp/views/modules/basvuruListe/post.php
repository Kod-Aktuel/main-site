<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {
    case 'insertNewUserApplicationToDB':
        $check = $db->from('tUserApplications')
                    ->where('uaUserId',$_SESSION['uId'])
                    ->where('uaStaffId',decrypt($_POST['staffId']))
                    ->where('uaApplicationFormId',decrypt($_POST['applicationFormId']))
                    ->first();

        if($check){
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat',
                'info' => 'Bu kadroya ait aktif başvurunuz bulunmaktadır.',
            );
        }else{
            $insert = $db->insert('tUserApplications')
                ->set([
                    'uaUserId' => $_SESSION['uId'],
                    'uaStaffId' => decrypt($_POST['staffId']),
                    'uaApplicationFormId' => decrypt($_POST['applicationFormId']),
                ]);

            if($insert){
                $return = array(
                    'type' => 'success',
                    'title' => 'İşlem Başarılı',
                    'info' => 'Seçtiğiniz başvuru formu ile kadro ilanına başvurunuz başarıyla yapılmıştır.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Kadroya başvuru yapılamadı, lütfen daha sonra tekrar deneyiniz!',
                );
            }
        }
        break;

    case 'getUserApplicationForms':
        $applicationForms = $db->from('tUserApplicationForms')
                                ->join('tAcademicTitles','%s.atId = %s.uafAcademicTitleId')
                                ->join('tDepartmentArea','%s.daId = %s.uafDepartmentAreaId')
                                ->where('uafUserId',$_SESSION['uId'])
                                ->all();

        $table = '';
        foreach ($applicationForms as $applicationForm){
            $table .= '<tr>';
            $table .= '<td>'.$applicationForm['daName'].'</td>';
            $table .= '<td>'.$applicationForm['atName'].'</td>';
            $table .= '<td>'.tarihDonusturDBdenHTMLye($applicationForm['uafCreateDate']).'</td>';
            $table .= '<td><button class="btn btn-custom btn-xs" onclick="insertNewUserApplicationToDB(\''.$_POST['staffId'].'\',\''.encrypt($applicationForm['uafId']).'\')"> <i class="fa fa-check"></i> Bu Formu Kullan</button></td>';
            $table .= '</tr>';
        }

        $return = array(
            'type' => 'success',
            'data' => $table
        );
        break;
}

echo json_encode($return);