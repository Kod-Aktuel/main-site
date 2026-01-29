<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Kitaplar</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button type="submit" style="float:right!important" onclick="getAllBooksFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Kitaplarımı Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz kitaplarınız görüntülenmektedir. Aşağıda bulunmayan kitaplarınızı sisteme eklemek için <b>Kitaplarımı Getir</b> butonunu kullanabilirsiniz.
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
                        <th>Kitap Adı</th>
                        <th>Bölüm Adı</th>
                        <th>Yazar(lar)ı</th>
                        <th>Türü</th>
                        <th>Yayın Evi</th>
                        <th>Yılı</th>
                        <th>Kapsamı</th>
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

<div class="modal fade example-modal-lg" id="mdlAuthors" aria-hidden="true" role="dialog" tabindex="-1" style="overflow: scroll">
    <div class="modal-dialog modal-lg"  style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Kitap Yazarları</h4>
            </div>
            <form id="frmArticleAuthors" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                Kitabınıza ait YÖKSİS'ten gelen yazar isimleri aşağıdaki gibidir. <b>Ancak bu yazar isimlerini tekrar sisteme eklemeniz gerekmektedir.</b>
                                <ul class="ulArticleAuthor">
                                </ul>
                            </div>

                            <button type="button" class="btn btn-success btn-sm float-right" name="addArticleAuthor" onclick=""> <i class="fa fa-plus"></i> Yazar Ekle </button>
                            <input type="hidden" name="articleId">
                            <table id="table" class="table table-hover" style="cursor: move">
                                <thead>
                                <tr>
                                    <th>#</th>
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
                <h4 class="modal-title">Kitap Yazar Ekleme</h4>
            </div>
            <!--            <form id="frmReferer" method="post">-->
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">

                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            Önceki kitaplarınızda birlikte çalıştığınız akademisyenler aşağıda listelenmektedir.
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