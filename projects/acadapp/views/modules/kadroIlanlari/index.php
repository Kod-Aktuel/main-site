<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Kadro İlanları</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <a href="/kadroIlaniEkleme" style="float:right!important" onclick="" class="btn btn-primary btn-round btn-custom text-white"> <i class="fa fa-plus"></i> Yeni Kadro İlanı</a>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz tüm kadro ilanları listelenmektedir.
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
                        <th>Fakülte/Yüksek Okul</th>
                        <th>A.B.D.</th>
                        <th>Kadro Ünvanı</th>
                        <th>Derecesi</th>
                        <th>Adedi</th>
                        <th>İlan Baş. Tarihi</th>
                        <th>İlan Bit. Tarihi</th>
                        <th>İlan Şartları</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = $db->from('tAcademicStaffs ass')
                                        ->join('tUniversityFacultyAndInstutie ufi','ufi.ufiOBSId = ass.asFacultyObsId')
                                        ->join('tUniversityDepartmentAndABD uda','uda.udaOBSId = ass.asABDObsId')
                                        ->join('tAcademicTitles at','at.atId = ass.asStaffTitle')
                                        ->where('asStatus',1)
                                        ->all();
                            $i = 1;
                            foreach ($query as $row):
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $row['ufiName'] ?></td>
                            <td><?= $row['udaName'] ?></td>
                            <td><?= $row['atName'] ?></td>
                            <td><?= $row['asRate'] ?></td>
                            <td><?= $row['asCount'] ?></td>
                            <td><?= $row['asStartDate'] ?></td>
                            <td><?= $row['asEndDate'] ?></td>
                            <td><button class="btn btn-custom btn-round btn-sm" onclick="openStaffReq('<?= encrypt($row['asId']) ?>')" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-search"></i> </button></td>
                            <td>
                                <button class="btn btn-sm btn-round btn-custom" data-toggle="tooltip" data-placement="top" title="Düzenle"> <i class="fa fa-pencil"></i></button>
                                <button class="btn btn-sm btn-round btn-danger" onclick="deleteStaff('<?= encrypt($row['asId']) ?>')" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        <?php $i++; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade example-modal-lg" id="mdlStaffReq" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">İlan Şartları</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for=""><b>Fakülte/Yüksek Okul</b></label>
                            <p class="facultyName">Kamuran</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for=""><b>A.B.D.</b></label>
                            <p class="abdName">Kamuran Anabilim Dalı</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for=""><b>Kadro Ünvanı</b></label>
                            <p class="staffTitle">Doçen Doktro</p>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group">
                            <label for=""><b>İlan Şartları</b></label>
                            <p class="staffReq"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Kapat</button>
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
                <h4 class="modal-title">Kanıtlayıcı Dosya Yükleme</h4>
            </div>
            <!--            <form id="frmUploadFile" method="post">-->
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            <b></b> isimli kaydınızın kanıtlayıcı belgesini burada yükleyebilirsiniz.
                        </div>
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmFileUpload" method="post">
                            <input type="hidden" name="recordId">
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
                                    &nbsp;
                                    <button type="submit" name="btnUploadFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                    &nbsp;
                                    <a name="btnShowFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>
                                    &nbsp;
                                    <a name="btnDeleteFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>
                                </div>
                                <small>Yükleyeceğiniz dosya .PDF, .JPG, .JPEG veya .PNG uzantılı olabilir.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <!--<button type="submit" class="btn btn-custom">Kaydet</button>-->
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
            <!--</form>-->
        </div>
    </div>
</div>