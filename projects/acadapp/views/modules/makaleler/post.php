<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksis = new yoksisProfilBilgi;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getArticleInfos':
        $articleId = decrypt($_POST['articleId']);
//        var_dump($articleId);
//        die();
        $articleInfos = $db->from('tArticles')
                           ->where('articleId', $articleId)
                           ->first();

        if($articleInfos){
            $return[] = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => $articleInfos,
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi, lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'updateArticle':
        $articleId = decrypt($_POST['articleId']);
        $update = $db->update('tArticles')
                     ->where('articleId',$articleId)
                     ->set([
                        'aDate' => $_POST['aDate'],
                        'aLang' => $_POST['aLang'],
                        'aJournal' => $_POST['aJournal'],
                        'aUrl' => $_POST['aUrl'],
                     ]);
        if($update){
            $return[] = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Yayın bilgileri başarıyla güncellendi',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Bilgiler güncellenemedi. Lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'getAllDocumentsFromDB':
        $allData = $db->from('tArticles')
                      ->where('aUserId', $_SESSION['uId'])
                      ->all();

        $i = 1;
        foreach ($allData as $data){
            $strAuthor = '';

            if($data['articleId']){
                $articleAuthors = $db->from('tArticleAuthors')
                    ->leftJoin('tArticleAuthorRelation', '%s.aarAuthorId = %s.aaId')
                    ->where('aarArticleId',$data['articleId'])
                    ->all();


                foreach ($articleAuthors as $author){
                    $strAuthor .= $author['aaAuthorNameSurname'].', ';
                }
                $strAuthor = $strAuthor != '' ? substr($strAuthor,0, -2) : '';
            }

            $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlUpdateArticle(\"".encrypt($data['articleId'])."\", \"".$data['aName']."\", this)'> <i class='fa fa-pencil'></i> Düzenle</button>
                                <button class='dropdown-item' onclick='openMdlReferer(\"".encrypt($data['articleId'])."\", \"".$data['aName']."\", this)'> <i class='fa fa-paperclip'></i> Atıf Sayısı</button>
                                <button class='dropdown-item' onclick='openMdlAuthors(\"".encrypt($data['articleId'])."\")'> <i class='fa fa-users'></i> Yazarlar</button>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['articleId'])."\", \"".$data['aName']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteArticle(\"".encrypt($data['articleId'])."\", \"".$data['aName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";

            $returnData[] = array(
                $i,
                $data['aName'],
                $strAuthor,
                $data['aType'],
                $data['aJournal'],
                $data['aDate'],
                $data['aLang'],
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

    case 'uploadFile':
        $articleId = decrypt($_POST['articleId']);
        $path = ROOT_PATH.'/files/articleFiles/';
        $updateArray = array();

        if($_FILES['articleFile']){
            $file = uploadFileToPath($path, $_FILES["articleFile"]);

            if($file){
                $insert = $db->update('tArticles')
                             ->where('articleId',$articleId)
                             ->set([
                                 'aFile' => $file
                             ]);

                if($insert){
                    $return[] = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'İşlem başarılı',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }

        break;

    case 'uploadExcelFile':
        $path = ROOT_PATH.'/files/importedExcelFiles/';
        $updateArray = array();

        if($_FILES['excelFile']){
            $file = uploadFileToPath($path, $_FILES["excelFile"]);

            if($file){
                $fileContent = fopen($path.$file,'r');
                $i = 0;
                $n = 1;
                while(($csv = fgetcsv($fileContent, 1000, ",")) !== false){
                    //var_dump($csv);
                    // gelen excel dosyalarında ilk satırda kolon isimleri olduğu için ilk satırı atlıyoruz. Diğer satırları insert ediyoruz.
                    if($n != 1){
                        $control = $db->from('tArticles')
                            ->where('articleId',$csv[0])
                            ->where('aUserId',$_SESSION['uId'])
                            ->first();

                        if(!$control){
                            $insert = $db->insert('tArticles')
                                ->set([
                                    'articleId' => $csv[0],
                                    'aName' => $csv[1],
                                    'aAuthor' => $csv[5],
                                    'aType' => $csv[6],
                                    'aJournal' => $csv[4],
                                    'aDate' => $csv[2],
                                    'aNumber' => $csv[9],
                                    'aUserId' => $_SESSION['uId'],
                                ]);

                            if($insert)
                                $i++;
                        }
                    }
                    $n++;
                }
                if($i == 0){
                    $return = array(
                        'type' => 'warning',
                        'title' => 'Dikkat',
                        'info' => 'Tüm makaleleriniz zaten sistemde mevcut.',
                    );
                }else{
                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => $i.' tane makaleniz başarıyla sisteme eklendi.',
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
        $articleId = decrypt($_POST['articleId']);
        $fileName = $_POST['fileName'];
        $fileType = $_POST['fileType'];
        $path = ROOT_PATH.'/files/articleFiles/';

        switch ($fileType){
            case 'articleFile':
                $update = $db->update('tArticles')
                             ->where('articleId',$articleId)
                             ->set([
                                 'aFile' => ''
                             ]);
                break;
            case 'articleCover':
                $update = $db->update('tArticles')
                             ->where('articleId',$articleId)
                            ->set([
                                'aCoverFile' => ''
                            ]);
                break;
            case 'articleRefList':
                $update = $db->update('tArticles')
                            ->where('articleId',$articleId)
                            ->set([
                                'aRefListFile' => ''
                            ]);
                break;
        }

        if($update){
            if(file_exists($path.$fileName))
                unlink($path.$fileName);

            $return[] = array(
                'type' => 'success',
                'title' => 'İşlem Başarılı',
                'info' => 'Dosya başarıyla silindi',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Dosya silinemedi, lütfen daha sonra tekrar deneyiniz',
            );
        }

        break;

    case 'getArticleFiles':
        $articleId = decrypt($_POST['articleId']);

        $articleFiles = $db->from('tArticles')
                           ->where('articleId', $articleId)
                           ->first();

        if($articleFiles){
            $return[] = array(
                'type' => 'success',
                'aFile' => $articleFiles['aFile'],
                'aRefListFile' => $articleFiles['aRefListFile'],
                'aCoverFile' => $articleFiles['aCoverFile'],
                'fileUrl' => URL.'/files/articleFiles/',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'ifno' => 'Veriler getirilemedi',
            );
        }

        break;

    case 'updateArticleFile':
        $articleId = decrypt($_POST['articleId']);
        $pastArticleFile = $_POST['pastArticleFile'];
        $path = ROOT_PATH.'/files/articleFiles/';
        $updateArray = array();

        if($_FILES['articleFile']){
            $file = uploadFileToPath($path, $_FILES["articleFile"]);

            if($file){
                $update = $db->update('tArticles')
                             ->where('articleId',$articleId)
                             ->set([
                                 'aFile' => $file
                             ]);

                if($update){
                    if(file_exists($path.$pastArticleFile))
                        unlink($path.$pastArticleFile);

                    $return[] = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }

        break;

    case 'updateArticleCover':
        $articleId = decrypt($_POST['articleId']);
        $pastArticleCover = $_POST['pastArticleCover'];
        $path = ROOT_PATH.'/files/articleFiles/';
        $updateArray = array();

        if($_FILES['articleCover']){
            $file = uploadFileToPath($path, $_FILES["articleCover"]);

            if($file){
                $update = $db->update('tArticles')
                             ->where('articleId',$articleId)
                             ->set([
                                 'aCoverFile' => $file
                             ]);

                if($update){
                    if(file_exists($path.$pastArticleCover))
                        unlink($path.$pastArticleCover);

                    $return[] = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }

        break;

    case 'updateArticleRefList':
        $articleId = decrypt($_POST['articleId']);
        $pastArticleRefList = $_POST['pastArticleRefList'];
        $path = ROOT_PATH.'/files/articleFiles/';
        $updateArray = array();

        if($_FILES['articleRefersList']){
            $file = uploadFileToPath($path, $_FILES["articleRefersList"]);

            if($file){
                $update = $db->update('tArticles')
                             ->where('articleId',$articleId)
                             ->set([
                                 'aRefListFile' => $file
                             ]);

                if($update){
                    if(file_exists($path.$pastArticleRefList))
                        unlink($path.$pastArticleRefList);

                    $return[] = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Dosya başarıyla yüklendi.',
                    );
                }else{
                    $return[] = array(
                        'type' => 'error',
                        'title' => 'İşlem Başarısız',
                        'info' => 'Bilgiler kaydedilemedi, lütfen daha sonra tekrar deneyiniz',
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'İşlem Başarısız',
                    'info' => 'Dosya sunucuya yüklenemedi, lütfen daha sonra tekrar deneyiniz',
                );
            }
        }

        break;

    case 'getAllDocumentsFromWebService':
//        $allData = $yoksis->getirMakaleDetay($_SESSION['uTCNo']);
        $allData = $yoksis->getirMakaleler($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tArticles')
                              ->where('articleId',$data['yayin_id'])
                            ->where('aUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tArticles')
                                ->set([
                                    'articleId' => $data['yayin_id'],
                                    'aName' => $data['yayin_ad'],
                                    'aAuthor' => $data['yayin_yazar'],
                                    'aType' => $data['yayin_tur'],
                                    'aJournal' => $data['yayin_dergi'],
                                    'aDate' => $data['yayin_yil'],
                                    'aLang' => $data['yayin_dil'],
                                    'aIssn' => $data['yayin_issn'],
                                    'aDoi' => $data['yayin_doi'],
                                    'aUrl' => $data['yayin_url'],
                                    'aNumber' => $data['yayin_sayi'],
                                    'aUserId' => $_SESSION['uId'],
                                ]);

                    if($insert)
                        $i++;
                }
            }
            if($i == 0){
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm makaleleriniz zaten sistemde mevcut.',
                );
            }else{
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane makaleniz başarıyla sisteme eklendi.',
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

    case 'getArticleReferer':
        $articleId = decrypt($_POST['articleId']);

        $infos = $db->from('tArticles')
                    ->where('articleId',$articleId)
                    ->first();

        if($infos){
            $return[] = array(
              'type' => 'success',
              'aRefCountSCIbefore' => $infos['aRefCountSCIbefore'],
              'aRefCountSCIafter' => $infos['aRefCountSCIafter'],
              'aRefCountNotSCIbefore' => $infos['aRefCountNotSCIbefore'],
              'aRefCountNotSCIafter' => $infos['aRefCountNotSCIafter'],
              'aRefCountNationalJournalbefore' => $infos['aRefCountNationalJournalbefore'],
              'aRefCountNationalJournalafter' => $infos['aRefCountNationalJournalafter'],
            );
        }else{
            $return[] = array(
              'type' => 'error',
              'title' => 'Hata Oluştu',
              'info' =>  'Atıf bilgileri getirilemedi. Lütfen daha sonra tekrar deneyiniz'
            );
        }
        break;

    case 'updateArticleReferer':
        $articleId = decrypt($_POST['articleId']);

        $update = $db->update('tArticles')
                     ->where('articleId',$articleId)
                     ->set([
                         'aRefCountSCIbefore' => $_POST['aRefCountSCIbefore'],
                         'aRefCountSCIafter' => $_POST['aRefCountSCIafter'],
                         'aRefCountNotSCIbefore' => $_POST['aRefCountNotSCIbefore'],
                         'aRefCountNotSCIafter' => $_POST['aRefCountNotSCIafter'],
                         'aRefCountNationalJournalbefore' => $_POST['aRefCountNationalJournalbefore'],
                         'aRefCountNationalJournalafter' => $_POST['aRefCountNationalJournalafter'],
                     ]);

        if($update){
            $return[] = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => 'Yayın atıf bilgileri başarıyla güncellendi',
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Bilgiler güncellenemedi. Lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'deleteArticle':
        $articleId = decrypt($_POST['articleId']);
        $deleteConfirm = $_POST['deleteConfirm'];

        $check = $db->from('tUserApplicationItems')
            ->join('tUserApplicationForms','%s.uafId = %s.uaiApplicationFormId')
            ->join('tAcademicTitles','%s.atId = tUserApplicationForms.uafAcademicTitleId')
            ->join('tDepartmentArea','%s.daId = tUserApplicationForms.uafDepartmentAreaId')
            ->join('tArticles','%s.aId = tUserApplicationItems.uaiRelationRecordId')
            ->where('uaiRelationRecordTableName','tArticles')
            ->where('articleId',$articleId)
            ->first();

        if($check){
            $aId = $check['aId'];

            if($deleteConfirm == 'true'){
                $delete = $db->delete('tArticles')
                    ->where('articleId', $articleId)
                    ->done();

                if($delete){
                    $deleteArticleAuthorRelations = $db->delete('tArticleAuthorRelation')
                        ->where('aarArticleId', $articleId)
                        ->done();

                    $deleteApplicationFormItem = $db->delete('tUserApplicationItems')
                        ->where('uaiRelationRecordTableName','tArticles')
                        ->where('uaiRelationRecordId',$aId)
                        ->done();

                    $return = array(
                        'type' => 'success',
                        'title' => 'İşlem Başarılı',
                        'info' => 'Kayıt başarıyla silindi.',
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'Hata Oluştu',
                        'info' => 'Kayıt silinemedi, lütfen daha sonra tekrar deneyiniz.',
                    );
                }
            }else{
                $return = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Silmeye çalıştığınız bu kayıt, '.$check['daName'].' alanında '.$check['atName'].' kadro tipinde '.tarihDonusturDBdenHTMLye($check['uafCreateDate']).' tarihinde oluşturduğunuz başvuru formunda kullanılmaktadır. Eğer silerseniz, ilgili kayıt başvuru formunuzdan da silinecektir. Yine de silmek istiyor musunuz?',
                );
            }
        }else{
            $delete = $db->delete('tArticles')
                ->where('articleId', $articleId)
                ->done();

            if($delete){
                $deleteArticleAuthorRelations = $db->delete('tArticleAuthorRelation')
                    ->where('aarArticleId', $articleId)
                    ->done();

                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Seçtiğiniz yayın başarıyla silindi.',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Seçtiğiniz yayın silinemedi. Lütfen daha sonra tekrar deneyiniz.',
                );
            }
        }

        break;

    case 'getSuggestedAuthors':
        $articleId = decrypt($_POST['articleId']);

        $suggestAuthors = $db->from('tArticles')
                            ->join('tUsers','%s.uId = %s.aUserId')
                            ->join('tArticleAuthorRelation', '%s.aarArticleId = %s.articleId')
                            ->leftJoin('tArticleAuthors', '%s.aaId = tArticleAuthorRelation.aarAuthorId')
                            ->where('uId',$_SESSION['uId'])
                            ->all();


        $authorType = $db->from('tAuthorType')
            ->all();
        $tableSuggest = '';
        $i = 1;
        $arr = [];
        foreach ($suggestAuthors as $key => $suggestAuthor){

            if(!array_key_exists($suggestAuthor['aarAuthorId'], $arr)){
                $arr[$suggestAuthor['aarAuthorId']] = $suggestAuthor['aaAuthorNameSurname'];

                $tableSuggest .= '<tr>';
                $tableSuggest .= '<td>'.$i.'</td>';
                $tableSuggest .= '<td>';
                $select = '<select id="slcSuggestAuthorTypeId'.$key.'" class="form-control" style="width:90px">';
                $select .= '<option value="">Seçiniz</option>>';
                foreach ($authorType as $type){
                    $selected = $type['atId'] == 2 ? 'selected' : null;
                    $select .= '<option value="'.$type['atId'].'" selected="'.$selected.'">'.$type['atName'].'</option>>';
                }
                $select .= '</select>';
                $tableSuggest .= $select;
                $tableSuggest .= '</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['aaAuthorTitle'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['aaAuthorNameSurname'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['aaAuthorDepart'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['aaAuthorField'].'</td>';
                if($suggestAuthor['aaAuthorYOKId'])
                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['aaAuthorTitle'].'\',\''.$suggestAuthor['aaAuthorNameSurname'].'\',\''.$suggestAuthor['aaAuthorDepart'].'\',\''.$suggestAuthor['aaAuthorField'].'\',\''.$suggestAuthor['aaAuthorMail'].'\',\''.$suggestAuthor['aaAuthorYOKId'].'\',this)"> <i class="fa fa-plus"></i> </button>';
                else
                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorManualToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['aaAuthorTitle'].'\',\''.$suggestAuthor['aaAuthorNameSurname'].'\',\''.$suggestAuthor['aaAuthorMail'].'\',this)"> <i class="fa fa-plus"></i> </button>';
                $tableSuggest .= '</tr>';
                $i++;
            }
        }

//        var_dump($arr);
//        die();
        $return[] = array(
            'type' => 'success',
            'data' => $tableSuggest,
        );
        break;

    case 'getArticleAuthors':
        $articleId = decrypt($_POST['articleId']);

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
        // Kullanıcıların yazar bilgilerini sistem üzerinden eklemelerini bekliyoruz. Burada yaptığımz işlemde,
        // kullanıcılara o yayının yazar bilgilerini hatırlatmak. tArticles tablosunda yazar bilgileri string olarak
        // yer alıyor. Bu bilgileri kullanıcılara verip, ismi geçen yazarları sisteme eklemelerini sağlıyoruz.
        $authorNamesData = $db->from('tArticles')
                              ->where('articleId',$articleId)
                              ->first();
        $authorNamesArr = explode(',',$authorNamesData['aAuthor']);
        $authorNames = '';
        foreach ($authorNamesArr as $item){
            $authorNames .= '<li>'.$item.'</li>';
        }
        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $authors = $db->from('tArticleAuthorRelation')
                      ->join('tArticles', '%s.articleId = %s.aarArticleId')
                      ->leftJoin('tArticleAuthors','%s.aaId = %s.aarAuthorId')
                      ->join('tAuthorType','%s.atId = %s.aarAuthorType')
                      ->where('articleId',$articleId)
                      ->where('aUserId',$_SESSION['uId'])
                      ->orderBy('aarAuthorOrder')
                      ->all();

        $table = '';
        $i = 1;
        //<i class="icon wb-list " aria-hidden="true"></i>
        foreach ($authors as $author){
            $table .= '<tr class="sortable-handle">';
            $table .= '<td><span>'.$i.'</span><input type="hidden" name="authorId" value="'.encrypt($author['aarAuthorId']).'"><input type="hidden" name="authorType" value="'.encrypt($author['aarAuthorType']).'"></td>';
            $table .= '<td>'.$author['atName'].'</td>';
            $table .= '<td>'.$author['aaAuthorTitle'].'</td>';
            $table .= '<td>'.$author['aaAuthorNameSurname'].'</td>';
            $table .= '<td>'.$author['aaAuthorDepart'].'</td>';
            $table .= '<td> <button type="button" class="btn btn-round btn-xs btn-danger" onclick="deleteArticleAuthor(\''.encrypt($articleId).'\', \''.encrypt($author["aarAuthorYokId"]).'\', \''.$author["aaAuthorNameSurname"].'\')"> <i class="fa fa-trash"></i> </button> </td>';
            $table .= '</tr>';
            $i++;
        }

        $return[] = array(
            'type' => 'success',
            'data' => $table,
            'authorNames' => $authorNames,
        );

        break;

    case 'searchAuthorFromYoksis':
        $searchWord = $_POST['searchWord'];
        $articleId = decrypt($_POST['articleId']);

        $data = $yoksisAkademik->getirAkademikYokTurler($searchWord);
        $data2 = $yoksisAkademik->getriAkademikAramaSonuclari($data[0]['ad'],$data[0]['adres']);

        $table = '';
        $i = 1;

        $authorType = $db->from('tAuthorType')
                         ->all();

//        $select = '<select id="slcAuthorId" class="form-control" required>';
//        $select .= '<option value="">Seçiniz</option>>';
//        foreach ($authorType as $type){
//            $select .= '<option value="'.$type['atId'].'">'.$type['atName'].'</option>>';
//        }
//        $select .= '</select>';
//        var_dump($data2['icerik']);
//        die();
        foreach ($data2['icerik'] as $key => $item){

            $userYokId = explode('&authorId=',$item['adres']);

            $check1 = $db->from('tArticleAuthors')->where('aaAuthorYOKId',$userYokId[1])->first();

            if($check1){
                $authorId = $check1['aaId'];
                $check2 = $db->from('tArticleAuthorRelation')
                    ->where('aarAuthorId',$authorId)
                    ->where('aarArticleId',$articleId)
                    ->first();
                if($check2)
                    $button = '<span class="badge badge-round badge-success"> <i class="fa fa-check"></i> Eklendi</span>';
                else
                    $button = '<button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$item['unvan'].'\',\''.$item['adSoyad'].'\',\''.$item['birim'].'\',\''.$item['baslik'].'\',\''.$item['eposta'].'\',\''.$userYokId[1].'\',this)"> <i class="fa fa-plus"></i> </button>';
            }else{
                $button = '<button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$item['unvan'].'\',\''.$item['adSoyad'].'\',\''.$item['birim'].'\',\''.$item['baslik'].'\',\''.$item['eposta'].'\',\''.$userYokId[1].'\',this)"> <i class="fa fa-plus"></i> </button>';
            }

//            $check = $db->from('tArticleAuthorRelation')
//                        ->where('aarAuthorYokId',$userYokId[1])
//                        ->where('aarArticleId',$articleId)
//                        ->first();
//            if($check)
//                $button = '<span class="badge badge-round badge-success"> <i class="fa fa-check"></i> Eklendi</span>';
//            else
//                $button = '<button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$item['unvan'].'\',\''.$item['adSoyad'].'\',\''.$item['birim'].'\',\''.$item['baslik'].'\',\''.$item['eposta'].'\',\''.$userYokId[1].'\',this)"> <i class="fa fa-plus"></i> </button>';

            $table .= '<tr>';
            $table .= '<td>'.$i.'</td>';
            $table .= '<td>';
            $select = '<select id="slcAuthorTypeId'.$key.'" class="form-control" style="width:90px">';
            $select .= '<option value="">Seçiniz</option>>';
            foreach ($authorType as $type){
                $selected = $type['atId'] == 2 ? 'selected' : null;
                $select .= '<option value="'.$type['atId'].'" selected="'.$selected.'">'.$type['atName'].'</option>>';
                //$select .= '<option value="'.$type['atId'].'">'.$type['atName'].'</option>>';
            }
            $select .= '</select>';
            $table .= $select;
            $table .= '</td>';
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

//        $userYokId = explode('&authorId=',$_POST['authorYokId']);
//        var_dump($userYokId[1]);
//        die();

        if($_POST['authorType'] == 1){
            $authorOrder = 1;
        }elseif($_POST['authorType'] == 2){
            $authorCount = $db->from('tArticleAuthorRelation')
                ->where('aarArticleId', decrypt($_POST['articleId']))
                ->where('aarAuthorType', 2)
                ->all();
            if($authorCount){
                $authorOrder = count($authorCount)+1;
            }else{
                $authorOrder = 1;
            }
        }

        $check = $db->from('tArticleAuthors')
                    ->where('aaAuthorYOKId',$_POST['authorYokId'])
                    ->first();

        if($check){
            $insert2 = $db->insert('tArticleAuthorRelation')
                        ->set([
                            'aarArticleId' => decrypt($_POST['articleId']),
                            'aarAuthorId' => $check['aaId'],
                            'aarAuthorType' => $_POST['authorType'],
                            'aarAuthorOrder' => $authorOrder,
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
            $insert = $db->insert('tArticleAuthors')
                        ->set([
                            'aaAuthorTitle' => $_POST['authorTitle'],
                            'aaAuthorNameSurname' => $_POST['authorNameSurname'],
                            'aaAuthorDepart' => $_POST['authorDepart'],
                            'aaAuthorField' => $_POST['authorField'],
                            'aaAuthorMail' => $_POST['authorMail'],
                            'aaAuthorYOKId' => $_POST['authorYokId'],
                            'aaDataSource' => 'YÖKSİS',
                        ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tArticleAuthorRelation')
                              ->set([
                                 'aarArticleId' => decrypt($_POST['articleId']),
                                 'aarAuthorId' => $lastId,
                                 'aarAuthorType' => $_POST['authorType'],
                                 'aarAuthorOrder' => $authorOrder,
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

    case 'addManualArticleAuthorToDB':

        if($_POST['authorType'] == 1){
            $authorOrder = 1;
        }elseif($_POST['authorType'] == 2){
            $authorCount = $db->from('tArticleAuthorRelation')
                ->where('aarArticleId', decrypt($_POST['articleId']))
                ->where('aarAuthorType', 2)
                ->all();
            if($authorCount){
                $authorOrder = count($authorCount)+1;
            }else{
                $authorOrder = 1;
            }
        }

        $check = $db->from('tArticleAuthors')
                    ->where('aaAuthorMail',$_POST['authorMail'])
                    ->first();

        if($check){
            $insert2 = $db->insert('tArticleAuthorRelation')
                        ->set([
                            'aarArticleId' => decrypt($_POST['articleId']),
                            'aarAuthorId' => $check['aaId'],
                            'aarAuthorType' => $_POST['authorType'],
                            'aarAuthorOrder' => $authorOrder,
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
            $insert = $db->insert('tArticleAuthors')
                        ->set([
                            'aaAuthorTitle' => $_POST['authorTitle'],
                            'aaAuthorNameSurname' => $_POST['authorNameSurname'],
                            'aaAuthorMail' => $_POST['authorMail'],
                            'aaDataSource' => 'Manuel',
                        ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tArticleAuthorRelation')
                              ->set([
                                 'aarArticleId' => decrypt($_POST['articleId']),
                                 'aarAuthorId' => $lastId,
                                 'aarAuthorType' => $_POST['authorType'],
                                 'aarAuthorOrder' => $authorOrder,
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

    case 'deleteArticleAuthor':
        $articleId = decrypt($_POST['articleId']);
        $authorId = decrypt($_POST['authorId']);

        $delete = $db->delete('tArticleAuthorRelation')
                     ->where('aarAuthorYokId',$authorId)
                     ->where('aarArticleId',$articleId)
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
            $update = $db->update('tArticleAuthorRelation')
                ->where('aarArticleId',$articleId)
                ->where('aarAuthorId',decrypt($articleAuthor[0]))
                ->set([
                    'aarAuthorOrder' => $i
                ]);
            if($update)
                $i++;
            else{
                $flag = true;
                break;
            }
            /*
             * Bu kısım eski kod. Şimdilik silmedim geri dönerim diye
             *
             *
            // Eğer yazarın tipi sorumlu yazar ise (tipi 1 ise) sırasını her zaman 1 olarak insert ederiz.
            // Sorumlu yazar değilse sırasını bir arttırarak ekleriz
            if(decrypt($articleAuthor[1]) == 2){
                $update = $db->update('tArticleAuthorRelation')
                    ->where('aarArticleId',$articleId)
                    ->where('aarAuthorYokId',decrypt($articleAuthor[0]))
                    ->set([
                        'aarAuthorOrder' => $i
                    ]);
                if($update)
                    $i++;
                else{
                    $flag = true;
                    break;
                }
            }else{
                $update = $db->update('tArticleAuthorRelation')
                    ->where('aarArticleId',$articleId)
                    ->where('aarAuthorYokId',decrypt($articleAuthor[0]))
                    ->set([
                        'aarAuthorOrder' => 1
                    ]);
                if($update)
                    $i++;
                else{
                    $flag = true;
                    break;
                }
            }
            */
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

    default:
        # code...
        break;
}

echo json_encode($return);
