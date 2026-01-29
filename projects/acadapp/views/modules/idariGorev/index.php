<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">İdari Görev</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllAdminExperiencesFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> İdari Görevlerimi Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz İdari görevleriniz görüntülenmektedir. Aşağıda bulunmayan idari görevlerinizi sisteme eklemek için <b>İdari Görevlerimi Getir</b> butonunu kullanabilirsiniz.
        </div>
        <div class="alert alert-warning alert-dismissible" role="alert">
            Bu sayfa üzerindeki kayıtlarda güncelleme yapmak için, buradaki kaydı silip YÖKSİS üzerinde güncelleme yaptıktan sonra <b>İdari Görevlerimi Getir</b> butonu ile tekrar buraya veri çekiniz.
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
                        <th>Görev Adı</th>
                        <th>Ülke</th>
                        <th>İdari Birim</th>
                        <th>Başlama Yılı</th>
                        <th>Bitiş Yılı</th>
                        <th>Başlama Tam Tarihi</th>
                        <th>Bitiş Tam Tarihi</th>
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

<div class="modal fade example-modal-lg" id="mdlUpdateExperienceDates" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">İdari Görev Tarih Bilgileri</h4>
            </div>
            <form id="frmUpdateExperienceDates" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
<!--                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">-->
<!--                                <b></b> isimli kitabınızın bilgilerini buradan güncelleyebilirsiniz.-->
<!--                            </div>-->
                            <input type="hidden" name="adeId">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Başlangıç Tarihi (GG-AA-YYYY)</label>
                                    <input type="text" class="form-control" name="adeStartDate" value="" data-mask="00-00-0000">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="form-control-label" for="inputBasicLastName">Bitiş Tarihi (GG-AA-YYYY)</label>
                                    <input type="text" class="form-control" name="adeEndDate" value="" data-mask="00-00-0000">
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