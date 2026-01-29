<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Tamamlanmış Başvurular</h1>
        <div class="page-header-actions">

        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağdıdaki tabloda sistemde tamamlanmış olan başvurular listelenmiştir.
        </div>

        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <table id="dataTable" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                    <thead>
                    <tr>
                        <th style="width: 30px!important;">#</th>
                        <th>Başvuru Sahibi</th>
                        <th>Başvuru Yapılan Kadro Tipi</th>
                        <th>Başvuru Yapılan Fakülte</th>
                        <th>Başvuru Yapılan A.B.D.</th>
                        <th>Başvuru Şartı</th>
                        <th>Başvuru Detayları</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $query = $db->from('tUserApplications ua')
                                ->join('tUsers u','u.uId = ua.uaUserId')
                                ->join('tAcademicStaffs acs', 'acs.asId = ua.uaStaffId')
                                ->join('tUniversityFacultyAndInstutie ufi','ufi.ufiOBSId = acs.asFacultyObsId')
                                ->join('tUniversityDepartmentAndABD uda','uda.udaOBSId = acs.asABDObsId')
                                ->join('tCriteriaCommissioner cc','cc.ccFacultyOBSId = acs.asFacultyObsId')
                                ->leftjoin('tCriteriaCommissionerFiles ccf','ccf.ccfCommissionerId = cc.ccUserId and ccf.ccfAplicationId = ua.uaId')
                                ->where('uaConfirmStatus', 2)
                                ->where('ccUserId', $_SESSION['uId'])
                                ->all();
                    $i = 1;
                    foreach ($query as $item):
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $item['uTitle'].' '.$item['uName'].' '.$item['uSurname'] ?></td>
                            <td><?= $item['asStaffTitle'] ?> </td>
                            <td><?= $item['ufiName'] ?></td>
                            <td><?= $item['udaName'] ?></td>
                            <td><?= $item['asRequirement'] ?></td>
                            <td> <a class="btn btn-custom btn-xs" href="<?= URL.'/basvuruDetay/'.str_replace('/','ATA57',encrypt($item['uaApplicationFormId'])) ?>"> <i class="fa fa-search"></i> Detay Görüntüle</a> </td>
                            <td>
                                <?php if($item['ccfFiles']): ?>
                                    <a class="btn btn-success btn-xs" href="/files/criteriaCommissionerFiles/<?= $item['ccfFiles'] ?>" target="_blank"> <i class="fa fa-eye"></i> Raporu Görüntüle</a>
                                <?php else: ?>
                                    <button class="btn btn-info btn-xs" onclick="openMdlUploadFile('<?= encrypt($item['uaId']) ?>','<?= $item['uTitle'].' '.$item['uName'].' '.$item['uSurname'] ?>','<?= $item['ccfFiles'] ?>')"> <i class="fa fa-upload"></i> Rapor Yükle</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php
                    $i++;
                    endforeach;
                    ?>
                    </tbody>
                </table>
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
                <h4 class="modal-title">Rapor Yükleme</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                    <b></b> adlı kullanıcının başvurusu için hazırladığınız raporu sisteme yükleyiniz.
                </div>
                <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                    Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                </div>
                <form id="frmFileUpload" method="post">
                    <input type="hidden" name="applicationId">
                    <input type="hidden" name="pastFile">
                    <div class="form-group">
                        <label class="form-control-label" for="inputBasicLastName">İnceleme Raporu</label>
                        <div class="input-group input-group-file" data-plugin="inputGroupFile">
                            <input type="text" class="form-control" name="fileName" readonly="">
                            <span class="input-group-btn">
                              <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                <i class="icon wb-upload" aria-hidden="true"></i>
                                <input type="file" name="file" multiple="" accept=".doc,.docx,.pdf">
                              </span>
                            </span>

                            &nbsp;<button type="submit" name="btnUploadFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>&nbsp;
                            <a name="btnShowFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>&nbsp;
                            <a name="btnDeleteFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>&nbsp;
                        </div>
                        <small>Yükleyeceğiniz dosya .PDF, .DOC veya .DOCX uzantılı olabilir.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
        </div>
    </div>
</div>