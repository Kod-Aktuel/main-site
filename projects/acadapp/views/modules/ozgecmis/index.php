<?php
    $userId = $_GET['userId'] ? decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['userId']))) : $_SESSION['uId'];
    $userInfo = $db->from('tUsers')
                   ->where('uId',$userId)
                   ->first();

?>
<div class="page">
    <div class="page-content container-fluid">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-6">
                <!-- Page Widget -->
                <div class="card card-shadow text-center" style="height: inherit">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-lg-6">
                                <a class="avatar avatar-lg" href="javascript:void(0)" style="width: 130px!important;">
                                    <img src="/img/atauniDaireselLogo.png" alt="...">
                                </a>
                                <h4 class="profile-user"><?= $userInfo['uTitle'].' '.$userInfo['uName'].' '.$userInfo['uSurname'] ?></h4>
                                <p class="profile-job"><?= $userInfo['uDepartment'] ? $userInfo['uDepartment'] : 'Atatürk Üniversitesi' ?></p>

                            </div>
                            <div class="col-lg-6">
                                <p> <b><i class="fa fa-phone"></i></b> <?= $userInfo['uPhone'] ?></p>
                                <p> <b><i class="fa fa-envelope"></i></b> <?= $userInfo['uMail'] ?></p>
                                <hr>
                                <p> Orcid No: <?= $userInfo['uOrcidNo'] ?></p>
                                <p> Scopus Id: <?= $userInfo['uScopusId'] ?></p>
                                <p> Research Id: <?= $userInfo['uResearchId'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="panel">
                    <div class="panel-body nav-tabs-animate nav-tabs-vertical" data-plugin="tabs">
                        <ul class="nav nav-tabs nav-tabs-line" role="tablist">
                            <li class="nav-item" role="presentation"><a class="nav-link active" data-toggle="tab" href="#ogrenimBilgisi" aria-controls="activities" role="tab">Öğrenim Bilgisi</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#merkeziSinavPuanlari" aria-controls="profile" role="tab">Merkezi Sınav Puanları</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#deneyimleri" aria-controls="messages" role="tab">Deneyimleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#dersleri" aria-controls="messages" role="tab">Dersleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#projeGorevleri" aria-controls="messages" role="tab">Proje Görevleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#makaleleri" aria-controls="messages" role="tab">Makaleleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#kitaplari" aria-controls="messages" role="tab">Kitapları</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#bildirileri" aria-controls="messages" role="tab">Bildirileri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#editorlukleri" aria-controls="messages" role="tab">Editörlükleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#tasarimOdulPatent" aria-controls="messages" role="tab">Tasarım / Ödül / Patent</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#hakemlikleri" aria-controls="messages" role="tab">Hakemlikleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#sanatsalFaaliyetleri" aria-controls="messages" role="tab">Sanatsal Faaliyetleri</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#sertifikalari" aria-controls="messages" role="tab">Araştırma / Sertifikaları</a></li>
                            <li class="nav-item" role="presentation"><a class="nav-link" data-toggle="tab" href="#uyelikleri" aria-controls="messages" role="tab">Üyelikleri</a></li>
                        </ul>

                        <div class="tab-content" style="padding: 0 15px">
                            <div class="tab-pane active animation-slide-left" id="ogrenimBilgisi" role="tabpanel">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Derece</th>
                                            <th>Üniv.</th>
                                            <th>Fakülte</th>
                                            <th>Program</th>
                                            <th>A.B.D.</th>
                                            <th>Tez</th>
                                            <th>Tarih</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $educationInfos = $db->from('tEducationInfos')->where('eiUserId',$userId)->all();
                                            foreach ($educationInfos as $educationInfo):
                                        ?>
                                        <tr>
                                            <td><?= $educationInfo['eiDegree'] ?></td>
                                            <td><?= $educationInfo['eiUniversity'] ?></td>
                                            <td><?= $educationInfo['eiFaculty'] ?></td>
                                            <td><?= $educationInfo['eiProgram'] ?></td>
                                            <td><?= $educationInfo['eiABD'] ?></td>
                                            <td><?= $educationInfo['eiThesis'] ?></td>
                                            <td><?= $educationInfo['eiStartYear'].'-'.$educationInfo['eiEndYear'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane animation-slide-left" id="merkeziSinavPuanlari" role="tabpanel">
                                <br>
                                <h4 class="example-title">ALES Puanları</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Sınav Adı</th>
                                        <th>Sınav Tarihi</th>
                                        <th>Sayısal P.</th>
                                        <th>Sözel P.</th>
                                        <th>Eşit Ağırlık P.</th>
                                        <th>Veri Kaynağı</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tUserALESScores')->where('uasUserId',$userId)->where('uasStatus',1)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['uasExamName'] ?></td>
                                            <td><?= $record['uasExamDate'] ?></td>
                                            <td><?= $record['uasExamSAYScore'] ?></td>
                                            <td><?= $record['uasExamSOZScore'] ?></td>
                                            <td><?= $record['uasExamEAScore'] ?></td>
                                            <td><?= $record['uasSource'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <h4 class="example-title">Yabancı Dil Puanları</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Sınav Adı</th>
                                        <th>Sınav Tarihi</th>
                                        <th>Dil</th>
                                        <th>Puan</th>
                                        <th>Veri Kaynağı</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tUserLanguageScores')->where('usUserId',$userId)->where('usStatus',1)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['usExamName'] ?></td>
                                            <td><?= $record['usExamDate'] ?></td>
                                            <td><?= $record['usExamLang'] ?></td>
                                            <td><?= $record['usExamScore'] ?></td>
                                            <td><?= $record['usSource'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane animation-slide-left" id="deneyimleri" role="tabpanel">
                                <br>
                                <h4 class="example-title">Akademik Deneyim</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Akademik Ünvan</th>
                                        <th>Akademik Birim</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tAcademicExperience')->where('aeUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['aeTitle'] ?></td>
                                            <td><?= $record['aeUniversity'].' / '.$record['aeUnit'].' / '.$record['aeDepartment'] ?></td>
                                            <td><?= $record['aeStartYear'].'-'.$record['aeEndYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <h4 class="example-title">İdari Deneyim</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Üniversite Adı</th>
                                        <th>Görev Adı</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tAdminExperience')->where('adeUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['adeUniversityName'] ?></td>
                                            <td><?= $record['adeJobName'] ?></td>
                                            <td><?= $record['adeStartYear'].'-'.$record['adeEndYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <h4 class="example-title">Üniversite Dışı Deneyim</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Kuruluş Adı</th>
                                        <th>Ünvanı / Görevi</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tNonAcademicExperience')->where('naeUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['naeCompanyName'] ?></td>
                                            <td><?= $record['naeMission'] ?></td>
                                            <td><?= $record['naeStartYear'].'-'.$record['naeEndYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="dersleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Ders Adı</th>
                                        <th>Öğrenim Tipi</th>
                                        <th>Akademik Yıl</th>
                                        <th>Dil</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tCourses')->where('cUserId',$userId)->orderBy('cName')->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['cName'] ?></td>
                                            <td><?= $record['cLevel'] ?></td>
                                            <td><?= $record['cAcademicYear'] ?></td>
                                            <td><?= $record['cLanguage'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="projeGorevleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Proje Adı</th>
                                        <th>Türü</th>
                                        <th>Kapsamı</th>
                                        <th>Kullanıcı Rolü</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tProjects')->where('pUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['pName'] ?></td>
                                            <td><?= $record['pType'] ?></td>
                                            <td><?= $record['pScope'] ?></td>
                                            <td><?= $record['pUserRole'] ?></td>
                                            <td><?= $record['pStartDate'].'-' ?><?= $record['pEndDate'] ? $record['pEndDate'] : ' (Devam Ediyor)' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="makaleleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Makale Adı</th>
                                        <th>Türü</th>
                                        <th>Yayınlandığı Dergi</th>
                                        <th>Dili</th>
                                        <th>Yılı</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tArticles')->where('aUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['aName'] ?></td>
                                            <td><?= $record['aType'] ?></td>
                                            <td><?= $record['aJournal'] ?></td>
                                            <td><?= $record['aLang'] ?></td>
                                            <td><?= $record['aDate'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="kitaplari" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Kitap Adı</th>
                                        <th>Bölüm Adı</th>
                                        <th>Türü</th>
                                        <th>Yayın Evi</th>
                                        <th>Kapsamı</th>
                                        <th>Dili</th>
                                        <th>Yılı</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tBooks')->where('bUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['bName'] ?></td>
                                            <td><?= $record['bSectionName'] ?></td>
                                            <td><?= $record['bType'] ?></td>
                                            <td><?= $record['bPublisher'] ?></td>
                                            <td><?= $record['bScope'] ?></td>
                                            <td><?= $record['bPublishLang'] ?></td>
                                            <td><?= $record['bYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="bildirileri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Bildiri Adı</th>
                                        <th>Sunum Türü</th>
                                        <th>Etkinlik</th>
                                        <th>Kapsamı</th>
                                        <th>Basım Türü</th>
                                        <th>Basım Tarihi</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tProceedings')->where('pUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['pName'] ?></td>
                                            <td><?= $record['pPresentType'] ?></td>
                                            <td><?= $record['pActivity'] ?></td>
                                            <td><?= $record['pScope'] ?></td>
                                            <td><?= $record['pIssueType'] ?></td>
                                            <td><?= $record['pIssueDate'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="editorlukleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Yayın Adı</th>
                                        <th>Yayın Tipi</th>
                                        <th>Görevi</th>
                                        <th>Endeks</th>
                                        <th>Kapsam</th>
                                        <th>Dil</th>
                                        <th>Yıl</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tEditorships')->where('eUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['ePublishName'] ?></td>
                                            <td><?= $record['eType'] ?></td>
                                            <td><?= $record['eMission'] ?></td>
                                            <td><?= $record['eIndex'] ?></td>
                                            <td><?= $record['eScope'] ?></td>
                                            <td><?= $record['eLanguage'] ?></td>
                                            <td><?= $record['eYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="tasarimOdulPatent" role="tabpanel">
                                <br>
                                <h4 class="example-title">Tasarımları</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Tasarım Adı</th>
                                        <th>Tarihi</th>
                                        <th>Kişi Sayısı</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tDesign')->where('dUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['dName'] ?></td>
                                            <td><?= $record['dStartDate'].'-'.$record['dEndDate'] ?></td>
                                            <td><?= $record['dNumberOfPeople'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <h4 class="example-title">Ödülleri</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Ödül Adı</th>
                                        <th>Alınan Kurum/Kuruluş</th>
                                        <th>Türü</th>
                                        <th>Yıl</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tAward')->where('aUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['aName'] ?></td>
                                            <td><?= $record['aNameOfOrganization'] ?></td>
                                            <td><?= $record['aType'] ?></td>
                                            <td><?= $record['aYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <h4 class="example-title">Patentleri</h4>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Başlık</th>
                                        <th>Başvuru Sahibi</th>
                                        <th>Buluş Sahibi Kişi Sayısı</th>
                                        <th>Yıl</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tPatent')->where('pUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['pTitle'] ?></td>
                                            <td><?= $record['pApplicants'] ?></td>
                                            <td><?= $record['pNumberOfPatentees'] ?></td>
                                            <td><?= $record['pYear'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="hakemlikleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Yayın Evi</th>
                                        <th>Alan</th>
                                        <th>Tür</th>
                                        <th>Kapsam</th>
                                        <th>Dil</th>
                                        <th>Endeks</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tRefereeings')->where('rUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['rPublishPlace'] ?></td>
                                            <td><?= $record['rField'] ?></td>
                                            <td><?= $record['rType'] ?></td>
                                            <td><?= $record['rScope'] ?></td>
                                            <td><?= $record['rLanguage'] ?></td>
                                            <td><?= $record['rIndex'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="sanatsalFaaliyetleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Etkinlik Adı</th>
                                        <th>Ana Tür</th>
                                        <th>Etkinlik Yeri</th>
                                        <th>Kurum Adı</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tArtisticActivity')->where('aaUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['aaActivityName'] ?></td>
                                            <td><?= $record['aaMainType'] ?></td>
                                            <td><?= $record['aaActivityPlace'] ?></td>
                                            <td><?= $record['aaUniversityName'] ?></td>
                                            <td><?= $record['aaActivityStartDate'].'-'.$record['aaActivityEndDate'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="sertifikalari" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Adı</th>
                                        <th>Türü</th>
                                        <th>İçerik</th>
                                        <th>Yer</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tResearhAndCertificate')->where('rcUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['rcName'] ?></td>
                                            <td><?= $record['rcType'] ?></td>
                                            <td><?= $record['rcContent'] ?></td>
                                            <td><?= $record['rcPlace'] ?></td>
                                            <td><?= $record['rcStartDate'].'-'.$record['rcEndDate'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane active animation-slide-left" id="uyelikleri" role="tabpanel">
                                <br>
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>Kuruluş Adı</th>
                                        <th>Kuruluş Türü</th>
                                        <th>Üyelik Durumu</th>
                                        <th>Tarih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $records = $db->from('tMembership')->where('mUserId',$userId)->all();
                                    foreach ($records as $record):
                                        ?>
                                        <tr>
                                            <td><?= $record['mInstutionName'] ?></td>
                                            <td><?= $record['mInstutionType'] ?></td>
                                            <td><?= $record['mMembershipStatus'] ?></td>
                                            <td><?= $record['mStartYear'].'-' ?><?= $record['mEndYear'] ? $record['mEndYear'] : ' (Devam Ediyor)' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>