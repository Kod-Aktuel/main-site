<?php
define("GUVENLIK", true);

require_once "../../../system/system.php";

$return = array();

global $db;
$yoksisAkademik = new yoksisAkademik;

$functionName = $_SERVER["HTTP_FONKSIYON"];

switch ($functionName) {

    case 'getAllCriteria':
        $staffType = $db->from('tUserApplicationForms')
                        ->where('uafId',decrypt($_POST['userApplicationFormsId']))
                        ->first();

        /*
         * Normalde burada başvuru yapılan kadro tipi Doçent ise kriterleri tApplicationCriteriaDocAndProf tablosundan, doçent değilse tApplicationCriteria tablosundan çekiyorduk.
         * Ancak Atilla Hoca'nın isteği ile bunu kaldırdık. Artık kadro tipine bakmadan hepsini tApplicationCriteria tablosundan çekiyoruz.
         */
//        $tableName = $staffType['uafAcademicTitleId'] == 1 || $staffType['uafAcademicTitleId'] == 2 || $staffType['uafAcademicTitleId'] == 4 ? 'tApplicationCriteria' : 'tApplicationCriteriaDocAndProf';
        $tableName = 'tApplicationCriteria';

        $criteriaCategoryInfos = $db->from($tableName)
                                    ->where('acCategoryCode',decrypt($_POST['categoryCode']))
                                    ->first();
        $modalTitle = $criteriaCategoryInfos['acCriteriaName'];

        $allTitle = $db->from($tableName)
                       ->where('acType','Başlık')
                       ->like('acCategoryCode',decrypt($_POST['categoryCode']).'.%')
                       ->all();

        $html = '';
        $i = 1;
        foreach ($allTitle as $title):
            $allSubTitleAndContents = $db->from($tableName)
                                        ->like('acCategoryCode',$title['acCategoryCode'].'.%')
                                        ->all();
            $html .= '<div class="card">
                        <div class="card-header" id="headingOne" style="padding: 0!important;">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#'.sef_link($title['acCriteriaName']).'" aria-expanded="true" aria-controls="collapseOne" style="color: #292942; width: 100%; text-align: left; text-decoration: none;">('.$title['acCategoryCode'].') '.$title['acCriteriaName'].' <i class="fa fa-chevron-down" style="float: right"></i></button>
                            </h5>
                        </div>
                        <div id="'.sef_link($title['acCriteriaName']).'" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <table id="dataTable'.$i.'" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable" data-page-length="5">
                                    <thead><tr><th>Kriter Kodu</th><th>Kriter Adı</th><th>Puan</th><th>İşlem</th></tr></thead><tbody>';
            foreach ($allSubTitleAndContents as $subTitle):
                $html .= '<tr><td>'.$subTitle['acCategoryCode'].'</td><td>'.$subTitle['acCriteriaName'].'</td><td>'.$subTitle['acCriteriaScore'].'</td><td><button class="btn btn-xs btn-round btn-custom" onclick="'.$subTitle['acCriteriaFunctionName'].'(\''.encrypt($subTitle['acId']).'\',\''.$_POST['userApplicationFormsId'].'\')"> <i class="fa fa-plus"></i> </button></td></tr>';
            endforeach;
            $html .= '</tbody></table></div></div></div>';
            $i++;
        endforeach;

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => $modalTitle,
            'dataTableCount' => $i,
        );
        break;

    case 'getUserAdminExperience':
        $allItems = $db->from('tAdminExperience')
                       ->where('adeUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Üniversite Adı</th>
                                    <th>Görev Adı</th>
                                    <th>Baş. Tarihi</th>
                                    <th>Bit. Tarihi</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                        ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                        ->where('uaiRelationRecordId',$item['adeId'])
                        ->where('uaiRelationRecordTableName','tAdminExperience')
                        ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['adeId']).'\',\''.encrypt('tAdminExperience').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>  ';
//            $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button> <button class="btn btn-xs btn-danger btn-round" onclick="removeRelationRecordFromDB(\''.encrypt($item['adeId']).'\',\''.encrypt('tAdminExperience').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"><i class="fa fa-trash"></i> Kaldır</button> ';

            $html .= '<tr>
                        <td>'.$item['adeUniversityName'].'</td>
                        <td>'.$item['adeJobName'].'</td>
                        <td>'.$item['adeStartYear'].'</td>
                        <td>'.$item['adeEndYear'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'İdari Görevleriniz',
        );
        break;

    case 'getUserCourses':
        $allItems = $db->from('tCourses')
                       ->where('cUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Ders Adı</th>
                                    <th>Akademik Yıl</th>
                                    <th>Dil</th>
                                    <th>Seviyesi</th>
                                    <th>Haftalık Saat</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['cId'])
                ->where('uaiRelationRecordTableName','tCourses')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['cId']).'\',\''.encrypt('tCourses').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['cName'].'</td>
                        <td>'.$item['cAcademicYear'].'</td>
                        <td>'.$item['cLanguage'].'</td>
                        <td>'.$item['cLevel'].'</td>
                        <td>'.$item['cWeekTime'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'İdari Görevleriniz',
        );
        break;

    case 'getUserMembership':
        $allItems = $db->from('tMembership')
                       ->where('mUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Kurum/Kuruluş Adı</th>
                                    <th>Kurum/Kuruluş Tipi</th>
                                    <th>Baş. Yılı</th>
                                    <th>Bit. Yılı</th>
                                    <th>Üyelik Durumu</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['mId'])
                ->where('uaiRelationRecordTableName','tMembership')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['mId']).'\',\''.encrypt('tMembership').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['mInstutionName'].'</td>
                        <td>'.$item['mInstutionType'].'</td>
                        <td>'.$item['mStartYear'].'</td>
                        <td>'.$item['mEndYear'].'</td>
                        <td>'.$item['mMembershipStatus'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Üyelikleriniz',
        );
        break;

    case 'getUserMembership':
        $allItems = $db->from('tMembership')
                       ->where('mUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Kurum/Kuruluş Adı</th>
                                    <th>Kurum/Kuruluş Tipi</th>
                                    <th>Baş. Yılı</th>
                                    <th>Bit. Yılı</th>
                                    <th>Üyelik Durumu</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['mId'])
                ->where('uaiRelationRecordTableName','tMembership')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['mId']).'\',\''.encrypt('tMembership').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['mInstutionName'].'</td>
                        <td>'.$item['mInstutionType'].'</td>
                        <td>'.$item['mStartYear'].'</td>
                        <td>'.$item['mEndYear'].'</td>
                        <td>'.$item['mMembershipStatus'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Üyelikleriniz',
        );
        break;

    case 'getUserCertificate':
        $allItems = $db->from('tResearhAndCertificate')
                       ->where('rcUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Tip</th>
                                    <th>Ad</th>
                                    <th>İçerik</th>
                                    <th>Yer</th>
                                    <th>Kapsam</th>
                                    <th>Baş. Tarihi</th>
                                    <th>Bit. Tarihi</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['rcId'])
                ->where('uaiRelationRecordTableName','tResearhAndCertificate')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['rcId']).'\',\''.encrypt('tResearhAndCertificate').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['rcType'].'</td>
                        <td>'.$item['rcName'].'</td>
                        <td>'.$item['rcContent'].'</td>
                        <td>'.$item['rcPlace'].'</td>
                        <td>'.$item['rcScope'].'</td>
                        <td>'.$item['rcStartDate'].'</td>
                        <td>'.$item['rcEndDate'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Araştırma ve Sertifikalarınız',
        );
        break;

    case 'getUserAwards':
        $allItems = $db->from('tAward')
                       ->where('aUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Ödül Tipi</th>
                                    <th>Ödül Adı</th>
                                    <th>Organizasyon Tipi</th>
                                    <th>Organizasyon Adı</th>
                                    <th>Yıl</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['aId'])
                ->where('uaiRelationRecordTableName','tAward')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['aId']).'\',\''.encrypt('tAward').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['aType'].'</td>
                        <td>'.$item['aName'].'</td>
                        <td>'.$item['aTypeOfOrganization'].'</td>
                        <td>'.$item['aNameOfOrganization'].'</td>
                        <td>'.$item['aYear'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Ödülleriniz',
        );
        break;

    case 'getUserBooks':
        $allItems = $db->from('tBooks')
                       ->where('bUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Tip</th>
                                    <th>Katkı Düzeyi</th>
                                    <th>Kitap Adı</th>
                                    <th>Bölüm Adı</th>
                                    <th>Yayın Evi</th>
                                    <th>Dil</th>
                                    <th>Yıl</th>
                                    <th>Kapsam</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['bId'])
                ->where('uaiRelationRecordTableName','tBooks')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['bId']).'\',\''.encrypt('tBooks').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['bType'].'</td>
                        <td>'.$item['bContributionLevel'].'</td>
                        <td>'.$item['bName'].'</td>
                        <td>'.$item['bSectionName'].'</td>
                        <td>'.$item['bPublisher'].'</td>
                        <td>'.$item['bPublishLang'].'</td>
                        <td>'.$item['bYear'].'</td>
                        <td>'.$item['bScope'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Kitaplarınız',
        );
        break;

    case 'getUserArticles':
        $allItems = $db->from('tArticles')
                       ->where('aUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>İsim</th>
                                    <th>Dergi</th>
                                    <th>Yıl</th>
                                    <th>Dil</th>
                                    <th>Tip</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['aId'])
                ->where('uaiRelationRecordTableName','tArticles')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['aId']).'\',\''.encrypt('tArticles').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button> ';

            $html .= '<tr>
                        <td>'.$item['aName'].'</td>
                        <td>'.$item['aJournal'].'</td>
                        <td>'.$item['aDate'].'</td>
                        <td>'.$item['aLang'].'</td>
                        <td>'.$item['aType'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Makaleleriniz',
        );
        break;

    case 'getUserProceedings':
        $allItems = $db->from('tProceedings')
                       ->where('pUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>İsim</th>
                                    <th>Tip</th>
                                    <th>Organizasyon</th>
                                    <th>Sunum Tipi</th>
                                    <th>Tarih</th>
                                    <th>Kapsam</th>
                                    <th>Dil</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['pId'])
                ->where('uaiRelationRecordTableName','tProceedings')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['pId']).'\',\''.encrypt('tProceedings').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['pName'].'</td>
                        <td>'.$item['pType'].'</td>
                        <td>'.$item['pActivity'].'</td>
                        <td>'.$item['pPresentType'].'</td>
                        <td>'.$item['pIssueDate'].'</td>
                        <td>'.$item['pScope'].'</td>
                        <td>'.$item['pLang'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Bildirileriniz',
        );
        break;

    case 'getUserEditorships':
        $allItems = $db->from('tEditorships')
                       ->where('eUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Yayın Adı</th>
                                    <th>Yayın Evi</th>
                                    <th>Tip</th>
                                    <th>Görev</th>
                                    <th>Kapsam</th>
                                    <th>Dil</th>
                                    <th>Yıl</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['eId'])
                ->where('uaiRelationRecordTableName','tEditorships')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['eId']).'\',\''.encrypt('tEditorships').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['ePublishName'].'</td>
                        <td>'.$item['ePublisher'].'</td>
                        <td>'.$item['eType'].'</td>
                        <td>'.$item['eMission'].'</td>
                        <td>'.$item['eScope'].'</td>
                        <td>'.$item['eLanguage'].'</td>
                        <td>'.$item['eYear'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Bildirileriniz',
        );
        break;

    case 'getUserRefereeings':
        $allItems = $db->from('tRefereeings')
                       ->where('rUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Tip</th>
                                    <th>Kapsam</th>
                                    <th>Endeks</th>
                                    <th>Yayın Yeri</th>
                                    <th>Dil</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['rId'])
                ->where('uaiRelationRecordTableName','tRefereeings')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['rId']).'\',\''.encrypt('tRefereeings').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['rType'].'</td>
                        <td>'.$item['rScope'].'</td>
                        <td>'.$item['rIndex'].'</td>
                        <td>'.$item['rPublishPlace'].'</td>
                        <td>'.$item['rLanguage'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Hakemlikleriniz',
        );
        break;

    case 'getUserPatents':
        $allItems = $db->from('tPatent')
                       ->where('pUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Adı</th>
                                    <th>Kategori</th>
                                    <th>Kapsam</th>
                                    <th>Yıl</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['pId'])
                ->where('uaiRelationRecordTableName','tPatent')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['pId']).'\',\''.encrypt('tPatent').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['pTitle'].'</td>
                        <td>'.$item['pPatentCategory'].'</td>
                        <td>'.$item['pApplicationType'].'</td>
                        <td>'.$item['pYear'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Patentleriniz',
        );
        break;

    case 'getUserArtisticActivity':
        $allItems = $db->from('tArtisticActivity')
                       ->where('aaUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Adı</th>
                                    <th>Tipi</th>
                                    <th>Kapsam</th>
                                    <th>Üniversite Adı</th>
                                    <th>Yeri</th>
                                    <th>Baş. Tarihi</th>
                                    <th>Bit. Tarihi</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['aaId'])
                ->where('uaiRelationRecordTableName','tArtisticActivity')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['aaId']).'\',\''.encrypt('tArtisticActivity').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['aaActivityName'].'</td>
                        <td>'.$item['aaTypeName'].'</td>
                        <td>'.$item['aaScope'].'</td>
                        <td>'.$item['aaUniversityName'].'</td>
                        <td>'.$item['aaActivityPlace'].'</td>
                        <td>'.$item['aaActivityStartDate'].'</td>
                        <td>'.$item['aaActivityEndDate'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Sanatsal Faaliyetleriniz',
        );
        break;

    case 'getUserThesis':
        $allItems = $db->from('tManagedThesis')
                       ->where('mtUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Tipi</th>
                                    <th>Tez Adı</th>
                                    <th>Yıl</th>
                                    <th>Durum</th>
                                    <th>Tez Sahibi</th>
                                    <th>Yeri</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['mtId'])
                ->where('uaiRelationRecordTableName','tManagedThesis')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['mtId']).'\',\''.encrypt('tManagedThesis').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['mtType'].'</td>
                        <td>'.$item['mtThesisName'].'</td>
                        <td>'.$item['mtThesisYear'].'</td>
                        <td>'.$item['mtStatus'].'</td>
                        <td>'.$item['mtAuthor'].'</td>
                        <td>'.$item['mtUniversity'].' / '.$item['mtInstitute'].' / '.$item['mtABD'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Yönettiğiniz Tezleriniz',
        );
        break;

    case 'getUserProjects':
        $allItems = $db->from('tProjects')
                       ->where('pUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Adı</th>
                                    <th>Tipi</th>
                                    <th>Kullanıcı Rolü</th>
                                    <th>Durumu</th>
                                    <th>Baş. Tarihi</th>
                                    <th>Bit. Tarihi</th>
                                    <th>Kapsam</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['pId'])
                ->where('uaiRelationRecordTableName','tProjects')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['pId']).'\',\''.encrypt('tProjects').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['pName'].'</td>
                        <td>'.$item['pType'].'</td>
                        <td>'.$item['pUserRole'].'</td>
                        <td>'.$item['pStatus'].'</td>
                        <td>'.$item['pStartDate'].'</td>
                        <td>'.$item['pEndDate'].'</td>
                        <td>'.$item['pScope'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Projeleriniz',
        );
        break;

    case 'getUserNonAcademicExperience':
        $allItems = $db->from('tNonAcademicExperience')
                       ->where('naeUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Kurum/Kuruluş Adı</th>
                                    <th>Görev</th>
                                    <th>Baş. Tarihi</th>
                                    <th>Bit. Tarihi</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['naeId'])
                ->where('uaiRelationRecordTableName','tNonAcademicExperience')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['naeId']).'\',\''.encrypt('tNonAcademicExperience').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['naeCompanyName'].'</td>
                        <td>'.$item['naeMission'].'</td>
                        <td>'.$item['naeStartYear'].'</td>
                        <td>'.$item['naeEndYear'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Üniversite Dışı Deneyimleriniz',
        );
        break;

    case 'getUserLanguageExamScores':
        $allItems = $db->from('tUserLanguageScores')
                       ->where('usUserId',$_SESSION['uId'])
                       ->all();

        $html = '<table id="dataTableDBRecords" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                                <tr>
                                    <th>Sınav Adı</th>
                                    <th>Sınav Tarihi</th>
                                    <th>Sınav Puanı</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($allItems as $item):
            $check = $db->from('tUserApplicationItems')
                ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                ->where('uaiRelationRecordId',$item['usId'])
                ->where('uaiRelationRecordTableName','tUserLanguageScores')
                ->first();

            if(!$check)
                $button = '<button class="btn btn-xs btn-custom btn-round" onclick="addRelationRecordToDB(\''.encrypt($item['usId']).'\',\''.encrypt('tUserLanguageScores').'\',\''.$_POST['criteriaId'].'\',\''.$_POST['userApplicationFormsId'].'\',this)"> <i class="fa fa-plus"></i> Ekle</button>';
            else
                $button = '<button class="btn btn-xs btn-success btn-round"><i class="fa fa-check"></i> Eklendi</button>';

            $html .= '<tr>
                        <td>'.$item['usExamName'].'</td>
                        <td>'.$item['usExamDate'].'</td>
                        <td>'.$item['usExamScore'].'</td>
                        <td>'.$button.'</td>
                      </tr>';
        endforeach;
        $html .= '</tbody></table>';

        $return = array(
            'type' => 'success',
            'data' => $html,
            'modalTitle' => 'Yabancı Dil Sınav Puanlarınız',
        );
        break;

    case 'getUserFile':
        $criteriaId = decrypt($_POST['criteriaId']);
        $applicationId = decrypt($_POST['userApplicationFormsId']);

        $check = $db->from('tUserApplicationItems')
                    ->where('uaiApplicationFormId',$applicationId)
                    ->where('uaiCriteriaId',$criteriaId)
                    ->first();

        $return = array(
            'type' => 'success',
            'fileName' => $check['uaiRelationFile'],
        );
        break;

    case 'updateFile':
        $criteriaId = decrypt($_POST['criteriaId']);
        $applicationId = decrypt($_POST['userApplicationFormsId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/criteriaFile/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);
            if($file){

                $check = $db->from('tUserApplicationItems')
                            ->where('uaiApplicationFormId',$applicationId)
                            ->where('uaiCriteriaId',$criteriaId)
                            ->first();
                if($check){
                    $update = $db->update('tUserApplicationItems')
                                ->where('uaiApplicationFormId',$applicationId)
                                ->where('uaiCriteriaId',$criteriaId)
                                ->set([
                                    'uaiRelationFile' => $file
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
                    $insert = $db->insert('tUserApplicationItems')
                                 ->set([
                                    'uaiApplicationFormId' => $applicationId,
                                    'uaiCriteriaId' => $criteriaId,
                                    'uaiRelationFile' => $file,
                                 ]);

                    if($insert){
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

    case 'updateFileNew':
        $criteriaId = decrypt($_POST['criteriaId']);
        $applicationId = decrypt($_POST['userApplicationFormsId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/criteriaFile/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);
            if($file){

                $insert = $db->insert('tUserApplicationItems')
                    ->set([
                        'uaiApplicationFormId' => $applicationId,
                        'uaiCriteriaId' => $criteriaId,
                        'uaiRelationFile' => $file,
                    ]);

                if($insert){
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

    case 'updateFileAndEnterCount':
        $uaiCriteriaInputCount = $_POST['uaiCriteriaInputCount'];
        $criteriaId = decrypt($_POST['criteriaId']);
        $applicationId = decrypt($_POST['userApplicationFormsId']);
        $pastFile = $_POST['pastFile'];
        $path = ROOT_PATH.'/files/criteriaFile/';
        $updateArray = array();

        if($_FILES['file']){
            $file = uploadFileToPath($path, $_FILES["file"]);
            if($file){

                $insert = $db->insert('tUserApplicationItems')
                    ->set([
                        'uaiApplicationFormId' => $applicationId,
                        'uaiCriteriaId' => $criteriaId,
                        'uaiRelationFile' => $file,
                        'uaiCriteriaInputCount' => $uaiCriteriaInputCount,
                    ]);

                if($insert){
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

    case 'addRelationRecordToDB':
        $insert = $db->insert('tUserApplicationItems')
                     ->set([
                        'uaiCriteriaId' => decrypt($_POST['criteriaId']),
                        'uaiApplicationFormId' => decrypt($_POST['userApplicationFormsId']),
                        'uaiRelationRecordId' => decrypt($_POST['databaseRecordId']),
                        'uaiRelationRecordTableName' => decrypt($_POST['databaseTableName']),
                     ]);

        if($insert){
            $return = array(
                'type' => 'success'
            );
        }else{
            $return = array(
                'type' => 'success',
                'title' => 'Hata Oluştu',
                'type' => 'Veritabanı kaydı yapılamadı'
            );
        }
        break;

    case 'removeRelationRecordFromDB':
        $delete = $db->from('tUserApplicationItems')
                     ->where('uaiCriteriaId',decrypt($_POST['criteriaId']))
                     ->where('uaiApplicationFormId',decrypt($_POST['userApplicationFormsId']))
                     ->where('uaiRelationRecordId',decrypt($_POST['databaseRecordId']))
                     ->where('uaiRelationRecordTableName',decrypt($_POST['databaseTableName']));

        if($delete){
            $return = array(
                'type' => 'success'
            );
        }else{
            $return = array(
                'type' => 'error',
                'title' => 'Hata Oluştu',
                'type' => 'İlişki silinemedi!'
            );
        }
        break;


    case 'deleteApplicationItemFromApplication':

        if(decrypt($_POST['uafUserId']) == $_SESSION['uId']){
            $delete = $db->delete('tUserApplicationItems')
                ->where('uaiId',decrypt($_POST['applicationItemId']))
                ->done();

            if($delete){
                $return = array(
                    'type' => 'success',
                    'title' => 'İşlem Başarılı',
                    'info' => 'Seçtiğiniz kriter, başvurunuzdan silindi',
                );
            }else{
                $return = array(
                    'type' => 'error',
                    'title' => 'Hata Oluştu',
                    'info' => 'Seçtiğiniz kriter silinemedi!',
                );
            }
        }else{
            $return = array(
                'type' => 'warning',
                'title' => 'Dikkat!',
                'info' => 'Başvuru formunda yer alan içeriği sadece başvuru sahibi silebilir!',
            );
        }

        break;
}

echo json_encode($return);