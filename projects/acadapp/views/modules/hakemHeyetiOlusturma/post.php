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

        foreach ($data2['icerik'] as $key => $item){
            $table .= '<tr>';
            $table .= '<td>'.$i.'</td>';
            $table .= '<td>'.$item['unvan'].' '.$item['adSoyad'].'</td>';
            $table .= '<td>'.$item['birim'].'</td>';
            $table .= '<td><button class="btn btn-round btn-xs btn-success" onclick="addUserToRefereeCommittee(\''.encrypt($item['unvan']).'\',\''.encrypt($item['adSoyad']).'\',\''.encrypt($item['birim']).'\',\''.encrypt($item['eposta']).'\')"> <i class="fa fa-plus"></i> </button></td>';
            $table .= '</tr>';
            $i++;
        }

        $return = array(
            'type' => 'success',
            'data' => $table
        );
        break;

    case 'getStaffRefereeCommitteer':
        $referees = $db->from('tAcademicStaffsRefereeCommittee')
            ->join('tUsers','%s.uId = %s.asrcUserId')
            ->where('asrcStaffId',$_POST['staffId'])
            ->all();

        $table = '';
        $i = 1;
        foreach ($referees as $referee){
            $table .= '<tr>';
            $table .= '<td>'.$referee['uTitle'].' '.$referee['uName'].' '.$referee['uSurname'].'</td>';
            $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromRefereeCommittee(\''.encrypt($referee['asrcId']).'\')"> <i class="fa fa-times"></i> </button></td>';
            $table .= '</tr>';
            $i++;
        }

        $return = array(
            'type' => 'success',
            'data' => $table
        );
        break;

    case 'addUserToRefereeCommittee':
        $title = decrypt($_POST['title']);
        $nameSurname = decrypt($_POST['nameSurname']);
        $mail = decrypt($_POST['mail']);
        $department = decrypt($_POST['department']);
        $staffId = $_POST['staffId'];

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

                $insertCommissioner = $db->insert('tAcademicStaffsRefereeCommittee')
                    ->set([
                        'asrcStaffId' => $staffId,
                        'asrcUserId' => $lastId
                    ]);
                if($insertCommissioner){
                    /*
                    TODO: METNİ HAKEM HEYETİNE GÖRE DÜZENLE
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
                    $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromRefereeCommittee(\''.encrypt($lastCommissionerId).'\')"> <i class="fa fa-times"></i> </button></td>';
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
            $commissioner = $db->from('tAcademicStaffsRefereeCommittee')
                ->where('asrcUserId',$userAccountCheck['uId'])
                ->where('asrcStaffId',$staffId)
                ->first();

            if($commissioner){
                $return = array(
                    'title' => 'Dikkat',
                    'info' => 'Bu kullanıcı daha önce ilgili kadronun hakem heyetine eklenmiştir.',
                    'type' => 'warning',
                );
            }else{
                $insertCommissioner = $db->insert('tAcademicStaffsRefereeCommittee')
                    ->set([
                        'asrcStaffId' => $staffId,
                        'asrcUserId' => $userAccountCheck['uId']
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
                    $table .= '<td>'.$title.' '.$nameSurname.'</td>';
                    $table .= '<td><button class="btn btn-round btn-xs btn-danger" onclick="deleteUserFromRefereeCommittee(\''.encrypt($lastCommissionerId).'\')"> <i class="fa fa-times"></i> </button></td>';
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