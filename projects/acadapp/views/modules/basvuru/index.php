<?php
    $userApplicationForms = $db->from('tUserApplicationForms')
                               ->where('uafUserId',$_SESSION['uId'])
                               ->where('uafDepartmentAreaId',decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['daId']))))
                               ->where('uafAcademicTitleId',decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['atId']))))
                               ->where('uafStatus',1)
                               ->first();
    if($userApplicationForms['uafId'])
        $uafId = $userApplicationForms['uafId'];
    else{
        $insertUserApplicationForms = $db->insert('tUserApplicationForms')
                                        ->set([
                                            'uafUserId' => $_SESSION['uId'],
                                            'uafDepartmentAreaId' => decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['daId']))),
                                            'uafAcademicTitleId' => decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['atId'])))
                                        ]);
        $uafId = $db->lastId();
    }
?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Atama Kriterleri Seçimi</h1>
        <div class="page-header-actions"></div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda, başvurunuz için ekleyebileceğiniz akademik kriter başlıkları listelenmektedir. Eklemek istediğiniz kriterler için her bir başlığın yanında bulunan "Artı (<button class="btn btn-xs btn-custom"> <i class="fa fa-plus"></i></button>)" butonuna tıklayınız.
        </div>
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <?php
//                var_dump($_GET);
//                var_dump($uafId);
//                var_dump($staffId);
            ?>
            <div class="panel-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Bölge No</th>
                            <th>Bölge Adı</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($_POST['atId'] == 1 || $_POST['atId'] == 2 || $_POST['atId'] == 4)
                                $tableName = 'tApplicationCriteria';
                            else
                                $tableName = 'tApplicationCriteriaDocAndProf';

                            $query = $db->from($tableName)
                                        ->where('acType','Ana Başlık')
                                        ->orderBy('acCategoryCode')
                                        ->all();
                        ?>
                        <?php foreach ($query as $item): ?>
                        <tr>
                            <td style="width: 110px; padding-left: 30px;"><?= $item['acCategoryCode'] ?></td>
                            <td><?= $item['acCriteriaName'] ?></td>
                            <td style="width: 150px"> <button class="btn btn-sm btn-custom" onclick="openMdlCriteria('<?= encrypt($item['acCategoryCode']) ?>','<?= encrypt($uafId) ?>')"> <i class="fa fa-plus"></i> </button> </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
        <a class="btn btn-custom text-white" href="<?= URL ?>/basvuruDetay/<?= str_replace('/','ATA57',encrypt($uafId)) ?>"><i class="fa fa-caret-right"></i> Devam Et</a>
    </div>
</div>

<!--Bu modal'a veritabanında bulunan kriterleri dinamik bir şekilde getiriyoruz-->
<div class="modal fade example-modal-lg" id="mdlCriteria" aria-hidden="true" role="dialog" tabindex="-1" style="overflow: scroll">
    <div class="modal-dialog modal-lg" style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
                <div id="accordion">
                </div>
            </div>
            <div class="modal-footer text-left">
                <button type="button" class="btn btn-sm btn-white" data-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>

<!--Bu tabloya, herhangi bir kriteri seçtiği zaman ilgili kayıtları getirip yüklüyoruz.-->
<div class="modal fade example-modal-lg" id="mdlDatabaseRecords" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg" style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
<!--                <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
<!--                    <span aria-hidden="true">×</span>-->
<!--                </button>-->
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">

                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" onclick="closeMdlDatabaseRecords()">Kapat</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mdlUploadFile" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Kanıtlayıcı Belge Yükleme</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            Seçtiğiniz kriter için kanıtlayıcı belge yüklemeniz gerekmektedir.
                        </div>
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmFile" method="post">
                            <input type="hidden" name="criteriaId">
                            <input type="hidden" name="userApplicationFormsId">
                            <input type="hidden" name="pastFile">
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Kanıtlayıcı Belge</label>
                                <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                    <input type="text" class="form-control" name="fileName" readonly="">
                                    <span class="input-group-btn">
                                      <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                        <i class="icon wb-upload" aria-hidden="true"></i>
                                        <input type="file" name="file" multiple="" accept="application/pdf,image/jpeg,image/jpg,image/png">
                                      </span>
                                    </span>

                                    &nbsp;<button type="submit" name="btnUploadFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>&nbsp;
                                    <a name="btnShowFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>&nbsp;
                                    <a name="btnDeleteFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>&nbsp;
                                </div>
                                <small>Yükleyeceğiniz dosya .PDF, .JPG, .JPEG veya .PNG uzantılı olabilir.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" onclick="closeMdlUploadFile()">Vazgeç</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mdlUploadScholarFileAndCitationCount" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Google Scholar Atıf Bilgisi</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
<!--                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">-->
<!--                            Google Scholar tabanında bulunan -->
<!--                        </div>-->
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmScholarFileAndCitationCount" method="post">
                            <input type="hidden" name="criteriaId">
                            <input type="hidden" name="userApplicationFormsId">
                            <input type="hidden" name="pastFile">
                            <div class="form-group">
                                <label class="uaiCriteriaInputName">Atıf Sayısı</label>
                                <input type="number" name="uaiCriteriaInputCount" required class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Kanıtlayıcı Belge</label>
                                <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                    <input type="text" class="form-control" name="fileName" readonly="">
                                    <span class="input-group-btn">
                                      <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                        <i class="icon wb-upload" aria-hidden="true"></i>
                                        <input type="file" name="file" multiple="" accept="application/pdf,image/jpeg,image/jpg,image/png">
                                      </span>
                                    </span>

                                    &nbsp;<button type="submit" name="btnUploadFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>&nbsp;
                                    <a name="btnShowFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>&nbsp;
                                    <a name="btnDeleteFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>&nbsp;
                                </div>
                                <small>Yükleyeceğiniz dosya .PDF, .JPG, .JPEG veya .PNG uzantılı olabilir.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" onclick="closeMdlScholarUploadFile()">Vazgeç</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mdlUploadHIndexFileAndCount" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">H-Index Değeri</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
<!--                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">-->
<!--                            Google Scholar tabanında bulunan -->
<!--                        </div>-->
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmHIndexFileAndCount" method="post">
                            <input type="hidden" name="criteriaId">
                            <input type="hidden" name="userApplicationFormsId">
                            <input type="hidden" name="pastFile">
                            <div class="form-group">
                                <label class="uaiCriteriaInputName">H-Index Değeri</label>
                                <input type="number" name="uaiCriteriaInputCount" required class="form-control">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Kanıtlayıcı Belge</label>
                                <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                    <input type="text" class="form-control" name="fileName" readonly="">
                                    <span class="input-group-btn">
                                      <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                        <i class="icon wb-upload" aria-hidden="true"></i>
                                        <input type="file" name="file" multiple="" accept="application/pdf,image/jpeg,image/jpg,image/png">
                                      </span>
                                    </span>

                                    &nbsp;<button type="submit" name="btnUploadFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>&nbsp;
                                    <a name="btnShowFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>&nbsp;
                                    <a name="btnDeleteFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>&nbsp;
                                </div>
                                <small>Yükleyeceğiniz dosya .PDF, .JPG, .JPEG veya .PNG uzantılı olabilir.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" onclick="closeMdlHIndexUploadFile()">Vazgeç</button>
            </div>
        </div>
    </div>
</div>