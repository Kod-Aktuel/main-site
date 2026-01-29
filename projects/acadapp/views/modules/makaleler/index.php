
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Makeleler</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllDocumentsFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Makalelerimi Getir</button>
            <button type="submit" style="float:right!important; margin-right:10px;" class="btn btn-primary btn-round btn-custom" data-toggle="modal" data-target="#mdlUploadExcelFile"> <i class="fa fa-upload"></i> Excel/CSV'den İçeri Aktar</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz yayınlarınız görüntülenmektedir. Aşağıda bulunmayan yayınlarınızı sisteme eklemek için <b>Makalelerimi Getir</b> butonunu kullanabilirsiniz.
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
                            <th>Makale Adı</th>
                            <th>Yazar(lar)ı</th>
                            <th>Türü</th>
                            <th>Yayınlandığı Dergi</th>
                            <th>Yılı</th>
                            <th>Dili</th>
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

<div class="modal fade" id="mdlUploadExcelFile" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Excel/CSV Dosyadan Veri Aktarma</h4>
            </div>
            <!--            <form id="frmUploadFile" method="post">-->
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
<!--                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">-->
<!--                            <b></b> isimli sınavınızın Sınav Sonuç Belgesi'ni burada yükleyebilirsiniz.-->
<!--                        </div>-->
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmUploadExcelFile" method="post">
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Excel/CSV Dosyası</label>
                                <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                    <input type="text" class="form-control" name="excelFileName" readonly="">
                                    <span class="input-group-btn">
                                      <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                        <i class="icon wb-upload" aria-hidden="true"></i>
                                        <input type="file" name="excelFile" multiple="" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                                      </span>
                                    </span>
                                    <button type="submit" name="btnUploadExamFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                </div>
                                <small>Yükleyeceğiniz dosya .xls, .xlsx veya .csv uzantılı olabilir.</small>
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

<div class="modal fade example-modal-lg" id="mdlArticle" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">YÖK-SİS'ten Alınan Makaleler</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            YÖK-SİS servisinden alınan makaleleriniz aşağıda listelenmektedir.
                        </div>
                        <table id="dataTable2" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                            <thead>
                            <tr>
                                <th style="width: 30px!important;">#</th>
                                <th>Makale Adı</th>
                                <th>Yazar(lar)ı</th>
                                <th>Türü</th>
                                <th>Yayınlandığı Dergi</th>
                                <th>Yılı</th>
                                <th>Dili</th>
                                <th>İşlem</th>
                            </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button name="" class="btn btn-custom">Kaydet</button>
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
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
                <h4 class="modal-title">Makaleye İlişkili Dosya Yükleme</h4>
            </div>
<!--            <form id="frmUploadFile" method="post">-->
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                <b></b> isimli makalenize ilişkin dosyaları burada yükleyebilirsiniz.
                            </div>
                            <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                                Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                            </div>
                            <form id="frmArticleFile" method="post">
                                <input type="hidden" name="articleId">
                                <input type="hidden" name="pastArticleFile">
                                <div class="form-group">
                                    <label class="form-control-label" for="inputBasicLastName">Makalenin Fiziksel Hali</label>
                                    <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                        <input type="text" class="form-control" name="articleFileName" readonly="">
                                        <span class="input-group-btn">
                                          <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                            <i class="icon wb-upload" aria-hidden="true"></i>
                                            <input type="file" name="articleFile" multiple="" accept="application/pdf">
                                          </span>
                                        </span>
                                        &nbsp;
                                        <button name="btnUploadArticleFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                        &nbsp;
                                        <a name="btnShowArticleFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>
                                        &nbsp;
                                        <a name="btnDeleteArticleFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>
                                    </div>
                                    <small>Yükleyeceğiniz dosya sadece .PDF uzantılı olabilir.</small>
                                </div>
                            </form>
                            <form id="frmArticleCover" method="post">
                                <input type="hidden" name="articleId">
                                <input type="hidden" name="pastArticleCover">
                                <div class="form-group">
                                    <label class="form-control-label" for="inputBasicLastName">Editör Listesi, Endeks Çıktısı, Kapak</label>
                                    <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                        <input type="text" class="form-control" name="articleCoverName" readonly="">
                                        <span class="input-group-btn">
                                          <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                            <i class="icon wb-upload" aria-hidden="true"></i>
                                            <input type="file" name="articleCover" multiple="" accept="application/pdf">
                                          </span>
                                        </span>
                                        &nbsp;
                                        <button name="btnUploadArticleCover" data-articleId="" class="btn btn-success  btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                        &nbsp;
                                        <a name="btnShowArticleCover" href="" target="_blank" class="btn btn-info  btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>
                                        &nbsp;
                                        <a name="btnDeleteArticleCover" data-articleId="" class="btn btn-danger  btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>
                                    </div>
                                    <small>Yükleyeceğiniz dosya sadece .PDF uzantılı olabilir.</small>
                                </div>
                            </form>
                            <form id="frmArticleRefersList" method="post">
                                <input type="hidden" name="articleId">
                                <input type="hidden" name="pastArticleRefList">
                                <div class="form-group">
                                    <label class="form-control-label" for="inputBasicLastName">Atıf Listesi</label>
                                    <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                        <input type="text" class="form-control" name="articleRefersListName" readonly="">
                                        <span class="input-group-btn">
                                          <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                            <i class="icon wb-upload" aria-hidden="true"></i>
                                            <input type="file" name="articleRefersList" multiple="" accept="application/pdf">
                                          </span>
                                        </span>
                                        &nbsp;
                                        <button class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                        &nbsp;
                                        <a name="btnShowArticleRefList" class="btn btn-info btn-sm" href="" target="_blank" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>
                                        &nbsp;
                                        <a name="btnDeleteArticleRefList" class="btn btn-danger  btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>
                                    </div>
                                    <small>Yükleyeceğiniz dosya sadece .PDF uzantılı olabilir.</small>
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

<div class="modal fade" id="mdlUpdateArticle" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Makale Bilgilerini Düzenleme</h4>
            </div>
            <form id="frmUpdateArticle" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                <b></b> isimli makalenizin bilgilerini buradan güncelleyebilirsiniz.
                            </div>
                            <input type="hidden" name="articleId">
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Makale Adı (*)</label>
                                <input type="text" class="form-control" name="aName" value="" disabled>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Yayın Tarihi (*)</label>
                                <input type="text" class="form-control" name="aDate" value="" data-mask="00/00/0000">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Yayın Dili (*)</label>
                                <input type="text" class="form-control" name="aLang" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Yayınlanan Dergi (*)</label>
                                <input type="text" class="form-control" name="aJournal" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Makale ISSN (*)</label>
                                <input type="text" class="form-control" name="aIssn" value="" disabled>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Makale DOİ (*)</label>
                                <input type="text" class="form-control" name="aDoi" value="" disabled>
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Makale URL (*)</label>
                                <input type="text" class="form-control" name="aUrl" value="">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Yayın Türü (*)</label>
                                <input type="text" class="form-control" name="aType" value="" disabled>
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

<div class="modal fade" id="mdlReferer" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Atıf Sayısı</h4>
            </div>
            <form id="frmReferer" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                <b></b> isimli makalenizin atıf sayısı bilgilerini buradan güncelleyebilirsiniz.
                            </div>
                            <input type="hidden" name="articleId">
                            <div class="row">
                                <div class="col-lg-12">
                                    <label class="form-control-label" for="inputBasicLastName">SCI, SCI-Expanded, SSCI ve AHCI <i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="SCI, SCI-Expanded, SSCI, AHCI tarafından taranan dergilerde; tanınmış uluslararası yayınevleri tarafından yayımlanmış kitaplarda yayımlanan ve adayın yazar olarak yer almadığı yayınlardan her birinde, metin içindeki atıf sayısına bakılmaksızın adayın atıf yapılan her eseri için"></i> </label>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Öncesi</label>
                                        <input type="number" class="form-control" name="aRefCountSCIbefore" value="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Sonrası</label>
                                        <input type="number" class="form-control" name="aRefCountSCIafter" value="">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-control-label" for="inputBasicLastName">SCI, SCI-Expanded, SSCI ve AHCI dışındaki endeksler <i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="SCI, SCI-Expanded, SSCI, AHCI dışındaki endeksler tarafından taranan dergilerde; tanınmış uluslararası yayınevleri tarafından yayımlanmış kitaplarda bölüm yazarı olarak yayımlanan ve adayın yazar olarak yer almadığı yayınlardan her birinde, metin içindeki atıf sayısına bakılmaksızın adayın atıf yapılan her eseri için"></i> </label>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Öncesi</label>
                                        <input type="number" class="form-control" name="aRefCountNotSCIbefore" value="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Sonrası</label>
                                        <input type="number" class="form-control" name="aRefCountNotSCIafter" value="">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <label class="form-control-label" for="inputBasicLastName">Ulusal Hakemli Dergilerdeki Yayınlar <i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Ulusal hakemli dergiler; tanınmış ulusal yayınevleri tarafından yayımlanmış kitaplarda yayımlanan ve adayın yazar olarak yer almadığı yayımlardan her birinde, metin içindeki atıf sayısına bakılmaksızın adayın atıf yapılan her eseri için"></i> </label>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Öncesi</label>
                                        <input type="number" class="form-control" name="aRefCountNationalJournalbefore" value="">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="form-control-label" for="inputBasicLastName">Doktora Sonrası</label>
                                        <input type="number" class="form-control" name="aRefCountNationalJournalafter" value="">
                                    </div>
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

<div class="modal fade example-modal-lg" id="mdlAuthors" aria-hidden="true" role="dialog" tabindex="-1" style="overflow: scroll">
    <div class="modal-dialog modal-lg"  style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Yayın Yazarları</h4>
            </div>
            <form id="frmArticleAuthors" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                Makalenize ait YÖKSİS'ten gelen yazar isimleri aşağıdaki gibidir. <b>Ancak bu yazar isimlerini tekrar sisteme eklemeniz gerekmektedir.</b>
                                <ul class="ulArticleAuthor">
                                </ul>
                            </div>

                            <button type="button" class="btn btn-success btn-sm float-right" name="addArticleAuthor" onclick=""> <i class="fa fa-plus"></i> Yazar Ekle </button>
                            <input type="hidden" name="articleId">
                            <table id="table" class="table table-hover" style="cursor: move">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Yazar Tipi</th>
                                        <th>Ünvan</th>
                                        <th>Ad-Soyad</th>
                                        <th>Birim</th>
                                        <th>İşlem</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-left">
                    <button type="submit" class="btn btn-custom" style="display: none">Kaydet</button>
                    <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade example-modal-lg" id="mdlAddArticleAuthor" aria-hidden="true" role="dialog" tabindex="-1" style="overflow: scroll">
    <div class="modal-dialog modal-lg" style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Yayın Yazar Ekleme</h4>
            </div>
<!--            <form id="frmReferer" method="post">-->
                <div class="modal-body">
                    <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                        Önceki makalelerinizde birlikte çalıştığınız akademisyenler aşağıda listelenmektedir.
                    </div>
                    <table id="tableSuggest" class="table table-hover" style="display: block; max-height: 300px; overflow-y: scroll;">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Ünvan</th>
                            <th>Ad-Soyad</th>
                            <th>Birim</th>
                            <th>Çalışma Alanı</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

                    <hr>

                    <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                        Farklı bir yazar eklemek için aşağıdaki arama alanına <strong>en az 3 harf</strong> yazınız
                    </div>
                    <form id="frmSearchAuthorFromYoksis" method="post">
                        <input type="hidden" name="articleId">
                        <div class="form-group">
                            <label for="">Akademisyen adını yazınız</label>
                            <div class="input-group">
                                <input type="text" name="searchWord" class="form-control">
                                <span class="input-group-btn">
                                            <button type="submit" class="btn btn-custom btn-sm"> <i class="fa fa-search"></i> Ara </button>
                                        </span>
                            </div>
                        </div>
                    </form>
                    <table id="table" class="table table-hover" style="display: none; max-height: 50vh; overflow-y: scroll;">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Yazar Tipi</th>
                            <th>Ünvan</th>
                            <th>Ad-Soyad</th>
                            <th>Birim</th>
                            <th>Çalışma Alanı</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                    <div class="authorWarning" style="display: none">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Aradığınız yazar bilgisi YÖK servisinde bulunamadı. Bu yazarı, aşağıdaki <strong>"Manuel Yazar Ekle"</strong> butonuna tıklayarak manuel ekleyebilirsiniz.
                        </div>
                        <button class="btn btn-custom" name="openMdlAddManualAuthor" onclick="openMdlAddManualAuthor" style="display: block; margin: 0 auto;"> <i class="fa fa-plus"></i> Manuel Yazar Ekle</button>
                    </div>
                </div>
                <div class="modal-footer text-left">
<!--                    <button type="submit" class="btn btn-custom">Kaydet</button>-->
                    <button type="button" id="closeMdlAddArticleAuthor" class="btn btn-sm btn-white" onclick="">Vazgeç</button>
                </div>
<!--            </form>-->
        </div>
    </div>
</div>

<div class="modal fade example-modal-lg" id="mdlAddManualAuthor" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Manuel Yazar Ekleme</h4>
            </div>
            <form id="frmAddManualAuthor" method="post">
                <input type="hidden" name="articleId">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <!--<div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                ÖSYM servisinden <strong>gelmeyen</strong> sınav puanlarınızı buradan ekleyebilirsiniz.
                            </div>-->
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="">Yazar Tipi</label>
                                    <select name="authorType" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <?php
                                            $authorTypes = $db->from('tAuthorType')->all();
                                            foreach ($authorTypes as $authorType):
                                        ?>
                                            <option value="<?= $authorType['atId'] ?>"><?= $authorType['atName'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Yazar Ünvan</label>
                                    <select name="authorTitle" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="DOKTORA ÖĞRENCİSİ">Doktora Öğrencisi</option>
                                        <option value="YÜKSEK LİSANS ÖĞRENCİSİ">Yüksek Lisans Öğrencisi</option>
                                        <option value="ÖĞRETİM GÖREVLİSİ">Öğretim Görevlisi</option>
                                        <option value="ÖĞRETİM GÖREVLİSİ DOKTOR">Öğretim Görevlisi Doktor</option>
                                        <option value="ARAŞTIRMA GÖREVLİSİ">Araştırma Görevlisi</option>
                                        <option value="ARAŞTIRMA GÖREVLİSİ DOKTOR">Araştırma Görevlisi Doktor</option>
                                        <option value="DOKTOR ÖĞRETİM ÜYESİ">Doktor Öğretim Üyesi</option>
                                        <option value="DOÇENT">Doçent</option>
                                        <option value="PROFESÖR">Profesör</option>
                                        <option value="Diğer">Diğer</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Yazar Adı - Soyadı</label>
                                    <input type="text" name="authorNameSurname" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Yazar E-Posta Adresi</label>
                                    <input type="email" name="authorMail" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-left">
                    <button type="submit" class="btn btn-sm btn-custom"> <i class="fa fa-save"></i> Kaydet</button>
                    <button class="btn btn-sm btn-white" onclick="closeMdlAddManualAuthor()"><i class="fa fa-times"></i> Kapat</button>
                </div>
            </form>
        </div>
    </div>
</div>