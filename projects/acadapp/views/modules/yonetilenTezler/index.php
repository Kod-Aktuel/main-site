<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Yönetilen Tezler</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllManagedThesisFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Yönettiğim Tezleri Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz tezler görüntülenmektedir. Aşağıda bulunmayan tezleri sisteme eklemek için <b>Yönettiğim Tezleri Getir</b> butonunu kullanabilirsiniz.
        </div>
        <div class="alert alert-warning alert-dismissible" role="alert">
            Bu sayfa üzerindeki kayıtlarda güncelleme yapmak için, buradaki kaydı silip YÖKSİS üzerinde güncelleme yaptıktan sonra <b>Yönettiğim Tezleri Getir</b> butonu ile tekrar buraya veri çekiniz.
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
                        <th>Tür</th>
                        <th>Tez Adı</th>
                        <th>Yazar Adı</th>
                        <th>Üniversite</th>
                        <th>Enstitü</th>
                        <th>A.B.D.</th>
                        <th>Durumu</th>
                        <th>Bitiş Tarihi</th>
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

<div class="modal fade example-modal-lg" id="mdlUpdateBook" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Kitap Bilgilerini Düzenleme</h4>
            </div>
            <form id="frmUpdateArticle" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                <b></b> isimli kitabınızın bilgilerini buradan güncelleyebilirsiniz.
                            </div>
                            <input type="hidden" name="bBookId">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Kitap Adı</label>
                                    <input type="text" class="form-control" name="bName" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Türü</label>
                                    <input type="text" class="form-control" name="bType" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Katkı Seviyesi</label>
                                    <input type="text" class="form-control" name="bContributionLevel" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Bölüm Adı</label>
                                    <input type="text" class="form-control" name="bSectionName" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Editör(ler)</label>
                                    <input type="text" class="form-control" name="bEditors" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Yayın Evi</label>
                                    <input type="text" class="form-control" name="bPublisher" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Yayın Dili</label>
                                    <input type="text" class="form-control" name="bPublishLang" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Yayın Yılı</label>
                                    <input type="text" class="form-control" name="bYear" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Kapsamı</label>
                                    <input type="text" class="form-control" name="bScope" value="" disabled>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">ISBN</label>
                                    <input type="text" class="form-control" name="bISBN" value="" disabled>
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