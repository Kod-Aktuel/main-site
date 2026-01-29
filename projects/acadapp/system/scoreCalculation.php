<?php

/*
 * Alan Bilgileri
 * 1- Fen ve Mühendislik Bilimleri Alanı
 * 2- Sosyal Bilimler Alanı
 * 3- Sağlık Bilimleri Alanı
 *
 * Kadro Ünvan Tipleri
 * 1 Dr. Öğr. Üyesi
 * 2 Dr. Öğr. Üyesi (Yeniden)
 * 3 Doç. Dr.
 * 4 Prof. Dr.
 */
$criteriaTerms[1][1]['terms'] = array(
    'Makalelerden en az 40 puan alınmalı',
    '0 ve 2 bölgelerinden en az 100 puan alınmalı'
);
$criteriaTerms[1][2]['terms'] = [
    'SCI-E, SSCI veya AHCI kapsamındaki dergilerde yayınlanan iki tam metin makale',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) görev alması',
    '0+1+2+3 bölgelerinden toplam 60 puan, 4+5+6+7 bölgelerinden 60 puan olmak üzere toplam 120 puan alınması gerekir'
];
$criteriaTerms[1][3]['terms'] = [
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 30 puan alması gerekir',
    'Doçentlik havuz puanından olmak üzere toplam 100 puan alınması gerekir'
];
$criteriaTerms[1][4]['terms'] = [
    'Makalelerden en az 60 puan alınmalı',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 40 puan alması gerekir',
    '7. bölgeden en az 30 puan alınmalı',
    'Tüm bölgelerden toplam 250 puan alınmalı',
];
$criteriaTerms[2][1]['terms'] = [
    'Makalelerden en az 30 puan alınmalı',
    '0 ve 2 bölgelerinden en az 100 puan alınmalı'
];
$criteriaTerms[2][2]['terms'] = [
    'SCI-E, SSCI veya AHCI kapsamındaki dergilerde yayınlanan bir tam metin makale',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) görev alması',
    '0+1+2+3 bölgelerinden toplam 60 puan, 4+5+6+7 bölgelerinden 60 puan olmak üzere toplam 120 puan alınması gerekir'
];
$criteriaTerms[2][3]['terms'] = [
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 20 puan alması gerekir',
    'Doçentlik havuz puanından olmak üzere toplam 80 puan alınması gerekir'
];
$criteriaTerms[2][4]['terms'] = [
    'Makalelerden en az 30 puan alınmalı',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 20 puan alması gerekir',
    '7. bölgeden en az 20 puan alınmalı',
    'Tüm bölgelerden toplam 200 puan alınmalı',
];
$criteriaTerms[3][1]['terms'] = [
    'Makalelerden en az 30 puan alınmalı',
    '0 ve 2 bölgelerinden en az 100 puan alınmalı'
];
$criteriaTerms[3][2]['terms'] = [
    'SCI-E, SSCI veya AHCI kapsamındaki dergilerde yayınlanan bir tam metin makale',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) görev alması',
    '0+1+2+3 bölgelerinden toplam 60 puan, 4+5+6+7 bölgelerinden 60 puan olmak üzere toplam 120 puan alınması gerekir'
];
$criteriaTerms[3][3]['terms'] = [
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 20 puan alması gerekir',
    'Doçentlik havuz puanından olmak üzere toplam 80 puan alınması gerekir'
];
$criteriaTerms[3][4]['terms'] = [
    'Makalelerden en az 30 puan alınmalı',
    'Adayın ulusal ya da uluslararası AR-GE projelerinde (devam eden veya sonuçlanan) yürütücülük yapması gerekir ve bu projelerden en az 20 puan alması gerekir',
    '01.03, 01.04, 06.05 ve 06.08 alanlarından en az 20 puan alınmalı',
    '7. bölgeden en az 20 puan alınmalı',
    'Tüm bölgelerden toplam 200 puan alınmalı',
];

$totalApplicationScore = 0;
$sectionScore00 = 0;
$sectionScore01 = 0;
$sectionScore02 = 0;
$sectionScore03 = 0;
$sectionScore04 = 0;
$sectionScore05 = 0;
$sectionScore06 = 0;
$sectionScore07 = 0;
$projectScore = 0;
$articleScore = 0;
$articleCount = 0;
$bookScore = 0;
$designScore = 0;
$artisticActivityScore = 0;
$sciSsciAhciEsciIndexingArticleCount = 0;
$articleCountStr = '';
$singleScoreStr = '';

/*
 Bu fonksiyonun amacı, kriter tablosundaki her bir bölgenin puanını ayrı ayrı hesaplamak.
 Örneğin 00 bölgesinin ve 02 bölgesinin puanını ayrı ayrı hesaplayabiliriz bununla.
 */
function mainSectionScoreCalculation($mainSectionCode, $score){
    global $sectionScore00, $sectionScore01, $sectionScore02, $sectionScore03, $sectionScore04, $sectionScore05, $sectionScore06, $sectionScore07, $db;
    switch ($mainSectionCode){
        case '00':
            $sectionScore00 += $score;
            break;

        case '01':
            $sectionScore01 += $score;
            break;

        case '02':
            $sectionScore02 += $score;
            break;

        case '03':
            $sectionScore03 += $score;
            break;

        case '04':
            $sectionScore04 += $score;
            break;

        case '05':
            $sectionScore05 += $score;
            break;

        case '06':
            $sectionScore06 += $score;
            break;

        case '07':
            $sectionScore07 += $score;
            break;
    }
}

/*
 Bu fonksiyon yardımıyla kriterlerde istenilen puanların hesaplamasını yapıyoruz.
 */
function scoreCalculation($tableName, $dbRecord, $recordScore, $recordMaxScore, $userId, $departmentId, $academicTitleId, $inputContent, $criteriaCode){
    global $totalApplicationScore, $projectScore, $articleScore, $articleCount, $bookScore, $designScore, $artisticActivityScore, $db, $sciSsciAhciEsciIndexingArticleCount;
    switch ($tableName){
        case 'tProjects':
            if($academicTitleId == 3 || $academicTitleId == 4){
                $getProjects = $db->from('tProjects')
                                  ->where('pId',$dbRecord)
                                  ->first();

                if($getProjects['pUserRole'] == 'Yürütücü'){
                    $projectScore += $recordScore;
                    $totalApplicationScore += $recordScore;
                    $sectionScore = $recordScore;
                }else{
                    $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Seçtiğiniz projede yürütücü olmadığınız için puan alamazsınız!"></i>';
                }
            }else{
                $projectScore += $recordScore;
                $totalApplicationScore += $recordScore;
                $sectionScore = $recordScore;
            }
            break;

        case 'tProceedings':
            $articleAuthors = $db->from('tProceedings')
                ->join('tProceedingAuthorRelation','%s.parArticleId = %s.pProceedId')
                ->join('tProceedingAuthors','%s.paId = tProceedingAuthorRelation.parAuthorId')
                ->join('tUsers','%s.uYokId = tProceedingAuthors.paAuthorYOKId')
                ->where('uId',$userId)
                ->where('pId',$dbRecord)
                ->first();

            $allArticleAuthorsCount = $db->from('tProceedings')
                ->join('tProceedingAuthorRelation','%s.parArticleId = %s.pProceedId')
                ->where('pId',$dbRecord)
                ->all();

            if($allArticleAuthorsCount){
                switch ($articleAuthors['parAuthorOrder']){
                    // sistemde sorumlu yazar dışındaki yazarları 1., 2., 3. .... diye tutuyoruz. Aslında arayüzde 2. sırada görünen yazar veri tabanında normal yazarlar içerisindeki 1. yazar oluyor.
                    // o yüzden case'i 1'den başlatıyoruz.
                    case 1:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.2);
                        break;

                    case 2:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.1);
                        break;

                    case 3:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.05);
                        break;

                    default:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount));
                        break;
                }
                $totalApplicationScore += $singleScore;
                $sectionScore = round($singleScore,1);
            }else{
                $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Puan hesabı için bu bildirinin yazar bilgisini girmelisiniz."></i>';
            }
            break;

        case 'tBooks':
            $articleAuthors = $db->from('tBooks')
                ->join('tBookAuthorRelation','%s.barArticleId = %s.bBookId')
                ->join('tBookAuthors','%s.baId = tBookAuthorRelation.barAuthorId')
                ->join('tUsers','%s.uYokId = tBookAuthors.baAuthorYOKId')
                ->where('uId',$userId)
                ->where('bId',$dbRecord)
                ->first();

            $allArticleAuthorsCount = $db->from('tBooks')
                ->join('tBookAuthorRelation','%s.barArticleId = %s.bBookId')
                ->where('bId',$dbRecord)
                ->all();

            if($allArticleAuthorsCount){
                switch ($articleAuthors['barAuthorOrder']){
                    // sistemde sorumlu yazar dışındaki yazarları 1., 2., 3. .... diye tutuyoruz. Aslında arayüzde 2. sırada görünen yazar veri tabanında normal yazarlar içerisindeki 1. yazar oluyor.
                    // o yüzden case'i 1'den başlatıyoruz.
                    case 1:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.2);
                        break;

                    case 2:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.1);
                        break;

                    case 3:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.05);
                        break;

                    default:
                        $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount));
                        break;
                }
                $totalApplicationScore += $singleScore;
                $sectionScore = round($singleScore,1);
            }else{
                $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Puan hesabı için bu kitabın yazar bilgisini girmelisiniz."></i>';
            }

//            $bookScore += $recordScore;
//            $totalApplicationScore += $recordScore;
//            $sectionScore = $recordScore;
            break;

        case 'tDesign':
            $designScore += $recordScore;
            $totalApplicationScore += $recordScore;
            $sectionScore = $recordScore;
            break;

        case 'tArtisticActivity':
            $artisticActivityScore += $recordScore;
            $totalApplicationScore += $recordScore;
            $sectionScore = $recordScore;
            break;

        case 'tArticles':
            $articleAuthors = $db->from('tArticles')
                ->join('tArticleAuthorRelation','%s.aarArticleId = %s.articleId')
                ->join('tArticleAuthors','%s.aaId = tArticleAuthorRelation.aarAuthorId')
                ->join('tUsers','%s.uYokId = tArticleAuthors.aaAuthorYOKId')
                ->where('uId',$userId)
                ->where('aId',$dbRecord)
                ->first();

            if($articleAuthors['aType'] == 'SCI-Expanded' || $articleAuthors['aType'] == 'SSCI' || $articleAuthors['aType'] == 'AHCI' || $articleAuthors['aType'] == 'ESCI')
                $sciSsciAhciEsciIndexingArticleCount++;

            $allArticleAuthorsCount = $db->from('tArticles')
                                         ->join('tArticleAuthorRelation','%s.aarArticleId = %s.articleId')
                                         ->where('aId',$dbRecord)
                                         ->all();

            if($allArticleAuthorsCount){
                // kişi makalede sorumlu yazar ise
                if($articleAuthors['aarAuthorType'] == 1 || $articleAuthors['aarAuthorOrder'] == 1){
                    $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.2);
                }else{
                    // sorumlu yazar değilse buraya bakıyoruz
                    switch ($articleAuthors['aarAuthorOrder']){
                        // sistemde sorumlu yazar dışındaki yazarları 1., 2., 3. .... diye tutuyoruz. Aslında arayüzde 2. sırada görünen yazar veri tabanında normal yazarlar içerisindeki 1. yazar oluyor.
                        // o yüzden case'i 1'den başlatıyoruz.
                        case 2:
                            $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.1);
                            break;

                        case 3:
                            $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount)) + ($recordScore * 0.05);
                            break;

                        default:
                            $singleScore = ((1.4 * $recordScore) / count($allArticleAuthorsCount));
                            break;
                    }
                }
                $articleCount++;
                $articleScore += round($singleScore,1);
                $totalApplicationScore += round($singleScore,1);
                $sectionScore = round($singleScore,1);
            }else{
                $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Puan hesabı için bu makalenin yazar bilgisini girmelisiniz."></i>';
            }

            break;

        case 'tCourses':
            $courseInfo = $db->from('tCourses')->where('cId',$dbRecord)->first();

            if($courseInfo['cCredit'])
                $sectionScore = $courseInfo['cCredit'] * $recordScore;
            else
                $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Puan hesabı için bu dersin kredi bilgisini girmelisiniz."></i>';

            $totalApplicationScore += round($sectionScore,1);
            break;

        case 'tAdminExperience':
            $adminExperienceInfo = $db->from('tAdminExperience')->where('adeId',$dbRecord)->first();

            // burada getMountCountBetweenTwoDates fonksiyonu ile görevin başlangıç ve bitiş tarihleri arasında kaç ay olduğunu bulup bunu 12'ye bölüyoruz ve floor ile tam sayı kısmını alıp kriter puanı ile çarpıyoruz.
            // eğer kişi bitiş tarihini yazmamışsa bugünün tarihini baz alıyoruz.
            if($adminExperienceInfo['adeStartDate']){
                if($adminExperienceInfo['adeEndDate'])
                    $sectionScore = (floor(getMountCountBetweenTwoDates($adminExperienceInfo['adeStartDate'],$adminExperienceInfo['adeEndDate'])/12)) * $recordScore;
                else
                    $sectionScore = (floor(getMountCountBetweenTwoDates($adminExperienceInfo['adeStartDate'],date('d-m-Y'))/12)) * $recordScore;
            }else
                $sectionScore = '<i class="fa fa-exclamation-circle" style="font-size: 18pt; color:red;" data-toggle="tooltip" data-placement="top" title="Puan hesabı için ilgili görevinizin başlangıç (ve eğer göreviniz bittiyse bitiş) tarihini İdari Görevler sayfasından girmeniz gerekmektedir."></i>';

            $totalApplicationScore += round($sectionScore,1);

            break;

        default:
            if($criteriaCode == '02.14.01'){
                $sectionScore = round($recordScore*$inputContent,1);
                $totalApplicationScore += $sectionScore;
            }elseif($criteriaCode == '02.14.02'){
                $calculatedScore = round($recordScore*$inputContent,1);
                if($calculatedScore >= $recordMaxScore)
                    $sectionScore = $recordMaxScore;
                else
                    $sectionScore = $calculatedScore;
                $totalApplicationScore += $sectionScore;
            }else{
                $totalApplicationScore += $recordScore;
                $sectionScore = $recordScore;
            }
            break;
    }

    return $sectionScore;
}


function scoreValidationControl($departmentId, $academicTitleId){
    global $sectionScore00, $sectionScore01, $sectionScore02, $sectionScore03, $sectionScore04, $sectionScore05, $sectionScore06, $sectionScore07, $db;
    global $totalApplicationScore, $projectScore, $articleScore, $articleCount, $bookScore, $designScore, $artisticActivityScore, $criteriaTerms, $sciSsciAhciEsciIndexingArticleCount;

    switch ($departmentId){
        case 1:
            /* switch başlangıç */
            switch ($academicTitleId){
                case 1:
                    if($articleScore >= 40)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if(($sectionScore00 + $sectionScore02) >= 100)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 2:
                    if($sciSsciAhciEsciIndexingArticleCount >= 2)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 0)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if(($sectionScore00 + $sectionScore01 + $sectionScore02 + $sectionScore03) >= 60 && ($sectionScore04 + $sectionScore05 + $sectionScore06 + $sectionScore07) >= 60)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;
                    break;

                case 3:
                    if($projectScore >= 30)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;


                    if($totalApplicationScore >= 100)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 4:
                    if($articleScore >= 60)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 40)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if($sectionScore07 >= 30)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;

                    if($totalApplicationScore >= 250)
                        $resultArray[3] = 1;
                    else
                        $resultArray[3] = 0;
                    break;
            }
            /* switch son */
            break;

        case 2:
            /* switch başlangıc */
            switch ($academicTitleId){
                case 1:
                    if($articleScore >= 40)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if(($sectionScore00 + $sectionScore02) >= 100)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 2:
                    if($sciSsciAhciEsciIndexingArticleCount >= 2)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 0)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if(($sectionScore00 + $sectionScore01 + $sectionScore02 + $sectionScore03) >= 60 && ($sectionScore04 + $sectionScore05 + $sectionScore06 + $sectionScore07) >= 60)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;
                    break;

                case 3:
                    if($projectScore >= 30)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;


                    if($totalApplicationScore >= 100)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 4:
                    if($articleScore >= 60)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 40)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if($sectionScore07 >= 30)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;

                    if($totalApplicationScore >= 250)
                        $resultArray[3] = 1;
                    else
                        $resultArray[3]  = 0;
                    break;
            }
            /* switch son */
            break;

        case 3:
            /* switch başlangıcı */
            switch ($academicTitleId){
                case 1:
                    if($articleScore >= 30)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if(($sectionScore00 + $sectionScore02) >= 100)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 2:
                    if($sciSsciAhciEsciIndexingArticleCount >= 1)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 0)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if(($sectionScore00 + $sectionScore01 + $sectionScore02 + $sectionScore03) >= 60 && ($sectionScore04 + $sectionScore05 + $sectionScore06 + $sectionScore07) >= 60)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;
                    break;

                case 3:
                    if($projectScore >= 20)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;


                    if($totalApplicationScore >= 80)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;
                    break;

                case 4:
                    if($articleScore >= 30)
                        $resultArray[0] = 1;
                    else
                        $resultArray[0] = 0;

                    if($projectScore >= 20)
                        $resultArray[1] = 1;
                    else
                        $resultArray[1] = 0;

                    if(($bookScore + $artisticActivityScore + $designScore) >= 20)
                        $resultArray[2] = 1;
                    else
                        $resultArray[2] = 0;

                    if($sectionScore07 >= 20)
                        $resultArray[3] = 1;
                    else
                        $resultArray[3] = 0;

                    if($totalApplicationScore >= 200)
                        $resultArray[4] = 1;
                    else
                        $resultArray[4] = 0;
                    break;
            }
            /* switch son */
            break;
    }

    $criteriaTerms[$departmentId][$academicTitleId]['result'] = $resultArray;
}
































