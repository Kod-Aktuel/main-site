<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";
//require_once "../../../system/lib/exportExcel.php";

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

        /*
         *
         * !!! EXCEL YAZILMAYA BAŞLANIYOR !!!
         *
         */

        header('Content-Encoding: UTF-8');
        header('Content-Type: text/plain; charset=utf-8');
        header("Content-disposition: attachment; filename=atamaKriterleri.xls");
        echo "\xEF\xBB\xBF"; // UTF-8 BOM

        $totalScore = 0;
        foreach ($icerik as $key => $item):
            $sectionScore = 0;
            echo '<h3 class="example-title">'.$ana_baslik[$key]['kod'].' - '.$ana_baslik[$key]['baslik'].'</h3>';
            foreach ($item as $key2 => $item2):
                echo '<h4 class="example-title">'.$baslik[$key][$key2]['kod'][0].' - '.$baslik[$key][$key2]['baslik'].'</h4>';
                if($baslik[$key][$key2]['kod'][0] == '03.09' || $baslik[$key][$key2]['kod'][0] == '03.13'){
                    foreach ($item2 as $key3 => $item3):
                        echo '<h5 class="example-title">'.$key3.' - '.$alt_baslik[$key][$key2][$key3]['baslik'].'</h5>';
                        echo '<table class="table table-bordered" style="width: 100%;max-width: 100%;margin-bottom: 1.143rem;background-color: transparent;border: 1px solid #e4eaec;">';
                        echo '<thead> <th style="width:50%">Kriter</th> <th style="width:80%">İlişkili Kayıt</th> <th style="width:5%">Puan</th> </thead><tbody>';
                        foreach ($item3 as $key4 => $item4):
                            $dbRecord = $item4['tabloIcerikId'] ? $item4['tabloIcerikId'] : $item4['tabloIcerikDosya'];
                            $content = getApplicationRelationRecordFromDB($item4['tablo'], $dbRecord,$item4['kod'],$item4['puan'],$item4['icerikSayisi']);
                            $score = scoreCalculation($item4['tablo'], $dbRecord, $item4['puan'], $item4['maxPuan'], $item4['userId'],$data['daId'],$data['atId'],$item4['icerikSayisi'],$item4['kod']);
                            mainSectionScoreCalculation($ana_baslik[$key]['kod'], $score);
                            $sectionScore += $score;
                            echo '<tr><td style="width:50%;border: 1px solid #e4eaec;">'.$item4['kod'].' - '.$item4['baslik'].'</td> <td style="width:80%;border: 1px solid #e4eaec;">'.$content['content'].'</td> <td style="width:5%;border: 1px solid #e4eaec;">'.$score.'</td> </tr>';
                        endforeach;
                        echo '</tbody></table>';
                    endforeach;
                }else{
                    echo '<table class="table table-bordered" style="width: 100%;max-width: 100%;margin-bottom: 1.143rem;background-color: transparent;border: 1px solid #e4eaec;">';
                    echo '<thead> <th style="width:50%;">Kriter</th> <th style="width:80%">İlişkili Kayıt</th> <th style="width:5%">Puan</th> </thead><tbody>';
                    foreach ($item2 as $key3 => $item3):
                        foreach ($item3 as $key4 => $item4):
                            $dbRecord = $item4['tabloIcerikId'] ? $item4['tabloIcerikId'] : $item4['tabloIcerikDosya'];
                            $content = getApplicationRelationRecordFromDB($item4['tablo'], $dbRecord,$item4['kod'],$item4['puan'],$item4['icerikSayisi']);
                            $score = scoreCalculation($item4['tablo'], $dbRecord, $item4['puan'], $item4['maxPuan'], $item4['userId'],$data['daId'],$data['atId'],$item4['icerikSayisi'],$item4['kod']);
                            mainSectionScoreCalculation($ana_baslik[$key]['kod'], $score);
                            $sectionScore += $score;
                            echo '<tr><td style="width:50%;border: 1px solid #e4eaec;">'.$item4['kod'].' - '.$item4['baslik'].'</td> <td style="width:80%;border: 1px solid #e4eaec;">'.$content['content'].'</td> <td style="width:5%;border: 1px solid #e4eaec;">'.$score.'</td>  </tr>';
                        endforeach;
                    endforeach;
                    echo '</tbody></table>';
                }
            endforeach;
            $totalScore += $sectionScore;
            echo '<span class="float-right badge-success" style="padding: 5px 7px">Bu bölgeden kazandığınız puan: '. $sectionScore .'</span><br>';
        endforeach;
        echo '<br><hr><br><span class="float-right badge-info totalScore" style="padding: 5px 7px">Toplam Başvuru Puanı: <b>'. $totalScore .'</b></span>';
    }else{
        echo '<h1>HATA OLUŞTU!</h1>'; die();
    }
}else{
    echo '<h1>HATA OLUŞTU!</h1>'; die();
}
?>
