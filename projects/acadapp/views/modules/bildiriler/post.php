<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;

$functionName = $_SERVER["HTTP_FONKSIYON"];
$yoksis = new yoksisProfilBilgi;

switch ($functionName) {

    case 'getAllProceedingsFromDB':
        $allData = $db->from('tProceedings')
            ->where('pUserId', $_SESSION['uId'])
            ->all();
        $i = 1;

        foreach ($allData as $data){
            $articleAuthors = $db->from('tProceedingAuthors')
                ->leftJoin('tProceedingAuthorRelation', '%s.parAuthorId = %s.paId')
                ->where('parArticleId',$data['pProceedId'])
                ->all();

            $strAuthor = '';
            foreach ($articleAuthors as $author){
                $strAuthor .= $author['paAuthorNameSurname'].', ';
            }
            $strAuthor = $strAuthor != '' ? substr($strAuthor,0, -2) : '';

            $buttons ="<div class='dropdown'>
                        <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                        <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                            <button class='dropdown-item' onclick='openMdlAuthors(\"".encrypt($data['pProceedId'])."\")'> <i class='fa fa-users'></i> Yazarlar</button>
                            <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['pProceedId'])."\", \"".$data['pName']."\", \"".$data['pFile']."\", \"".$data['pParticipationFile']."\", this)'> <i class='fa fa-upload'></i>  Dosya Yükle</button>
                            <hr>
                            <button class='dropdown-item' onclick='deleteArticle(\"".encrypt($data['pProceedId'])."\", \"".$data['pName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                        </div>
                    </div>";


            $returnData[] = array(
                $i,
                $data['pName'],
                $strAuthor,
                $data['pPresentType'],
                $data['pActivity'],
                $data['pIssueType'],
                $data['pIssueDate'],
                $data['pScope'],
                $data['pScore'],
                $buttons
            );
            $i++;
        }

        $return[] = array(
            'type' => 'success',
            'title' => 'Başarılı',
            'info' => $returnData,
        );
        break;

    case 'getAllProceedingsFromWebService':
        $allData = $yoksis->getirBildiriler($_SESSION['uTCNo']);
        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tProceedings')
                    ->where('pProceedId',$data['bildiri_yayin_id'])
                    ->where('pUserId',$_SESSION['uId'])
                    ->first();

                if(!$control){
                    $insert = $db->insert('tProceedings')
                        ->set([
                            'pUserId' => $_SESSION['uId'],
                            'pProceedId' => $data['bildiri_yayin_id'],
                            'pAuthorYokId' => $data['bildiri_yazar_id'],
                            'pType' => $data['bildiri_tur'],
                            'pAuthors' => $data['bildiri_yazar'],
                            'pName' => $data['bildiri_ad'],
                            'pCountry' => $data['bildiri_ulke'],
                            'pActivity' => $data['bildiri_etkinlik'],
                            'pLang' => $data['bildiri_dil'],
                            'pField' => $data['bildiri_alan'],
                            'pPresentType' => $data['bildiri_sunum_turu'],
                            'pScope' => $data['bildiri_kapsam'],
                            'pIssueType' => $data['bildiri_basim_turu'],
                            'pIssueDate' => $data['bildiri_basim_tarihi'],
                            'pLink' => $data['bildiri_link'],
                            'pScore' => $data['bildiri_puan'],
                        ]);

                    if($insert)
                        $i++;
                    else{
                        var_dump($data['bildiri_yayin_id']);
                        die();
                    }
                }
            }

            if($i == 0){
                $return[] = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm bildirileriniz zaten sistemde mevcut.',
                );
            }else{
                $return[] = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane bildiriniz başarıyla sisteme eklendi.',
                );
            }

        }else{
            $return = array(
                'type' => 'warning',
                'title' => 'Veri Bulunamadı',
                'info' => 'YÖKSİS servisinde tarafınıza ait veri bulunamadı',
            );
        }
        break;

    case 'updateFile':
        $recordId = decrypt($_POST['recordId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/proceedingFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tProceedings')
                    ->where('pProceedId',$recordId)
                    ->set([
                        'pFile' => $file
                    ]);

                if($update){
                    if(file_exists($path.$pastFile))
                        unlink($path.$pastFile);

                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                        'fileName' => $file,
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }
        break;

    case 'updateParticipationFile':
        $recordId = decrypt($_POST['recordId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/proceedingFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tProceedings')
                    ->where('pProceedId',$recordId)
                    ->set([
                        'pParticipationFile' => $file
                    ]);

                if($update){
                    if(file_exists($path.$pastFile))
                        unlink($path.$pastFile);

                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                        'fileName' => $file,
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }
        break;

    case 'deleteFile':
        $recordId = decrypt($_POST['recordId']);
        $recordFile = $_POST['recordFile'];
        $recordFileType = $_POST['recordFileType'];
        $path = ROOT_PATH.'/files/proceedingFiles/';

        if($recordFileType == 'pFile'){
            $update = $db->update('tProceedings')
                ->where('pProceedId',$recordId)
                ->set([
                    'pFile' => ''
                ]);
        }elseif ($recordFileType == 'pParticipationFile'){
            $update = $db->update('tProceedings')
                ->where('pProceedId',$recordId)
                ->set([
                    'pParticipationFile' => ''
                ]);
        }

        if($update){
            if(file_exists($path.$recordFile))
                unlink($path.$recordFile);

            $return = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Dosya başarıyla silindi',
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Dosya silinemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;

    case 'getArticleAuthors':
        $articleId = decrypt($_POST['articleId']);

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // Kullanıcıların yazar bilgilerini sistem üzerinden eklemelerini bekliyoruz. Burada yaptığımz işlemde,
        // kullanıcılara o yayının yazar bilgilerini hatırlatmak. tArticles tablosunda yazar bilgileri string olarak
        // yer alıyor. Bu bilgileri kullanıcılara verip, ismi geçen yazarları sisteme eklemelerini sağlıyoruz.
        $authorNamesData = $db->from('tProceedings')
            ->where('pProceedId',$articleId)
            ->first();
        $authorNamesArr = explode(',',$authorNamesData['pAuthors']);
        $authorNames = '';
        foreach ($authorNamesArr as $item){
            $authorNames .= '<li>'.$item.'</li>';
        }
        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $authors = $db->from('tProceedingAuthorRelation')
            ->join('tProceedings', '%s.pProceedId = %s.parArticleId')
            ->join('tProceedingAuthors','%s.paId = %s.parAuthorId')
            ->where('pProceedId',$articleId)
            ->orderBy('parAuthorOrder')
            ->all();
        $table = '';
        $i = 1;
        foreach ($authors as $author){
            $table .= '<tr class="sortable-handle">';
            $table .= '<td><span>'.$i.'</span><input type="hidden" value="'.$author['parAuthorId'].'"></td>';
            $table .= '<td>'.$author['paAuthorTitle'].'</td>';
            $table .= '<td>'.$author['paAuthorNameSurname'].'</td>';
            $table .= '<td>'.$author['paAuthorDepart'].'</td>';
            $table .= '<td> <button type="button" class="btn btn-round btn-xs btn-danger" onclick="deleteArticleAuthor(\''.encrypt($articleId).'\', \''.encrypt($author["parAuthorId"]).'\', \''.$author["paAuthorNameSurname"].'\')"> <i class="fa fa-trash"></i> </button> </td>';
            $table .= '</tr>';
            $i++;
        }

        $return[] = array(
            'type' => 'success',
            'data' => $table,
            'authorNames' => $authorNames,
        );

        break;

    case 'getSuggestedAuthors':
        $articleId = decrypt($_POST['articleId']);

        //bu sorgu hem makalelerde hem de bildirilerde ortak çalışılan personelleri getiriyor
//        $suggestAuthors = $db->from('tArticles')
//            ->join('tUsers','tUsers.uId = tArticles.aUserId')
//            ->join('tProceedings','tProceedings.pUserId = tUsers.uId')
//            ->join('tArticleAuthorRelation aar', 'aar.aarArticleId = tArticles.articleId')
//            ->leftjoin('tProceedingAuthorRelation par', 'par.parArticleId = tProceedings.pProceedId')
//            ->join('tArticleAuthors', '%s.aaAuthorYOKId = aar.aarAuthorId')
//            ->leftjoin('tProceedingAuthors', '%s.paAuthorYOKId = par.parAuthorId')
//            ->where('uId',$_SESSION['uId'])
//            ->all();
        $suggestAuthors = $db->from('tProceedings')
            ->join('tUsers','%s.uId = %s.pUserId')
            ->join('tProceedingAuthorRelation', '%s.parArticleId = %s.pProceedId')
            ->leftJoin('tProceedingAuthors', '%s.paId = tProceedingAuthorRelation.parAuthorId')
            ->where('uId',$_SESSION['uId'])
            ->all();
        /*
        //bu sorgu sadece makalelerde ortak çalışılan personelleri getiriyor
        $suggestAuthors = $db->from('tArticles')
            ->join('tUsers','%s.uId = %s.aUserId')
            ->join('tArticleAuthorRelation', '%s.aarArticleId = %s.articleId')
            ->join('tArticleAuthors', '%s.aaAuthorYOKId = tArticleAuthorRelation.aarAuthorYokId')
            ->all();
        */

        $tableSuggest = '';
        $i = 1;
        $arr = [];
        foreach ($suggestAuthors as $key => $suggestAuthor){
            if(!array_key_exists($suggestAuthor['parAuthorId'], $arr)){
                $arr[$suggestAuthor['parAuthorId']] = $suggestAuthor['paAuthorNameSurname'];

                $tableSuggest .= '<tr>';
                $tableSuggest .= '<td>'.$i.'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['paAuthorTitle'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['paAuthorNameSurname'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['paAuthorDepart'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['paAuthorField'].'</td>';
                $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['paAuthorTitle'].'\',\''.$suggestAuthor['paAuthorNameSurname'].'\',\''.$suggestAuthor['paAuthorDepart'].'\',\''.$suggestAuthor['paAuthorField'].'\',\''.$suggestAuthor['paAuthorMail'].'\',\''.$suggestAuthor['paAuthorYOKId'].'\',this)"> <i class="fa fa-plus"></i> </button>';
//                if($suggestAuthor['paAuthorYOKId'])
//                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['paAuthorTitle'].'\',\''.$suggestAuthor['paAuthorNameSurname'].'\',\''.$suggestAuthor['paAuthorDepart'].'\',\''.$suggestAuthor['paAuthorField'].'\',\''.$suggestAuthor['paAuthorMail'].'\',\''.$suggestAuthor['paAuthorYOKId'].'\',this)"> <i class="fa fa-plus"></i> </button>';
//                else
//                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorManualToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['paAuthorTitle'].'\',\''.$suggestAuthor['paAuthorNameSurname'].'\',\''.$suggestAuthor['paAuthorMail'].'\',this)"> <i class="fa fa-plus"></i> </button>';
                $tableSuggest .= '</tr>';
                $i++;
            }
        }

        $return[] = array(
            'type' => 'success',
            'data' => $tableSuggest,
        );
        break;

    case 'searchAuthorFromYoksis':
        $yoksisAkademik = new yoksisAkademik;
        $searchWord = $_POST['searchWord'];
        $articleId = decrypt($_POST['articleId']);

        $data = $yoksisAkademik->getirAkademikYokTurler($searchWord);
        $data2 = $yoksisAkademik->getriAkademikAramaSonuclari($data[0]['ad'],$data[0]['adres']);

        $table = '';
        $i = 1;

//        $select = '<select id="slcAuthorId" class="form-control" required>';
//        $select .= '<option value="">Seçiniz</option>>';
//        foreach ($authorType as $type){
//            $select .= '<option value="'.$type['atId'].'">'.$type['atName'].'</option>>';
//        }
//        $select .= '</select>';
        foreach ($data2['icerik'] as $key => $item){

            $userYokId = explode('&authorId=',$item['adres']);
            $check = $db->from('tProceedingAuthorRelation')
                ->join('tProceedingAuthors','%s.paId = %s.parAuthorId')
                ->where('paAuthorYOKId',$userYokId[1])
                ->where('parArticleId',$articleId)
                ->first();
            if($check)
                $button = '<span class="badge badge-round badge-success"> <i class="fa fa-check"></i> Eklendi</span>';
            else
                $button = '<button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$item['unvan'].'\',\''.$item['adSoyad'].'\',\''.$item['birim'].'\',\''.$item['baslik'].'\',\''.$item['eposta'].'\',\''.$userYokId[1].'\',this)"> <i class="fa fa-plus"></i> </button>';

            $table .= '<tr>';
            $table .= '<td>'.$i.'</td>';
            $table .= '<td>'.$item['unvan'].'</td>';
            $table .= '<td>'.$item['adSoyad'].'</td>';
            $table .= '<td>'.$item['birim'].'</td>';
            $table .= '<td>'.$item['baslik'].'</td>';
            $table .= '<td>'.$button.'</td>';
            $table .= '</tr>';
            $i++;
        }

        $return[] = array(
            'type' => 'success',
            'data' => $table
        );
        break;

    case 'addArticleAuthorToDB':

        $authorCount = $db->from('tProceedingAuthorRelation')
            ->where('parArticleId', decrypt($_POST['articleId']))
            ->all();
        if($authorCount){
            $authorOrder = count($authorCount)+1;
        }else{
            $authorOrder = 1;
        }

        $check = $db->from('tProceedingAuthors')
            ->where('paAuthorYOKId',$_POST['authorYokId'])
            ->first();

        if($check){
            $insert2 = $db->insert('tProceedingAuthorRelation')
                ->set([
                    'parArticleId' => decrypt($_POST['articleId']),
                    'parAuthorId' => $check['paId'],
                    'parAuthorOrder' => $authorOrder,
                ]);

            if($insert2){
                $return[] = array(
                    'type' => 'success',
                );
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'tArticleAuthorRelation tablosuna veri yazılamadı'
                );
            }
        }else{
            $insert = $db->insert('tProceedingAuthors')
                        ->set([
                            'paAuthorTitle' => $_POST['authorTitle'],
                            'paAuthorNameSurname' => $_POST['authorNameSurname'],
                            'paAuthorDepart' => $_POST['authorDepart'],
                            'paAuthorField' => $_POST['authorField'],
                            'paAuthorMail' => $_POST['authorMail'],
                            'paAuthorYOKId' => $_POST['authorYokId'],
                        ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tProceedingAuthorRelation')
                    ->set([
                        'parArticleId' => decrypt($_POST['articleId']),
                        'parAuthorId' => $lastId,
                        'parAuthorOrder' => $authorOrder,
                    ]);

                if($insert2){
                    $return[] = array(
                        'type' => 'success',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'Başarısız',
                        'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                        'message' => 'tArticleAuthorRelation tablosuna veri yazılamadı'
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'tArticleAuthors tablosuna veri yazılamadı'
                );
            }
        }

        break;

    case 'deleteArticle':
        $articleId = decrypt($_POST['articleId']);

        $delete = $db->delete('tProceedings')
            ->where('pProceedId', $articleId)
            ->where('pUserId', $_SESSION['uId'])
            ->done();

        if($delete){
            $return[] = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Seçtiğiniz bildiri başarıyla silindi.',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Seçtiğiniz bildiri silinemedi. Lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'deleteArticleAuthor':
        $articleId = decrypt($_POST['articleId']);
        $authorId = decrypt($_POST['authorId']);

        $delete = $db->delete('tProceedingAuthorRelation')
            ->where('parAuthorId',$authorId)
            ->where('parArticleId',$articleId)
            ->done();

        if($delete){
            $return[] = array(
                'type' => 'success',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Yazar bilgisi silinemedi, lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'updateArticleAuthorsOrder':
        $articleAuthors = $_POST['articleAuthors'];
        $articleId = decrypt($_POST['articleId']);

        $i = 1;
        foreach ($articleAuthors as $articleAuthor){
            $update = $db->update('tProceedingAuthorRelation')
                ->where('parArticleId',$articleId)
                ->where('parAuthorId',$articleAuthor)
                ->set([
                    'parAuthorOrder' => $i
                ]);
            if($update)
                $i++;
            else{
                $flag = true;
                break;
            }
        }

        if(!$flag){
            $return[] = array(
                'type' => 'success',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Yazar sıralaması kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;

    case 'addManualArticleAuthorToDB':

        $authorCount = $db->from('tProceedingAuthorRelation')
            ->where('parArticleId', decrypt($_POST['articleId']))
            ->all();
        if($authorCount){
            $authorOrder = count($authorCount)+1;
        }else{
            $authorOrder = 1;
        }

        $check = $db->from('tProceedingAuthors')
            ->where('paAuthorMail',$_POST['authorMail'])
            ->first();

        if($check){
            $insert2 = $db->insert('tProceedingAuthorRelation')
                ->set([
                    'parArticleId' => decrypt($_POST['articleId']),
                    'parAuthorId' => $check['aaId'],
                    'parAuthorOrder' => $authorOrder,
                ]);

            if($insert2){
                $return[] = array(
                    'type' => 'success',
                );
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'tArticleAuthorRelation tablosuna veri yazılamadı'
                );
            }
        }else{
            $insert = $db->insert('tProceedingAuthors')
                ->set([
                    'paAuthorTitle' => $_POST['authorTitle'],
                    'paAuthorNameSurname' => $_POST['authorNameSurname'],
                    'paAuthorMail' => $_POST['authorMail'],
                    'paAuthorDataSource' => 'Manuel',
                ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tProceedingAuthorRelation')
                    ->set([
                        'parArticleId' => decrypt($_POST['articleId']),
                        'parAuthorId' => $lastId,
                        'parAuthorOrder' => $authorOrder,
                    ]);

                if($insert2){
                    $return[] = array(
                        'type' => 'success',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'Başarısız',
                        'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                        'message' => 'tArticleAuthorRelation tablosuna veri yazılamadı'
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'tArticleAuthors tablosuna veri yazılamadı'
                );
            }
        }

        break;
}

echo json_encode($return);