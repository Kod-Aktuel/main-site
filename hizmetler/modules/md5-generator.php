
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
                            <h3>MD5 Generator</h3>
                            <form action="<?= CURRENT_PATH ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">Şifrelenecek Veri</label>
                                    <textarea name="key" autofocus class="form-control" style="height:200px"><?= isset($_POST['key']) ? $_POST['key'] : null ?></textarea>
                                </div>
                                <div class="form-group">
                                    <div class="g-recaptcha" data-sitekey="6LeW0wEhAAAAAKMxHiTyg_HqvTUJQaGgDSOgdTfO"></div>
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Şifrele</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key'])): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                                Şifreli metin: <b><?= md5($_POST['key']) ?></b>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <hr>
                    <div class="card rounded-custom mt-5">
                        <div class="card-body p-5">
                            <h4>MD5 Şifreleme Nedir?</h4>
                            <p>MD5 (Message-Digest algorithm 5), yaygın olarak kullanılan bir şifreleme fonksiyonudur.
                                MIT (Massachusetts Institute of Technology)'de görev yapan Prof. Ron Rivest tarafından 1991
                                yılında geliştirilen algoritma karmaşık yapısı sayesinde güçlü şifreli metinler elde etmektedir.
                                Girilen metnin boyutundan bağımsız olarak çıkışta 129-bit uzunluğunda 32 karakterli 16'lık
                                sayı sisteminden bir dizi elde edilir. MD5 algoritması ile elde edilen bir şifreli metnin geri
                                dönüşü yoktur.
                            </p>
                        </div>
                    </div>
                    <div class="card rounded-custom mt-5">
                        <div class="card-body p-5">
                            <h4>What is an MD5 hash?</h4>
                            <p>
                                An MD5 hash is created by taking a string of an any length and encoding it into a 128-bit fingerprint.
                                Encoding the same string using the MD5 algorithm will always result in the same 128-bit hash output.
                                MD5 hashes are commonly used with smaller strings when storing passwords, credit card numbers or
                                other sensitive data in databases such as the popular MySQL. This tool provides a quick and easy
                                way to encode an MD5 hash from a simple string of up to 256 characters in length.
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