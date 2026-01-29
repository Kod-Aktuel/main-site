
<section class="page-header position-relative overflow-hidden ptb-120 bg-dark" style="background: url('https://kodaktuel.com/assets/img/page-header-bg.svg')no-repeat bottom left">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-8 col-12">
                <div class="company-info-wrap align-items-center">
                    <div class="company-overview">
                        <h1 class="display-5 fw-bold"><?= $allModules[CURRENT_PATH]['title'] ?></h1>
                        <p class="lead mb-0"><?= $allModules[CURRENT_PATH]['desc'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-circle rounded-circle circle-shape-3 position-absolute bg-dark-light right-5"></div>
    </div>
</section>
<section class="integration-details ptb-120">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-8 pe-lg-5">
                <div class="integration-details-wrap">
                    <div class="card rounded-custom mb-5">
                        <div class="card-body p-5">
                            <h3>T.C. Kimlik No Doğrulama</h3>
                            <form action="<?= CURRENT_PATH ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">T.C. Kimlik No</label>
                                    <input type="text" autofocus name="key" class="form-control" value="<?= isset($_POST['key']) ? $_POST['key'] : null ?>">
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Kontrol Et</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key']) && tcDogrula($_POST['key'])): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                                Sonuç: <b>T.C. Kimlik No GEÇERLİ</b>
                            </div>
                            <?php elseif (isset($_POST['key']) && !tcDogrula($_POST['key'])): ?>
                            <div class="bg-danger-soft p-3 mt-4 rounded-custom"">
                                Sonuç: <b>T.C. Kimlik No GEÇERLİ DEĞİL!</b>
                            </div>
                            <?php endif; ?>
                </div>
            </div>
            <hr>
            <div class="card rounded-custom mt-5">
                <div class="card-body p-5">
                    <h4>T.C. Kimlik Numarası Doğrulama Algoritması Nasıl Çalışır?</h4>
                    <p>
                        TC Kimlik Numarası, Türk Vatandaşlarına verilen ve kişiye özgü olan 11 haneli bir numaradır. Her ne kadar bu konu üzerine resmi bir açıklama göremesem de bu numara sıradan veya rastgele değil, belirli bir kurala göre verilmektedir. Numaranın matematiksel bir algoritmayla oluşturulmasının yanında, sadece çift sayılar olması ve diğer aile bireylerine verilen kimlik numaralarının da belirli bir sistematiği bulunması gibi ilginç bir kaç durumuda bulunmaktadır. Kısaca Tc Kimlik Numarasının oluşturulması algoritmasını açıklayıp, bir kaç kod parçası ile örneklendirelim.
                        <br><br>Tc Kimlik Numarası aslında 9 haneden oluşmaktadır, son 2 hanesi de kontrol/doğrulama amaçlı eklenmiştir. Kimlik numarası 0 ile başlayamaz. İlk 9 rakam kullanılarak 10. hane, ilk 10 rakam kullanılarak da 11. hane elde edilmektedir.
                        <br><br>1., 3., 5., 7. ve 9. hanelerdeki rakamlar toplanır, 7 ile çarpılır ve 2., 4., 6. ve 8. hanelerdeki rakamların toplamı çıkarılır. Elde edilen sonucun birler basamağı (mod 10) kimlik numarasının 10. hanesini vermektedir.
                        <br><br>Kimlik numarasının ilk 9 hanesi ile yukarıdaki yöntemle elde ettiğimiz 10. haneyi topladığımızda birler basamağı (mod 10) 11. haneyi vermektedir.
                    </p>
                </div>
            </div>
            <blockquote class="bg-white custom-shadow p-5 mt-5 rounded-custom border-4 border-danger border-top">
                <p class="text-muted">
                    Bu sayfa sadece bilgilendirme, eğitim ve test amacı ile kurulmuş olup başka herhangi bir amaç taşımamaktadır. Sayfalardaki bilgileri kullanarak yapılacak her işlem sadece kullanan kişinin sorumluluğundadır. Doğrulama için girilen hiçbir T.C. kimlik numarası kayıt altına alınmamaktadır.
                </p>
            </blockquote>
        </div>
    </div>
    <div class="col-lg-4">
        <?php require 'components/moduleSideMenu.php'; ?>
    </div>
    </div>
    </div>
</section>