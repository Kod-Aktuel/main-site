<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Yabancı Dil Puanları</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <button class="btn btn-custom btn-round float-right" onclick="openAddManualScore()"> <i class="fa fa-plus"></i> Manuel Sınav Ekle </button>
            <button type="submit" style="float:right!important; margin-right: 10px;" onclick="getAllScoresFromWebService()" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-download"></i> Puanlarımı Getir</button>
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sisteme eklediğiniz yabancı dil puanlarınız görüntülenmektedir. Aşağıda bulunmayan puanlarınız sisteme eklemek için <b>Puanlarımı Getir</b> butonunu kullanabilirsiniz.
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
                        <th>Dil</th>
                        <th>Sınav Adı</th>
                        <th>Yılı</th>
                        <th>Sınav Tarihi</th>
                        <th>Puan</th>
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

<div class="modal fade example-modal-lg" id="mdlScoresFromWebService" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">ÖSYM'den Alınan Sınav Puanlarınız</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            ÖSYM servisinden alınan sınav puanlarınız aşağıda listelenmektedir.
                        </div>
                        <table id="table" class="table table-hover">
                            <thead>
                            <tr>
                                <th style="width: 30px!important;">#</th>
                                <th>Dil</th>
                                <th>Sınav Yılı</th>
                                <th>Sınav Adı</th>
                                <th>Sınav Tarihi</th>
                                <th>Puan</th>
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
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Kapat</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade example-modal-lg" id="mdlAddManualScore" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Manuel Sınav Puanı Ekleme</h4>
            </div>
            <form id="frmAddManualScore" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                ÖSYM servisinden <strong>gelmeyen</strong> sınav puanlarınızı buradan ekleyebilirsiniz.
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="">Sınav Türü</label>
                                    <select name="examType" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="YÖKDİL">YÖKDİL</option>
                                        <option value="YDS">YDS</option>
                                        <option value="ÜDS">ÜDS</option>
                                        <option value="KPDS">KPDS</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Sınav Alanı</label>
                                    <select name="examArea" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="FEN BİLİMLERİ">FEN BİLİMLERİ</option>
                                        <option value="SOSYAL BİLİMLER">SOSYAL BİLİMLER</option>
                                        <option value="SAĞLIK BİLİMLERİ">SAĞLIK BİLİMLERİ</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Sınav Dili</label>
                                    <select name="examLang" class="form-control" required>
                                        <option value="">Seçiniz</option>
                                        <option value="İNGİLİZCE">İNGİLİZCE</option>
                                        <option value="ALMANCA">ALMANCA</option>
                                        <option value="RUSÇA">RUSÇA</option>
                                        <option value="FRANSIZCA">FRANSIZCA</option>
                                        <option value="İSPANYOLCA">İSPANYOLCA</option>
                                        <option value="ARAPÇA">ARAPÇA</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Sınav Yılı</label>
                                    <input type="number" name="examYear" class="form-control" data-mask="0000" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Puan</label>
                                    <input type="number" step="0.01" name="examScore" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="">Sınav Tarihi</label>
                                    <input type="text" name="examDate" class="form-control" data-mask="00-00-0000" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-left">
                    <button type="submit" class="btn btn-sm btn-custom"> <i class="fa fa-save"></i> Kaydet</button>
                    <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)"><i class="fa fa-times"></i> Kapat</button>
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
                <h4 class="modal-title">Sınava İlişkili Dosya Yükleme</h4>
            </div>
            <!--            <form id="frmUploadFile" method="post">-->
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            <b></b> isimli sınavınızın Sınav Sonuç Belgesi'ni burada yükleyebilirsiniz.
                        </div>
                        <div class="alert alert-alt alert-primary alert-dismissible alert-danger" role="alert">
                            Yükleyeceğiniz dosyayı seçtikten sonra yeşil renkli <b> <i class="fa fa-upload"></i> Yükle</b> butonuna tıklayınız
                        </div>
                        <form id="frmExamFile" method="post">
                            <input type="hidden" name="examId">
                            <input type="hidden" name="pastExamFile">
                            <div class="form-group">
                                <label class="form-control-label" for="inputBasicLastName">Sınav Sonuç Belgesi</label>
                                <div class="input-group input-group-file" data-plugin="inputGroupFile">
                                    <input type="text" class="form-control" name="examFileName" readonly="">
                                    <span class="input-group-btn">
                                      <span class="btn btn-outline btn-file" data-toggle="tooltip" data-placement="top" title="Dosya Seç">
                                        <i class="icon wb-upload" aria-hidden="true"></i>
                                        <input type="file" name="examFile" multiple="" accept="application/pdf,image/jpeg,image/jpg,image/png">
                                      </span>
                                    </span>
                                    &nbsp;
                                    <button type="submit" name="btnUploadExamFile" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Yükle"> <i class="fa fa-upload"></i></button>
                                    &nbsp;
                                    <a name="btnShowExamFile" href="" target="_blank" class="btn btn-info btn-sm" data-toggle="tooltip" data-placement="top" title="Görüntüle"> <i class="fa fa-eye"></i></a>
                                    &nbsp;
                                    <a name="btnDeleteExamFile" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Sil"> <i class="fa fa-trash"></i></a>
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