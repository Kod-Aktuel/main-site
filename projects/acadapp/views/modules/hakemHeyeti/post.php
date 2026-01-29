<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getCriteriaCommissionerReports':
        $userApplicationId = decrypt($_POST['userApplicationId']);

        $criteriaCommissioners = $db->from('tUserApplications')
                                    ->join('tAcademicStaffs','%s.asId = %s.uaStaffId')
                                    ->join('tUniversityFacultyAndInstutie','%s.ufiOBSId = tAcademicStaffs.asFacultyObsId')
                                    ->join('tCriteriaCommissioner','%s.ccFacultyOBSId = tUniversityFacultyAndInstutie.ufiOBSId')
                                    ->join('tUsers','%s.uId = tCriteriaCommissioner.ccUserId')
                                    ->where('uaId',$userApplicationId)
                                    ->all();
        $table = '';
        foreach ($criteriaCommissioners as $commissioner):
            $reports = $db->from('tCriteriaCommissionerFiles')
                          ->where('ccfCommissionerId',$commissioner['uId'])
                          ->where('ccfAplicationId',$userApplicationId)
                          ->first();
            $table .= '<tr>';
            $table .= '<td>'.$commissioner['uTitle'].' '.$commissioner['uName'].' '.$commissioner['uSurname'].'</td>';
            if($reports['ccfFiles'])
                $table .= '<td><a class="btn btn-custom btn-sm text-white" href="/files/criteriaCommissionerFiles/'.$reports['ccfFiles'].'" target="_blank"> <i class="fa fa-file"></i> Görüntüle</a></td>';
            else
                $table .= '<td> <span class="badge badge-warning" style="padding: 10px; font-size: 90%">Rapor Yüklenmedi</span> </td>';
            $table .= '</tr>';
        endforeach;

        $return = array(
            'type' => 'success',
            'data' => $table,
        );

        break;

    case 'finalizeApplication':
        $userApplicationId = decrypt($_POST['userApplicationId']);
        $finalizeType = decrypt($_POST['finalizeType']);

        if($finalizeType == 'Onayla'){
            $insert = $db->insert('tAcademicStaffsRefereeResults')
                         ->set([
                             'asrrRefereeUserId' => $_SESSION['uId'],
                             'asrrApplicationId' => $userApplicationId,
                             'asrrResult' => 'Onaylandı',
                         ]);

            if($insert){
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Değerlendirme sonucu başarıyla kaydedildi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata oluştu',
                    'info' => 'Değerlendirme sonucu kaydedilemedi. Lütfen daha sonra tekrar deneyiniz.',
                );
            }
        }elseif ($finalizeType == 'Reddet'){
            $insert = $db->insert('tAcademicStaffsRefereeResults')
                ->set([
                    'asrrRefereeUserId' => $_SESSION['uId'],
                    'asrrApplicationId' => $userApplicationId,
                    'asrrResult' => 'Reddedildi',
                ]);

            if($insert){
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Değerlendirme sonucu başarıyla kaydedildi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata oluştu',
                    'info' => 'Değerlendirme sonucu kaydedilemedi. Lütfen daha sonra tekrar deneyiniz.',
                );
            }
        }

        break;

    case 'decryptData':
        $return = array(
            'finalizeTypeDecrypted' => decrypt($_POST['finalizeType']),
            'userNameDecrypted' => decrypt($_POST['userName']),
        );
        break;
}

echo json_encode($return);