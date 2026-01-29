<?php
if(isset($_GET['uafId'])){

    $uafId = decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['uafId'])));
    $data = $db->from('tUserApplicationForms')
                ->join('tAcademicTitles','%s.atId = %s.uafAcademicTitleId')
                ->join('tDepartmentArea','%s.daId = %s.uafDepartmentAreaId')
                ->where('uafId',$uafId)
                ->first();
    if($data){
    /*
     * Normalde burada başvuru yapılan kadro tipi Doçent ise kriterleri tApplicationCriteriaDocAndProf tablosundan, doçent değilse tApplicationCriteria tablosundan çekiyorduk.
     * Ancak Atilla Hoca'nın isteği ile bunu kaldırdık. Artık kadro tipine bakmadan hepsini tApplicationCriteria tablosundan çekiyoruz. O yüzden alttaki if bloğunu iptal ettik.
     */
    /*
    if ($data['uafAcademicTitleId'] == 1 || $data['uafAcademicTitleId'] == 2 || $data['uafAcademicTitleId'] == 4)
        $criteriTableName = 'tApplicationCriteria';
    else
        $criteriTableName = 'tApplicationCriteriaDocAndProf';
    */
    $criteriTableName = 'tApplicationCriteria';

    $staffApplicationsCriterias = $db->from('tUserApplicationItems')
        ->join($criteriTableName, '%s.acId = tUserApplicationItems.uaiCriteriaId')
        ->join('tUserApplicationForms','%s.uafId = %s.uaiApplicationFormId')
        ->where('uaiApplicationFormId', $data['uafId'])
        ->orderBy('uaiCriteriaId')
        ->all();
    $ana_baslik = array();
    $baslik = array();
    $alt_baslik = array();
    $icerik = array();
    /*
     * Burada foreach yardımıyla kriter tablosunda ki içerikleri ve başlıkları ayrı ayrı dizilere alarak arayüze basıyoruz.
     */
    foreach ($staffApplicationsCriterias as $criteria) {
        $criter = explode(".", $criteria['acCategoryCode']);
        /*
         * Kriter kodu eğer 3 derinlikteyse dizileri farklı, 4 derinlikteyse farklı oluşturuyoruz. Eğer kod 4 derinlikteyse
         * işe bir de alt başlık dahil olduğu için böyle yapı kullanmak zorunda kaldık.
         */
        if (count($criter) == 3) {
            $ana_baslik[$criter[0]] = array(
                "baslik" => getCriteriaAllCodes1($criter[0])[0]['name'],
                "kod" => $criter[0]
            );
            $baslik[$criter[0]][$criter[0] . "." . $criter[1]] = array(
                "baslik" => getCriteriaAllCodes1($criter[0] . "." . $criter[1])[0]['name'],
                "kod" => [$criter[0] . "." . $criter[1]]
            );
            $icerik[$criter[0]][$criter[0] . "." . $criter[1]][$criteria['acCategoryCode']][] = array(
                "userId" => $criteria['uafUserId'],
                "id" => $criteria['uaiId'],
                "baslik" => $criteria['acCriteriaName'],
                "kod" => $criteria['acCategoryCode'],
                "puan" => $criteria['acCriteriaScore'],
                "maxPuan" => $criteria['acCriteriaMaxScore'],
                "icerikSayisi" => $criteria['uaiCriteriaInputCount'],
                "tablo" => $criteria['uaiRelationRecordTableName'],
                "tabloIcerikId" => $criteria['uaiRelationRecordId'],
                "tabloIcerikDosya" => $criteria['uaiRelationFile'],
            );

        } elseif (count($criter) == 4) {
            $ana_baslik[$criter[0]] = array(
                "baslik" => getCriteriaAllCodes1($criter[0])[0]['name'],
                "kod" => $criter[0]
            );
            $baslik[$criter[0]][$criter[0] . "." . $criter[1]] = array(
                "baslik" => getCriteriaAllCodes1($criter[0] . "." . $criter[1])[0]['name'],
                "kod" => [$criter[0] . "." . $criter[1]]
            );

            $alt_baslik[$criter[0]][$criter[0] . "." . $criter[1]][$criter[0] . "." . $criter[1] . "." . $criter[2]] = array(
                "baslik" => getCriteriaAllCodes1($criter[0] . "." . $criter[1] . "." . $criter[2])[0]['name'],
                "kod" => $criter[0] . "." . $criter[1] . "." . $criter[2],

            );
            $icerik[$criter[0]][$criter[0] . "." . $criter[1]][$criter[0] . "." . $criter[1] . "." . $criter[2]][$criteria['acCategoryCode']] = array(
                "userId" => $criteria['uafUserId'],
                "id" => $criteria['uaiId'],
                "baslik" => $criteria['acCriteriaName'],
                "kod" => $criteria['acCategoryCode'],
                "puan" => $criteria['acCriteriaScore'],
                "maxPuan" => $criteria['acCriteriaMaxScore'],
                "icerikSayisi" => $criteria['uaiCriteriaInputCount'],
                "tablo" => $criteria['uaiRelationRecordTableName'],
                "tabloIcerikId" => $criteria['uaiRelationRecordId'],
                "tabloIcerikDosya" => $criteria['uaiRelationFile'],
            );
        }
    }
?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Başvuru Detay</h1>
    </div>
    <div class="page-content">

        <p> <b>Başvuru Alanı:</b> <?= $data['daName'] ?> - <b>Kadro Tipi:</b> <?= $data['atName'] ?> </p>
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <?php
//                echo "<pre>";
//                var_dump($icerik);
//                echo "</pre>";
                ?>
                <div class="row">

                    <div class="col-lg-12">
                        <div class="example-wrap">
                            <h3 class="example-title">Kriterler</h3>
                            <p>Başvurunuza eklediğiniz kriterler ve bu kriterlerle ilişkilendirdiğiniz içerikleriniz listelenmektedir.</p>
                            <hr>
                            <div class="example">
                                <?php

                                $totalScore = 0;
                                foreach ($icerik as $key => $item):
                                    $sectionScore = 0;
                                    echo '<h3 class="example-title">'.$ana_baslik[$key]['kod'].' - '.$ana_baslik[$key]['baslik'].'</h3>';
                                    foreach ($item as $key2 => $item2):
                                        echo '<h4 class="example-title">'.$baslik[$key][$key2]['kod'][0].' - '.$baslik[$key][$key2]['baslik'].'</h4>';
                                        if($baslik[$key][$key2]['kod'][0] == '03.09' || $baslik[$key][$key2]['kod'][0] == '03.13'){
                                            foreach ($item2 as $key3 => $item3):
                                                echo '<h5 class="example-title">'.$key3.' - '.$alt_baslik[$key][$key2][$key3]['baslik'].'</h5>';
                                                echo '<table class="table table-bordered">';
                                                echo '<thead> <th style="width:50%">Kriter</th> <th style="width:40%">İlişkili Kayıt</th> <th style="width:5%">Puan</th> <th style="width:5%">İşlem</th> </thead><tbody>';
                                                foreach ($item3 as $key4 => $item4):
                                                    $dbRecord = $item4['tabloIcerikId'] ? $item4['tabloIcerikId'] : $item4['tabloIcerikDosya'];
                                                    $content = getApplicationRelationRecordFromDB($item4['tablo'], $dbRecord,$item4['kod'],$item4['puan'],$item4['icerikSayisi']);
                                                    $score = scoreCalculation($item4['tablo'], $dbRecord, $item4['puan'], $item4['maxPuan'], $item4['userId'],$data['daId'],$data['atId'],$item4['icerikSayisi'],$item4['kod']);
                                                    mainSectionScoreCalculation($ana_baslik[$key]['kod'], $score);
                                                    $sectionScore += $score;
                                                    echo '<tr><td style="width:50%">'.$item4['kod'].' - '.$item4['baslik'].'</td> <td style="width:40%">'.$content['content'].'</td> <td style="width:5%">'.$score.'</td><td style="width:5%"> <button onclick="deleteApplicationItemFromApplication(\''.encrypt($item3['id']).'\',\''.encrypt($data['uafUserId']).'\')" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Sil"><i class="fa fa-times"></i></button></td> </tr>';
                                                endforeach;
                                                echo '</tbody></table>';
                                            endforeach;
                                        }else{
                                            echo '<table class="table table-bordered">';
                                            echo '<thead> <th style="width:50%">Kriter</th> <th style="width:40%">İlişkili Kayıt</th> <th style="width:5%">Puan</th><th style="width:5%">İşlem</th> </thead><tbody>';
                                            foreach ($item2 as $key3 => $item3):
                                                foreach ($item3 as $key4 => $item4):
                                                    $dbRecord = $item4['tabloIcerikId'] ? $item4['tabloIcerikId'] : $item4['tabloIcerikDosya'];
                                                    $content = getApplicationRelationRecordFromDB($item4['tablo'], $dbRecord,$item4['kod'],$item4['puan'],$item4['icerikSayisi']);
                                                    $score = scoreCalculation($item4['tablo'], $dbRecord, $item4['puan'], $item4['maxPuan'], $item4['userId'],$data['daId'],$data['atId'],$item4['icerikSayisi'],$item4['kod']);
                                                    mainSectionScoreCalculation($ana_baslik[$key]['kod'], $score);
                                                    $sectionScore += $score;
                                                    echo '<tr><td style="width:50%">'.$item4['kod'].' - '.$item4['baslik'].'</td> <td style="width:40%">'.$content['content'].'</td> <td style="width:5%">'.$score.'</td><td style="width:5%"><button onclick="deleteApplicationItemFromApplication(\''.encrypt($item4['id']).'\',\''.encrypt($data['uafUserId']).'\')" class="btn btn-xs btn-danger" data-toggle="tooltip" data-placement="top" title="Sil"><i class="fa fa-times"></i></button></td>  </tr>';
                                                endforeach;
                                            endforeach;
                                            echo '</tbody></table>';
                                        }
                                    endforeach;
                                    $totalScore += $sectionScore;
                                    echo '<span class="float-right badge-success" style="padding: 5px 7px">Bu bölgeden kazandığınız puan: '. $sectionScore .'</span><br>';
                                endforeach;
                                echo '<br><hr><br><span class="float-right badge-info totalScore" style="padding: 5px 7px">Toplam Başvuru Puanı: <b>'. $totalScore .'</b></span>';

                                //$disabled = $data['uaConfirmStatus'] == 'Hazırlık Sürecinde' ? null : 'disabled';
                                $applicationControl = $db->from('tUserApplications')
                                                         ->where('uaUserId',$_SESSION['uId'])
                                                         ->where('uaApplicationFormId',$uafId)
                                                         ->first();
                                $disabled = $applicationControl ? 'disabled' : null;
                                /*
                                 * Eğer bu sayfayı görüntüleyen kişi, başvuruyu yapan kişiyse yani başvuru sahibiyse Başvuruyu Tamamla butonu görünür. Eğer sayfayı görüntüleyen kriter komisyonu ise buton gösterilmez.
                                 */
                                if($_SESSION['uId'] == $data['uafUserId'])
                                    //echo '<button class="btn btn-success" onclick="submitApplication(\''.encrypt($uafId).'\')" '.$disabled.'> <i class="fa fa-check"></i> Başvuruyu Tamamla</button>'
                                ?>

                            </div>
                        </div>

                        <div class="example-wrap">
                            <?php
                                //echo "<pre>";
                                scoreValidationControl($data['daId'],$data['atId']);
                                //var_dump($criteriaTerms[$data['daId']][$data['atId']]);
                                //echo "</pre>";
                            ?>
                            <h4 class="example-title">Kadro Başvuru Şartları </h4>
                            <ul class="list-group list-group-gap">
                                <?php $num=1; foreach ($criteriaTerms[$data['daId']][$data['atId']]['terms'] as $criteriaTermKey => $criteriaTerm): ?>
                                    <li class="list-group-item list-group-item-<?= $criteriaTerms[$data['daId']][$data['atId']]['result'][$criteriaTermKey] == 0 ? 'danger' : 'success' ?>"><?= $num.' - '.$criteriaTerm ?></li>
                                <?php $num++; endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } else{ ?>
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle">
        <header>
            <h1 class="animation-slide-top">DİKKAT</h1>
            <p>Sayfada Hata Oluştu!</p>
        </header>
        <p class="error-advise">Aktif başvurularınız içinde hazırlık sürecinde olan böyle bir başvuruya rastlanmadı.</p>
        <a class="btn btn-custom btn-round" href="<?= URL ?>/basvurularim">Başvurularım Sayfasına Git</a>
    </div>
</div>
<?php } }else{ ?>
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out">
    <div class="page-content vertical-align-middle">
        <header>
            <h1 class="animation-slide-top">DİKKAT</h1>
            <p>Sayfada Hata Oluştu!</p>
        </header>
        <p class="error-advise">Aktif başvurularınız içinde hazırlık sürecinde olan böyle bir başvuruya rastlanmadı.</p>
        <a class="btn btn-custom btn-round" href="<?= URL ?>/basvurularim">Başvurularım Sayfasına Git</a>
    </div>
</div>
<?php } ?>