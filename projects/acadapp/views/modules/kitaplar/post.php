<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllBooksFromDB':
        $allData = $db->from('tBooks')
                      ->where('bUserId', $_SESSION['uId'])
                      ->all();
        $i = 1;

        foreach ($allData as $data){
            $articleAuthors = $db->from('tBookAuthors')
                ->leftJoin('tBookAuthorRelation', '%s.barAuthorId = %s.baId')
                ->where('barArticleId',$data['bBookId'])
                ->all();

            $strAuthor = '';
            foreach ($articleAuthors as $author){
                $strAuthor .= $author['baAuthorNameSurname'].', ';
            }
            $strAuthor = $strAuthor != '' ? substr($strAuthor,0, -2) : '';

//            if($_SESSION['uId'] == 1){
                $buttons ="<div class='dropdown'>
                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
                                <button class='dropdown-item' onclick='openMdlAuthors(\"".encrypt($data['bBookId'])."\")'> <i class='fa fa-users'></i> Yazarlar</button>
                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['bBookId'])."\", \"".$data['bName']."\", \"".$data['bFileName']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
                                <hr>
                                <button class='dropdown-item' onclick='deleteArticle(\"".encrypt($data['bBookId'])."\", \"".$data['bName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
                            </div>
                        </div>";
//            }else{
//                $buttons ="<div class='dropdown'>
//                            <a id='anagiris' class='btn m-btn m-btn--icon btn-md m-btn--icon-only m-btn--pill m-btn--air' data-toggle='dropdown' aria-expanded='false'><i class='icon wb-menu'></i></a>
//                            <div class='dropdown-menu dropdown-menu-right' x-placement='top-end' style='position: absolute; transform: translate3d(-181px, -339px, 0px); top: 0px; left: 0px; will-change: transform;'>
//                                <button class='dropdown-item' onclick='openMdlUploadFile(\"".encrypt($data['bBookId'])."\", \"".$data['bName']."\", \"".$data['bFileName']."\", this)'> <i class='fa fa-upload'></i> Dosya Yükle</button>
//                                <hr>
//                                <button class='dropdown-item' onclick='deleteArticle(\"".encrypt($data['bBookId'])."\", \"".$data['bName']."\", this)' style='color:red'> <i class='fa fa-trash'></i> Sil</button>
//                            </div>
//                        </div>";
//            }


            $returnData[] = array(
                $i,
                $data['bName'],
                $data['bSectionName'],
                $strAuthor,
                $data['bType'],
                $data['bPublisher'],
                $data['bYear'],
                $data['bScope'],
                $data['bPublishLang'],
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

    case 'getAllBooksFromWebService':
        $yoksis = new yoksisProfilBilgi;
        $allData = $yoksis->getirKitaplar($_SESSION['uTCNo']);

        if($allData){
            $i = 0;
            foreach ($allData as $data){
                $control = $db->from('tBooks')
                              ->where('bBookId',$data['yayin_id'])
                            ->where('bUserId',$_SESSION['uId'])
                              ->first();

                if(!$control){
                    $insert = $db->insert('tBooks')
                                ->set([
                                    'bUserId' => $_SESSION['uId'],
                                    'bBookId' => $data['yayin_id'],
                                    'bSectionName' => $data['kitap_bolum_adi'],
                                    'bType' => $data['kitap_tur'],
                                    'bName' => $data['kitap_adi'],
                                    'bContributionLevel' => $data['kitap_katki'],
                                    'bAuthorYokId' => $data['kitap_yazar_yok_id'],
                                    'bAuthor' => $data['kitap_yazar'],
                                    'bEditors' => $data['kitap_editor'],
                                    'bCountry' => $data['kitap_ulke'],
                                    'bPublisher' => $data['kitap_yayinevi'],
                                    'bPublishLang' => $data['kitap_yayin_dili'],
                                    'bYear' => $data['kitap_yil'],
                                    'bISBN' => $data['kitap_isbn'],
                                    'bScope' => $data['kitap_kapsam'],
                                    'bFieldName' => $data['kitap_alan_bilgisi'],
                                    'bYokUpdateDate' => $data['kitap_guncelleme'],
                                ]);

                    if($insert)
                        $i++;
                }
            }

            if($i == 0){
                $return[] = array(
                    'type' => 'warning',
                    'title' => 'Dikkat',
                    'info' => 'Tüm kitaplarınız zaten sistemde mevcut.',
                );
            }else{
                $return[] = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => $i.' tane kitabınız başarıyla sisteme eklendi.',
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

    case 'getBookInfos':
        $bBookId = decrypt($_POST['bBookId']);

        $bookInfos = $db->from('tBooks')
                        ->where('bBookId', $bBookId)
                        ->first();

        if($bookInfos){
            $return[] = array(
                'type' => 'success',
                'title' => 'Başarılı',
                'info' => $bookInfos,
            );
        }else{
            $return[] = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'info' => 'Veriler getirilemedi, lütfen daha sonra tekrar deneyiniz.',
            );
        }
        break;

    case 'updateFile':
        $recordId = decrypt($_POST['recordId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/bookFiles/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);

            if($file){
                $update = $db->update('tBooks')
                    ->where('bBookId',$recordId)
                    ->set([
                        'bFile' => $file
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
        $path = ROOT_PATH.'/files/bookFiles/';

        $update = $db->update('tBooks')
            ->where('bBookId',$recordId)
            ->set([
                'pFile' => ''
            ]);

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
        $authorNamesData = $db->from('tBooks')
            ->where('bBookId',$articleId)
            ->first();
        $authorNamesArr = explode(',',$authorNamesData['bAuthor']);
        $authorNames = '';
        foreach ($authorNamesArr as $item){
            $authorNames .= '<li>'.$item.'</li>';
        }
        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $authors = $db->from('tBookAuthorRelation')
            ->join('tBooks', '%s.bBookId = %s.barArticleId')
            ->join('tBookAuthors','%s.baId = %s.barAuthorId')
            ->where('bBookId',$articleId)
            ->orderBy('barAuthorOrder')
            ->all();
        $table = '';
        $i = 1;
        foreach ($authors as $author){
            $table .= '<tr class="sortable-handle">';
            $table .= '<td><span>'.$i.'</span><input type="hidden" value="'.$author['barAuthorId'].'"></td>';
            $table .= '<td>'.$author['baAuthorTitle'].'</td>';
            $table .= '<td>'.$author['baAuthorNameSurname'].'</td>';
            $table .= '<td>'.$author['baAuthorDepart'].'</td>';
            $table .= '<td> <button type="button" class="btn btn-round btn-xs btn-danger" onclick="deleteArticleAuthor(\''.encrypt($articleId).'\', \''.encrypt($author["barAuthorId"]).'\', \''.$author["baAuthorNameSurname"].'\')"> <i class="fa fa-trash"></i> </button> </td>';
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

        //bu sorgu sadece makalelerde ortak çalışılan personelleri getiriyor
        $suggestAuthors = $db->from('tBooks')
            ->join('tUsers','%s.uId = %s.bUserId')
            ->join('tBookAuthorRelation', '%s.barArticleId = %s.bBookId')
            ->leftJoin('tBookAuthors', '%s.baId = tBookAuthorRelation.barAuthorId')
            ->where('uId',$_SESSION['uId'])
            ->all();

        $tableSuggest = '';
        $i = 1;
        $arr = [];
        foreach ($suggestAuthors as $key => $suggestAuthor){
            if(!array_key_exists($suggestAuthor['barAuthorId'], $arr)){
                $arr[$suggestAuthor['barAuthorId']] = $suggestAuthor['baAuthorNameSurname'];

                $tableSuggest .= '<tr>';
                $tableSuggest .= '<td>'.$i.'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['baAuthorTitle'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['baAuthorNameSurname'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['baAuthorDepart'].'</td>';
                $tableSuggest .= '<td>'.$suggestAuthor['baAuthorField'].'</td>';
                $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['baAuthorTitle'].'\',\''.$suggestAuthor['baAuthorNameSurname'].'\',\''.$suggestAuthor['baAuthorDepart'].'\',\''.$suggestAuthor['baAuthorField'].'\',\''.$suggestAuthor['baAuthorMail'].'\',\''.$suggestAuthor['baAuthorYOKId'].'\',this)"> <i class="fa fa-plus"></i> </button>';
//                if($suggestAuthor['baAuthorYOKId'])
//                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['baAuthorTitle'].'\',\''.$suggestAuthor['baAuthorNameSurname'].'\',\''.$suggestAuthor['baAuthorDepart'].'\',\''.$suggestAuthor['baAuthorField'].'\',\''.$suggestAuthor['baAuthorMail'].'\',\''.$suggestAuthor['baAuthorYOKId'].'\',this)"> <i class="fa fa-plus"></i> </button>';
//                else
//                    $tableSuggest .= '<td> <button id="jasjdhk" class="btn btn-round btn-xs btn-success" onclick="addSuggestedArticleAuthorManualToDB(\''.encrypt($articleId).'\',\''.$key.'\',\''.$suggestAuthor['baAuthorTitle'].'\',\''.$suggestAuthor['baAuthorNameSurname'].'\',\''.$suggestAuthor['baAuthorMail'].'\',this)"> <i class="fa fa-plus"></i> </button>';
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

        foreach ($data2['icerik'] as $key => $item){

            $userYokId = explode('&authorId=',$item['adres']);
            $check = $db->from('tBookAuthorRelation')
                ->join('tBookAuthors','%s.baId = %s.barAuthorId')
                ->where('baAuthorYOKId',$userYokId[1])
                ->where('barArticleId',$articleId)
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

        $authorCount = $db->from('tBookAuthorRelation')
            ->where('barArticleId', decrypt($_POST['articleId']))
            ->all();
        if($authorCount){
            $authorOrder = count($authorCount)+1;
        }else{
            $authorOrder = 1;
        }
        $check = $db->from('tBookAuthors')
            ->where('baAuthorYOKId',$_POST['authorYokId'])
            ->first();

        if($check){
            $insert2 = $db->insert('tBookAuthorRelation')
                ->set([
                    'barArticleId' => decrypt($_POST['articleId']),
                    'barAuthorId' => $check['baId'],
                    'barAuthorOrder' => $authorOrder,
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
                    'message' => 'relation tablosuna veri yazılamadı'
                );
            }
        }else{
            $insert = $db->insert('tBookAuthors')
                ->set([
                    'baAuthorTitle' => $_POST['authorTitle'],
                    'baAuthorNameSurname' => $_POST['authorNameSurname'],
                    'baAuthorDepart' => $_POST['authorDepart'],
                    'baAuthorField' => $_POST['authorField'],
                    'baAuthorMail' => $_POST['authorMail'],
                    'baAuthorYOKId' => $_POST['authorYokId'],
                ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tBookAuthorRelation')
                    ->set([
                        'barArticleId' => decrypt($_POST['articleId']),
                        'barAuthorId' => $lastId,
                        'barAuthorOrder' => $authorOrder,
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
                        'message' => 'relation tablosuna veri yazılamadı'
                    );
                }
            }else{
                $return[] = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'authors tablosuna veri yazılamadı'
                );
            }
        }

        break;

    case 'deleteArticleAuthor':
        $articleId = decrypt($_POST['articleId']);
        $authorId = decrypt($_POST['authorId']);

        $delete = $db->delete('tBookAuthorRelation')
            ->where('barAuthorId',$authorId)
            ->where('barArticleId',$articleId)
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
            $update = $db->update('tBookAuthorRelation')
                ->where('barArticleId',$articleId)
                ->where('barAuthorId',$articleAuthor)
                ->set([
                    'barAuthorOrder' => $i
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

        $authorCount = $db->from('tBookAuthorRelation')
            ->where('barArticleId', decrypt($_POST['articleId']))
            ->all();
        if($authorCount){
            $authorOrder = count($authorCount)+1;
        }else{
            $authorOrder = 1;
        }

        $check = $db->from('tBookAuthors')
            ->where('baAuthorMail',$_POST['authorMail'])
            ->first();

        if($check){
            $insert2 = $db->insert('tBookAuthorRelation')
                ->set([
                    'barArticleId' => decrypt($_POST['articleId']),
                    'barAuthorId' => $check['baId'],
                    'barAuthorOrder' => $authorOrder,
                ]);

            if($insert2){
                $return = array(
                    'type' => 'success',
                    'title' => 'Başarılı',
                    'info' => 'Yazar başarıyla kaydedildi ve kitabınızla ilişkilendirildi'
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'relation tablosuna veri yazılamadı'
                );
            }
        }else{
            $insert = $db->insert('tBookAuthors')
                ->set([
                    'baAuthorTitle' => $_POST['authorTitle'],
                    'baAuthorNameSurname' => $_POST['authorNameSurname'],
                    'baAuthorMail' => $_POST['authorMail'],
                    'baAuthorDataSource' => 'Manuel',
                ]);
            if($insert){
                $lastId = $db->lastId();
                $insert2 = $db->insert('tBookAuthorRelation')
                    ->set([
                        'barArticleId' => decrypt($_POST['articleId']),
                        'barAuthorId' => $lastId,
                        'barAuthorOrder' => $authorOrder,
                    ]);

                if($insert2){
                    $return = array(
                        'type' => 'success',
                        'title' => 'Başarılı',
                        'info' => 'Yazar başarıyla kaydedildi ve kitabınızla ilişkilendirildi'
                    );
                }else{
                    $return = array(
                        'type' => 'error',
                        'title' => 'Başarısız',
                        'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                        'message' => 'relation tablosuna veri yazılamadı'
                    );
                }
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Başarısız',
                    'info' => 'Yazar bilgileri kaydedilemedi, lütfen daha sonra tekrar deneyiniz.',
                    'message' => 'author tablosuna veri yazılamadı'
                );
            }
        }

        break;
}

echo json_encode($return);