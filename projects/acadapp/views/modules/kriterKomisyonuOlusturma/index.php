<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Kriter Komisyonu Oluşturma</h1>
        <div class="page-header-actions">

        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Bu sayfada her fakülte için en az 3 kişiden oluşan kriter komisyonu oluşturabilirsiniz.
        </div>
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Koimsyon oluştururken aşağıdaki adımları takip ediniz;
            <ul>
                <li><b>Fakülte</b> listesi içerisinden komisyon oluşturacağınız fakülteyi seçiniz,</li>
                <li><b>Akademisyen Ara</b> kısmından ekleyeceğiniz akademisyen adının tamamını veya bir kısmını yazınız,</li>
                <li><b>Arama Sonuçları</b> tablosunda listelenen akademisyenlerden eklemek istediğiniz akademisyen isminin yan tarafındaki yeşil renkli <button class="btn btn-success btn-xs btn-round"> <i class="fa fa-plus"></i> </button> butonuna tıklayınız, </li>
                <li>Seçtiğiniz akademisyen ismi ekranın sol tarafındaki <b>Fakülte Kriter Komisyonu Üyeleri</b> tablosunda görünüyorsa işlem başarılı olmuştur,</li>
                <li>Komisyondan herhangi bir akademisyeni çıkarmak isterseniz <b>Fakülte Kriter Komisyonu Üyeleri</b> tablosunda akademisyen adının yan tarafındaki kırmızı renkli <button class="btn btn-danger btn-xs btn-round"> <i class="fa fa-times"></i> </button> butonuna tıklayınız</li>
            </ul>
        </div>
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <div class="label">Birim</div>
                            <select name="slcDepartment" data-plugin="select2">
                                <option value="">Birim Seçiniz</option>
                                <?php
                                    $allFaculty = $db->from('tUniversityFacultyAndInstutie')
                                                     ->where('ufiStatus',1)
                                                     ->orderBy('ufiName')
                                                     ->all();
                                    foreach ($allFaculty as $faculty):
                                ?>
                                        <option value="<?= $faculty['ufiOBSId'] ?>"><?= $faculty['ufiName'] ?></option>
                                <?php
                                    endforeach;
                                ?>
                            </select>
                        </div>
                        <br>
                        <div class="facultyCriteriaComissioner" style="display: none">
                            <h4 class="example-title">Fakülte Kriter Komisyonu Üyeleri</h4>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align: center">Üye Tipi</th>
                                    <th style="text-align: center">Ünvan Ad Soyad</th>
                                    <th style="text-align: center">İşlem</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="">Akademisyen Ara</label>
                            <form id="frmSearchAuthorFromYoksis" method="post">
                                <div class="input-group">
                                    <input type="text" name="searchWord" class="form-control" placeholder="Arama yapmak için en az 3 harf yazınız">
                                    <span class="input-group-btn">
                                        <button type="submit" class="btn btn-custom btn-sm"> <i class="fa fa-search"></i> Ara </button>
                                    </span>
                                </div>
                            </form>
                        </div>
                        <br>
                        <div class="searchResult" style="display: none">
                            <h4 class="example-title">Arama Sonuçları</h4>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align: center; width: 20px">#</th>
                                    <th style="text-align: center">Üye Tipi</th>
                                    <th style="text-align: center">Ünvan Ad Soyad</th>
                                    <th style="text-align: center">Birim</th>
                                    <th style="text-align: center; width: 30px">İşlem</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
