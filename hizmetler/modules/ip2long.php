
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
                            <h3>ip2long Converter</h3>
                            <form action="<?= $url['path'] ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">Dönüştürülecek IP Adresi</label>
                                    <input type="text" autofocus name="key" class="form-control" value="<?= isset($_POST['key']) ? $_POST['key'] : null ?>">
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Dönüştür</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key']) && filter_var($_POST['key'], FILTER_VALIDATE_IP)): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                                Şifreli metin: <b><?= ip2long($_POST['key']) ?></b>
                            </div>
                            <?php elseif (isset($_POST['key']) && !filter_var($_POST['key'], FILTER_VALIDATE_IP)): ?>
                            <div class="bg-danger-soft p-3 mt-4 rounded-custom"">
                                Lütfen geçerli bir IP adresi giriniz!
                            </div>
                            <?php endif; ?>
                    </div>
                </div>
                <hr>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>ip2long Nedir?</h4>
                        <p>
                            ip2long fonksiyonu bir IPv4 adresini uzun tamsayı (long integer) veri türüne dönüştürür.
                            Bu sayede IP adreslerini basit ve rahat bir şekilde veritabanında tutabilirsiniz.
                        </p>
                    </div>
                </div>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>What is ip2long?</h4>
                        <p>
                            The ip2long function enlarges an IPv4 address integer (long integer) data.
                            This way you can keep IP addresses in a simple and useful application.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <?php require 'components/moduleSideMenu.php'; ?>
        </div>
    </div>
    </div>
</section>