<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getABDObsId':
        $arr = [];
        $query = $db->from('tUniversityDepartmentAndABD')
            ->where('udaFacultyInstutieOBSId',decrypt($_POST['asFacultyObsId']))
            ->where('udaStatus',1)
            ->orderBy('udaName')
            ->all();

        if($query){
            foreach ($query as $row):
                $arr[] = array(
                  'id' =>  encrypt($row['udaOBSId']),
                  'name' =>  $row['udaName'],
                );
            endforeach;

            $return = array(
                'type' => 'success',
                'data' => $arr,
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi',
            );
        }
        break;

    case 'addNewStaff':
        $query = $db->insert('tAcademicStaffs')
                    ->set([
                       'asFacultyObsId' => decrypt($_POST['asFacultyObsId']),
                       'asABDObsId' => decrypt($_POST['asABDObsId']),
                       'asStaffTitle' => decrypt($_POST['asStaffTitle']),
                       'asCount' => $_POST['asCount'],
                       'asRate' => $_POST['asRate'],
                       'asStartDate' => $_POST['asStartDate'],
                       'asEndDate' => $_POST['asEndDate'],
                       'asRequirement' => $_POST['asRequirement'],
                       'asCreateUserId' => $_SESSION['uId'],
                    ]);

        if($query){
            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Kardo ilanı başarıyla kaydedildi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi',
            );
        }
        break;

}

echo json_encode($return);