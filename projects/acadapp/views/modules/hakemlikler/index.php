<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Hakemlik</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllRefereeingsFromWebService()" class="btn btn-round btn-custom"> <i class="fa fa-download"></i> Hakemliklerimi Getir</button>
            <button type="button" style="margin-right: 5px;" class="btn btn-round btn-custom" data-toggle="modal" data-target="#mdlAddRefereeings"><i class="fa fa-plus"></i> Manuel Kayıt Ekle</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz hakemlikleriniz görüntülenmektedir. Aşağıda bulunmayan hakemlikleriniz sisteme eklemek için <b>Hakemliklerimi Getir</b> butonunu kullanabilirsiniz.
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
                        <th>Yayın Evi</th>
                        <th>Alan</th>
                        <th>Tür</th>
                        <th>Kapsam</th>
                        <th>Dil</th>
                        <th>Endex</th>
                        <th>Veri Kaynağı</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade example-modal-lg" id="mdlAddRefereeings" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Manuel Kayıt Ekleme/Düzenleme</h4>
            </div>
            <form id="frmAddRefereeings" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <input type="hidden" name="rId">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Kapsam</label>
                                    <select name="rScope" id="" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="Ulusal">Ulusal</option>
                                        <option value="Uluslararası">Uluslararası</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Hakemlik Türü</label>
                                    <select name="rType" id="" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="Dergi">Dergi</option>
                                        <option value="Bildiri Kitabı">Bildiri Kitabı</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Yayın Dili</label>
                                    <select name="rLanguage" id="" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="Türkçe">Türkçe</option>
                                        <option value="İngilizce">İngilizce</option>
                                        <option value="Arapça">Arapça</option>
                                        <option value="Farsça">Farsça</option>
                                        <option value="Rusça">Rusça</option>
                                        <option value="Fransızca">Fransızca</option>
                                        <option value="İtalyanca">İtalyanca</option>
                                        <option value="İspanyolca">İspanyolca</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Sayısı</label>
                                    <input type="number" class="form-control" name="rCount" value="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Endeks</label>
                                    <input type="text" class="form-control" name="rIndex" value="">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Yayın Evi</label>
                                    <input type="text" class="form-control" name="rPublishPlace" value="">
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="inputBasicLastName">Alanı</label>
                                    <input type="text" class="form-control" name="rField" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-left">
                    <button type="submit" class="btn btn-custom">Kaydet</button>
                    <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
                </div>
            </form>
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
                <h4 class="modal-title">Manuel Kayıt İle İlişkili Dosya Yükleme</h4>
            </div>
            <!--            <form id="frmUploadFile" method="post">-->
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmFile" method="post">
                            <input type="hidden" name="rId">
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
                <!--                    <button type="submit" class="btn btn-custom">Kaydet</button>-->
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
            <!--            </form>-->
        </div>
    </div>
</div>