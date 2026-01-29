<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Öğrenim Bilgisi</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllEducationInfoFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Öğrenim Bilgisi Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz öğrenim bilginiz görüntülenmektedir. Aşağıda bulunmayan öğrenim bilgisini sisteme eklemek için <b>Öğrenim Bilgisi Getir</b> butonunu kullanabilirsiniz.
        </div>
        <div class="alert alert-warning alert-dismissible" role="alert">
            Bu sayfa üzerindeki kayıtlarda güncelleme yapmak için, buradaki kaydı silip YÖKSİS üzerinde güncelleme yaptıktan sonra <b>Öğrenim Bilgisi Getir</b> butonu ile tekrar buraya veri çekiniz.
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
                        <th>Öğrenim Derecesi</th>
                        <th>Üniversite</th>
                        <th>Fakülte</th>
                        <th>Program</th>
                        <th>ABD</th>
                        <th>Tez</th>
                        <th>Tarih</th>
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
