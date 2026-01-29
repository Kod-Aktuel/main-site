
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
                            <h3>URL Encode</h3>
                            <form action="<?= CURRENT_PATH ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">URL Formatına Dönüştürülecek Metin</label>
                                    <textarea name="key" autofocus class="form-control" style="height:200px"><?= isset($_POST['key']) ? $_POST['key'] : null ?></textarea>
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Dönüştür</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key'])): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                            URL Formatı: <b><?= urlencode($_POST['key']) ?></b>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <hr>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>URL Encode Nedir?</h4>
                        <p>
                            urlencode() fonksiyonu web tarayıcılarının adres çubuğundaki URL (Uniform Resource Locator - Evrensel Kaynak Konumu Belirleyici) adreslerinde, normal metin olarak yazılmış verinin ASCII kodlanmış
                            karşılığını veren fonksiyondur. Web tarayıcılarının adres çubuğu gönderilen verinin ASCII karşılığını okuyarak işlem yapar. Ancak türkçe karakterler ve özel karakterlerin (boşluk karakteri, soru işareti vb.) ASCII karşılıklarının
                            adres çubuğuna gönderilmesi gerekir. Bu işlem, kullanıcı tarafından yapılmazsa, tarayıcı yapar.
                        </p>
                        <p>
                            URL Encode ile kodlanmış bir verinin orjinal halini görüntülemek için <a href="/url-decode">urldecode()</a> fonksiyonu kullanılabilir.
                        </p>
                    </div>
                </div>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>What is URL Encode?</h4>
                        <p>
                            The urlencode() function is the function that gives the ASCII encoded equivalent of the data written as normal text in the URL (Uniform Resource Locator) addresses in the address bar of web browsers. The address bar of web browsers reads the ASCII equivalent of the sent data. However, the ASCII equivalents of Turkish characters and special characters (space character, question mark, etc.) must be sent to the address bar. If this action is not done by the user, the browser does.
                        </p>
                        <p>
                            The <a href="/url-decode">urldecode()</a> function can be used to view the original version of a data encoded with URL Encode.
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