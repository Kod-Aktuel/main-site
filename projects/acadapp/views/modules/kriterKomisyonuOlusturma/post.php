<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {
    case 'searchAuthorFromYoksis':
        $searchWord = $_POST['searchWord'];

        $data = $yoksisAkademik->getirAkademikYokTurler($searchWord);
        $data2 = $yoksisAkademik->getriAkademikAramaSonuclari($data[0]['ad'],$data[0]['adres']);

        $table = '';
        $i = 1;

        $commissionerTypes = $db->from('tCriteriaCommissionerTypes')->all();
        $select = '<select id="commissionerType" class="form-control">';
        $select .= '<option value="">Seçim Yapınız</option>';
        foreach ($commissionerTypes as $commissionerType):
            $select .= '<option value="'.$commissionerType['cctId'].'-'.$commissionerType['cctName'].'">'.$commissionerType['cctName'].'</option>';
        endforeach;
        $select .= '</select>';

        foreach ($data2['icerik'] as $key => $item){
            $table .= '<tr>';
            $table .= '<td>'.$i.'</td>';
            $table .= '<td>'.$select.'</td>';
            $table .= '<td>'.$item['unvan'].' '.$item['adSoyad'].'</td>';
            $table .= '<td>'.$item['birim'].'</td>';
            $table .= '<td><button class="btn btn-round btn-xs btn-success" onclick="addUserToCriteriCommission(\''.encrypt($item['unvan']).'\',\''.encrypt($item['adSoyad']).'\',\''.encrypt($item['birim']).'\',\''.encrypt($item['eposta']).'\', this)"> <i class="fa fa-plus"></i> </button></td>';
            $table .= '</tr>';
            $i++;
        }

        $return = array(
            'type' => 'success',
            'data' => $table
        );
        break;

    case 'getFacultyCriteriCommissioner':
        $commissioners = $db->from('tCriteriaCommissioner')
                           ->join('tCriteriaCommissionerTypes','%s.cctId = %s.ccType')
                           ->join('tUsers','%s.uId = %s.ccUserId')
                           ->where('ccFacultyOBSId',$_POST['facultyId'])
                           ->all();

        $table = '';
        $i = 1;
        foreach ($commissioners as $commissioner){
            $table .= '<tr>';
            $table .= '<td>'.$commissioner['cctName'].'</td>';
            $table .= '<td>'.$commissioner['uTitle'].' '.$commissioner['uName'].' '.$commissioner['uSurname'].'</td>';
            $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromCriteriCommission(\''.encrypt($commissioner['uId']).'\')"> <i class="fa fa-times"></i> </button></td>';
            $table .= '</tr>';
            $i++;
        }

        $return = array(
            'type' => 'success',
            'data' => $table
        );
        break;

    case 'addUserToCriteriCommission':
        $title = decrypt($_POST['title']);
        $nameSurname = decrypt($_POST['nameSurname']);
        $mail = decrypt($_POST['mail']);
        $department = decrypt($_POST['department']);
        $facultyId = $_POST['facultyId'];
        $comissionerType = explode('-',$_POST['comissionerType'])[0];
        $comissionerTypeStr = explode('-',$_POST['comissionerType'])[1];

        $userAccountCheck = $db->from('tUsers')->where('uMail',$mail)->first();
        //eklenmek istenen kullanıcı veritabanında yoksa önce hesap oluşturuyor, varsa fakülte kriter komisyonuna ekliyoruz
        if(!$userAccountCheck){
            //eğer eklenecek kullanıcı atauni personeliyse şifre kaydetmiyoruz. Kişinin kurum eposta şifresi ile içeri alıyoruz.
            if(strpos($mail,'@atauni.edu.tr'))
                $password = '';
            else
                $password = generateStrongPassword();

            $insertUser = $db->insert('tUsers')
                             ->set([
                                'uTitle' => $title,
                                'uName' => $nameSurname,
                                'uMail' => $mail,
                                'uDepartment' => $department,
                                'uPassword' => $password != '' ? md5($password.'&ATA.57*_') : '',
                             ]);
            if($insertUser){
                $lastId = $db->lastId();

                $insertCommissioner = $db->insert('tCriteriaCommissioner')
                                         ->set([
                                             'ccFacultyOBSId' => $facultyId,
                                             'ccUserId' => $lastId,
                                             'ccType' => $comissionerType,
                                         ]);
                if($insertCommissioner){
                    /*
                    if($password == ''){
                        $content = 'Sn. '.$title.' '.$nameSurname.'; <br><br> Atatürk Üniversitesi Personel İşleri Daire Başkanlığı tarafından fakültenizin kriter komisyonuna atandınız. 
                                Akademik Performans Başvuru sistemi üzerinden fakültenizce ilan edilen öğretim üyesi kadrolarına başvuran akademisyenlerin atama kriteri seçimlerini kontrol edip, 
                                sisteme rapor yüklemeniz gerekmektedir. Sistem linki ve giriş bilgileriniz aşağıdaki gibidir. <br><br> Link: https://ap.atauni.edu.tr <br><br> Mail Adresi: @atauni uzantılı mail adresiniz 
                                <br><br> Şifre: @atauni uzantılı mail adresinizin şifresi.';
                    }else{
                        $content = 'Sn. '.$title.' '.$nameSurname.'; <br><br> Atatürk Üniversitesi Personel İşleri Daire Başkanlığı tarafından fakültenizin kriter komisyonuna atandınız. 
                                Akademik Performans Başvuru sistemi üzerinden fakültenizce ilan edilen öğretim üyesi kadrolarına başvuran akademisyenlerin atama kriteri seçimlerini kontrol edip, 
                                sisteme rapor yüklemeniz gerekmektedir. Sistem linki ve giriş bilgileriniz aşağıdaki gibidir. <br><br> Link: https://ap.atauni.edu.tr <br><br> Mail Adresi: '.$mail.'
                                <br><br> Şifre: '.$password;
                    }
                    $subject = 'Fakülte Kriter Komisyonuna Atandınız';
                    sendEmail($nameSurname, $mail, $subject, $content);
                    */
                    $lastCommissionerId = $db->lastId();

                    $table = '<tr>';
                    $table .= '<td>'.$title.' '.$nameSurname.'</td>';
                    $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromCriteriCommission(\''.encrypt($lastCommissionerId).'\')"> <i class="fa fa-times"></i> </button></td>';
                    $table .= '</tr>';

                    $return = array(
                        'type' => 'success',
                        'data' => $table
                    );
                }else{
                    $return = array(
                        'title' => 'Hata Oluştu',
                        'info' => 'Kullanıcı kriter komisyonuna eklenemedi',
                        'type' => 'error',
                    );
                }
            }else{
                $return = array(
                    'title' => 'Hata Oluştu',
                    'info' => 'Kullanıcı veritabanına kaydedilemedi',
                    'type' => 'error',
                );
            }
        }else{
            $commissioner = $db->from('tCriteriaCommissioner')
                ->where('ccUserId',$userAccountCheck['uId'])
                ->where('ccFacultyOBSId',$facultyId)
                ->first();

            if($commissioner){
                $return = array(
                    'title' => 'Dikkat',
                    'info' => 'Bu kullanıcı daha önce ilgili fakültenin kriter komisyonuna eklenmiştir.',
                    'type' => 'warning',
                );
            }else{
                $insertCommissioner = $db->insert('tCriteriaCommissioner')
                    ->set([
                        'ccFacultyOBSId' => $facultyId,
                        'ccType' => $comissionerType,
                        'ccUserId' => $userAccountCheck['uId']
                    ]);

                if($insertCommissioner){
                    /*
                    $subject = 'Fakülte Kriter Komisyonuna Atandınız';
                    $content = 'Sn. '.$title.' '.$nameSurname.'; <br><br> Atatürk Üniversitesi Personel İşleri Daire Başkanlığı tarafından fakültenizin kriter komisyonuna atandınız.
                                Akademik Performans Başvuru sistemi üzerinden fakültenizce ilan edilen öğretim üyesi kadrolarına başvuran akademisyenlerin atama kriteri seçimlerini kontrol edip,
                                sisteme rapor yüklemeniz gerekmektedir.';
                    sendEmail($nameSurname, $mail, $subject, $content);
                    */
                    $lastCommissionerId = $db->lastId();

                    $table = '<tr>';
                    $table .= '<td>'.$comissionerTypeStr.'</td>';
                    $table .= '<td>'.$title.' '.$nameSurname.'</td>';
                    $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromCriteriCommission(\''.encrypt($lastCommissionerId).'\')"> <i class="fa fa-times"></i> </button></td>';
                    $table .= '</tr>';

                    $return = array(
                        'type' => 'success',
                        'data' => $table
                    );
                }else{
                    $return = array(
                        'title' => 'Hata Oluştu',
                        'info' => 'Kullanıcı kriter komisyonuna eklenemedi',
                        'type' => 'error',
                    );
                }
            }
        }

        break;
}

echo json_encode($return);