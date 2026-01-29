<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getStaffReq':
        $query = $db->from('tAcademicStaffs ass')
            ->join('tUniversityFacultyAndInstutie ufi','ufi.ufiOBSId = ass.asFacultyObsId')
            ->join('tUniversityDepartmentAndABD uda','uda.udaOBSId = ass.asABDObsId')
            ->join('tAcademicTitles at','at.atId = ass.asStaffTitle')
            ->where('asId',decrypt($_POST['asId']))
            ->first();
        $i = 1;

        if($query){
            $return = array(
                'type' => 'success',
                'facultyName' => $query['ufiName'],
                'abdName' => $query['udaName'],
                'staffTitle' => $query['atName'],
                'staffReq' => $query['asRequirement'],
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi',
            );
        }
        break;

    case 'deleteStaff':
        $query = $db->update('tAcademicStaffs')
            ->where('asId',decrypt($_POST['asId']))
            ->set([
                'asStatus' => 0,
                'asDeleteDate' => date('d.m.Y'),
                'asDeleteUserId' => $_SESSION['uId'],
            ]);

        if($query){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Kardo ilanı başarıyla silindi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Kadro ilanı silinemedi',
            );
        }
        break;

}

echo json_encode($return);