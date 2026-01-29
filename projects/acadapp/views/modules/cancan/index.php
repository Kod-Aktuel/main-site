<?php

$allData = $db->from('tUserApplications')
    ->join('tAcademicStaffs','%s.asId = tUserApplications.uaStaffId')
    ->where('uaUserId',$_SESSION['uId'])
    ->all();
$dataAll = array();
$html = '';



foreach ($allData as $data) {
    if ($data['asStaffTitle'] == 'Dr. Öğr. Üyesi')
        $criteriTableName = 'tApplicationCriteria';
    else
        $criteriTableName = 'tApplicationCriteriaDocAndProf';

    $staffApplicationsCriterias = $db->from('tUserApplicationItems')
        ->join($criteriTableName, '%s.acId = tUserApplicationItems.uaiCriteriaId')
        ->where('uaiApplicationId', $data['uaId'])
        ->orderBy('uaiCriteriaId')
        ->all();

    foreach ($staffApplicationsCriterias as $criteria) {
        switch ($criteria['uaiRelationRecordTableName']) {
            case 'tAdminExperience':
                $queryRecord = $db->from('tAdminExperience')
                    ->where('adeId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['adeUniversityName'] . ' / ' . $queryRecord['adeJobName'] . ' / ' . $queryRecord['adeStartYear'] . '-' . $queryRecord['adeEndYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tArticles':
                $queryRecord = $db->from('tArticles')
                    ->where('aId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['aName'] . ' / ' . $queryRecord['aJournal'] . ' / ' . $queryRecord['aDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tArtisticActivity':
                $queryRecord = $db->from('tArtisticActivity')
                    ->where('aaId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['aaUniversityName'] . ' / ' . $queryRecord['aaActivityName'] . ' / ' . $queryRecord['aaActivityStartDate'] . '-' . $queryRecord['aaActivityEndDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tAward':
                $queryRecord = $db->from('tAward')
                    ->where('aId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['aNameOfOrganization'] . ' / ' . $queryRecord['aType'] . ' / ' . $queryRecord['aName'] . ' / ' . $queryRecord['aYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tBooks':
                $queryRecord = $db->from('tBooks')
                    ->where('bId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['bType'] . ' / ' . $queryRecord['bName'] . '(ISBN: ' . $queryRecord['bISBN'] . ') / ' . $queryRecord['bContributionLevel'] . ' / ' . $queryRecord['bSectionName'] . ' / ' . $queryRecord['bYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tCourses':
                $queryRecord = $db->from('tCourses')
                    ->where('cId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['cAcademicYear'] . ' / ' . $queryRecord['cName'] . ' / ' . $queryRecord['cLevel'] . ' / ' . $queryRecord['cWeekTime'] . ' kredi',
                    'score' => $criteria['acCriteriaScore'] * $queryRecord['cWeekTime'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tDesign':
                $queryRecord = $db->from('tDesign')
                    ->where('dId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['dType'] . ' / ' . $queryRecord['dName'] . ' / ' . $queryRecord['dStartDate'] . '-' . $queryRecord['dEndDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tEditorships':
                $queryRecord = $db->from('tEditorships')
                    ->where('eId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['eType'] . ' / ' . $queryRecord['eMission'] . ' / ' . $queryRecord['ePublishName'] . ' / ' . $queryRecord['eYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tManagedThesis':
                $queryRecord = $db->from('tManagedThesis')
                    ->where('mtId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['mtType'] . ' / ' . $queryRecord['mtThesisYear'] . ' / ' . $queryRecord['mtStatus'] . ' / ' . $queryRecord['mtUniversity'] . '-' . $queryRecord['mtInstitute'] . '-' . $queryRecord['mtABD'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tMembership':
                $queryRecord = $db->from('tMembership')
                    ->where('mId', $criteria['uaiRelationRecordId'])
                    ->first();

                //üyelik halen devam ediyorsa mEndYear sütunu boş gelir. Ozaman bitiş yılını şu an bulunduğumuz yıl olarak alır, ona göre puan hesabı yaparız.
                $endYear = $queryRecord['mEndYear'] ? $queryRecord['mEndYear'] : date('Y');

                //Bu 4 kategoride puan hesabı, üye olunan her yıl için alındığından böyle bir if yapısı konuldu.
                if ($criteria['acCategoryCode'] == '02.03.01' || $criteria['acCategoryCode'] == '02.03.02' || $criteria['acCategoryCode'] == '02.04.01' || $criteria['acCategoryCode'] == '02.04.02')
                    $score = $criteria['acCriteriaScore'] * ($queryRecord['mEndYear'] - $queryRecord['mStartYear']);
                else
                    $score = $criteria['acCriteriaScore'];

                $recordInfo[] = array(
                    'content' => $queryRecord['mInstutionType'] . ' / ' . $queryRecord['mInstutionName'] . ' / ' . $queryRecord['mMembershipStatus'] . ' / ' . $queryRecord['mStartYear'] . '-' . $queryRecord['mEndYear'],
                    'score' => $score,
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tNonAcademicExperience':
                $queryRecord = $db->from('tNonAcademicExperience')
                    ->where('naeId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['naeCompanyName'] . ' / ' . $queryRecord['naeMission'] . ' / ' . $queryRecord['naeStartYear'] . '-' . $queryRecord['naeEndYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tPatent':
                $queryRecord = $db->from('tPatent')
                    ->where('pId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['pApplicationType'] . ' / ' . $queryRecord['pTitle'] . ' / ' . $queryRecord['pPatentCategory'] . ' / ' . $queryRecord['pYear'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tProceedings':
                $queryRecord = $db->from('tProceedings')
                    ->where('pId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['pType'] . ' / ' . $queryRecord['pName'] . ' / ' . $queryRecord['pLang'] . ' / ' . $queryRecord['pActivity'] . ' / ' . $queryRecord['pPresentType'] . ' / ' . $queryRecord['pIssueDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tProjects':
                $queryRecord = $db->from('tProjects')
                    ->where('pId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['pType'] . ' / ' . $queryRecord['pUserRole'] . ' / ' . $queryRecord['pScope'] . ' / ' . $queryRecord['pName'] . ' (' . pStatus . ')' . ' / ' . $queryRecord['pStartDate'] . '-' . $queryRecord['pEndDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tRefereeings':
                $queryRecord = $db->from('tRefereeings')
                    ->where('rId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['rScope'] . ' / ' . $queryRecord['rType'] . ' / ' . $queryRecord['rIndex'] . ' / ' . $queryRecord['rPublishPlace'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;

            case 'tResearhAndCertificate':
                $queryRecord = $db->from('tResearhAndCertificate')
                    ->where('rcId', $criteria['uaiRelationRecordId'])
                    ->first();

                $recordInfo[] = array(
                    'content' => $queryRecord['rcType'] . ' / ' . $queryRecord['rcName'] . ' / ' . $queryRecord['rcScope'] . ' / ' . $queryRecord['rcPlace'] . ' / ' . $queryRecord['rcStartDate'] . '-' . $queryRecord['rcEndDate'],
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;
            /*
        case '':
            $queryRecord = $db->from('')
                ->where('Id',$criteria['uaiRelationRecordId'])
                ->first();

            $recordInfo[] = array(
                'content' => $queryRecord[''].' / '.$queryRecord[''].' / '.$queryRecord[''].' / '.$queryRecord[''],
                'score' => $criteria['acCriteriaScore'],
                'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
            );
            break;
            */

            case '':
                $button = '<a class="btn btn-xs btn-round btn-info" href="' . URL . '/files/criteriaFile/' . $criteria['uaiRelationFile'] . '" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';

                $recordInfo[] = array(
                    'content' => 'Kanıtlayıcı dosya yüklenmiş içerik. ' . $button,
                    'score' => $criteria['acCriteriaScore'],
                    'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
                    'applicationItemId' => $criteria['uaiId'],
                );
                break;
        }
    }

    $allApplications = array(
        'facultyName' => $data['asFaculty'],
        'ABDName' => $data['asABD'],
        'staffTitle' => $data['asStaffTitle'],
        'records' => $recordInfo,
    );
}
$ana_baslik = array();
$baslik = array();
$alt_baslik = array();
$icerik = array();
foreach ($staffApplicationsCriterias as $criteria) {
    $criter = explode(".", $criteria['acCategoryCode']);
    if (count($criter) == 3) {
        $ana_baslik[$criter[0]] = array(
            "baslik" => getCriteriaAllCodes1($criter[0])[0]['name'],
            "kod" => $criter[0]
        );
        $baslik[$criter[0]][$criter[0] . "." . $criter[1]] = array(
            "baslik" => getCriteriaAllCodes1($criter[0] . "." . $criter[1])[0]['name'],
            "kod" => [$criter[0] . "." . $criter[1]]
        );
        $icerik[$criter[0]][$criter[0] . "." . $criter[1]][$criteria['acCategoryCode']] = array(
            "baslik" => $criteria['acCriteriaName'],
            "kod" => $criteria['acCategoryCode'],
            "puan" => $criteria['acCriteriaScore'],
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
            "baslik" => $criteria['acCriteriaName'],
            "kod" => $criteria['acCategoryCode'],
            "puan" => $criteria['acCriteriaScore'],
            "tablo" => $criteria['uaiRelationRecordTableName'],
            "tabloIcerikId" => $criteria['uaiRelationRecordId'],
            "tabloIcerikDosya" => $criteria['uaiRelationFile'],
        );
    }
}


$staffApplicationsCriterias = $db->from('tUserApplicationItems')
    ->join($criteriTableName, '%s.acId = tUserApplicationItems.uaiCriteriaId')
    ->where('uaiApplicationId', $data['uaId'])
    ->orderBy('uaiCriteriaId')
    ->all();
$html .= "<ul>";
$toplam = 0;
foreach ($icerik as $ana => $ana_veri) {
    $html .= "<li>" . $ana_baslik[$ana]['baslik'] . "</li>";
    $html .= "<ol>";
    foreach ($ana_veri as $bas => $baslik_veri) {
        $html .= "<li>" . $baslik[$ana][$bas]['baslik'] . "</li>";
        $html .= "<ol>";
        foreach ($baslik_veri as $ice => $icerik_veri) {
            if($icerik_veri['baslik'])
            {
                $html .= "<li>" . $icerik_veri['baslik'] . " | ".$icerik_veri['puan']. "</li>";
                $toplam = $toplam + $icerik_veri['puan'];
            }
            else
            {
                $html .= "<li>" . $alt_baslik[$ana][$bas][$ice]['baslik'] . "</li>";
                $html .= "<ol>";

                foreach ($icerik_veri as $ice3 => $veri3)
                {
                    $html .= "<li>" . $veri3['baslik'] . " | ".$veri3['puan']."</li>";
                    $toplam = $toplam + $veri3['puan'];
                }
                $html .= "</ol>";
            }
        }
        $html .= "</ol>";
    }
    $html .= "</ol>";
}
$html .= "</ul>";
//    var_dump($ana_baslik);
//    var_dump($baslik);
//    var_dump($alt_baslik);


?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Başvuru Detay</h1>
        <div class="page-header-actions">
        </div>
        <br>
        <b>Fakülte:</b> <?= $allApplications['facultyName'] ?> | <b>A.B.D.:</b> <?= $allApplications['ABDName'] ?> | <b>Kadro Tipi:</b> <?= $allApplications['staffTitle'] ?>
    </div>
    <div class="page-content">
        <?php
            echo "<pre>";

        var_dump($icerik);
        var_dump($icerik);
            echo "</pre>";
        ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="panel">
                    <header class="panel-heading">
                        <div class="panel-actions"></div>
                        <h3 class="panel-title">Kriterler</h3>
                    </header>
                    <div class="panel-body">
                        <?= $html ?>
                        Toplam Puan : <?= $toplam ?>
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Kriter</th>
                                <th>İlişkili Kayıt</th>
                                <th>Puan</th>
                                <th>İşlem</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 1;
                            foreach ($allApplications['records'] as $record):
                                $criteriaString = '';
                                foreach ($record['criteriaInfo'] as $criteria):
                                    $criteriaString .= $criteria['code'].'-'.$criteria['name'].' / ';
                                endforeach;
                                $criteriaString = substr($criteriaString, 0,-3);
                                ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= $criteriaString ?></td>
                                    <td><?= $record['content'] ?></td>
                                    <td><?= $record['score'] ?></td>
                                    <td><button class="btn btn-xs btn-round btn-danger" onclick="deleteUserApplicationItem(<?= $record['applicationItemId'] ?>)" data-toggle="tooltip" data-placement="top" title="Sil"><i class="fa fa-times"></i></button></td>
                                </tr>
                                <?php
                                $i++;
                                $totalScore += $record['score'];
                            endforeach;
                            ?>
                            </tbody>
                        </table>
                        <span class="float-right"><b>Toplam Başvuru Puanı:</b> <?= $totalScore ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
