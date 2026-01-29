<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Araştırma / Sertifika / Diğer</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllResearchAndCertificateFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Araştırma / Sertifikalarımı Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz araştırmalarınız / sertifikalarınız görüntülenmektedir. Aşağıda bulunmayan araştırma / sertifikalarınızı sisteme eklemek için <b>Araştırma / Sertifikalarımı Getir</b> butonunu kullanabilirsiniz.
        </div>
        <div class="alert alert-warning alert-dismissible" role="alert">
            Bu sayfa üzerindeki kayıtlarda güncelleme yapmak için, buradaki kaydı silip YÖKSİS üzerinde güncelleme yaptıktan sonra <b>Araştırma / Sertifikalarımı Getir</b> butonu ile tekrar buraya veri çekiniz.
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
                        <th>Adı</th>
                        <th>Tür</th>
                        <th>İçerik</th>
                        <th>Yer</th>
                        <th>Başlangıç Tarihi</th>
                        <th>Bitiş Tarihi</th>
                        <th>Kişi Sayısı</th>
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
                <!--                    <button type="submit" class="btn btn-custom">Kaydet</button>-->
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
            <!--            </form>-->
        </div>
    </div>
</div>