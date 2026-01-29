<?php
//    $kadroTipi = decrypt(str_replace(' ','+',str_replace('AZX123TZY','/',$_GET['kadroTipi'])));
//    $kadroId = decrypt(str_replace(' ','+',str_replace('AZX123TZY','/',$_GET['kadroId'])));
$applicationId = decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['applicationId'])));
$staffId = decrypt(str_replace(' ','+',str_replace('ATA57','/',$_GET['staffId'])));
?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Atama Kriterleri Seçimi</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <!--            <button type="submit" style="float:right!important" onclick="getAllMembershipFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Üyeliklerimi Getir</button>-->
        </div>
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
            //                var_dump($applicationId);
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
                    // Akademik kriterler doçent/profesör için ayrı doktora öğretim üyesi için ayrı olduğundan, açılan kadronun tipini ve tablo ismini ona göre oluşturduk.
                    $control = $db->from('tAcademicStaffs')
                        ->where('asId',$staffId)
                        ->first();

                    if($control['asStaffTitle'] == 'Dr. Öğr. Üyesi')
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
                            <td style="width: 150px"> <button class="btn btn-sm btn-custom" onclick="openMdlCriteria('<?= encrypt($item['acCategoryCode']) ?>','<?= encrypt($applicationId) ?>')"> <i class="fa fa-plus"></i> </button> </td>
                        </tr>
                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
        <a class="btn btn-custom float-right text-white" href="<?= URL ?>/basvuruDetay/<?= $_GET['applicationId'] ?>"><i class="fa fa-caret-right"></i> Devam Et</a>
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
                            <input type="hidden" name="applicationId">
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