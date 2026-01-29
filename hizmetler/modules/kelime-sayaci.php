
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
                            <h3>Kelime Sayacı</h3>
                            <form action="<?= CURRENT_PATH ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">Giriş Metni</label>
                                    <textarea name="key" class="form-control" autofocus style="height:200px"><?= isset($_POST['key']) ? $_POST['key'] : null ?></textarea>
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Bul</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key'])): $result = str_word_count($_POST['key'],1,'üÜğĞıİşŞöÖçÇ0123456789');?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                            Sonuç: <b><?= count($result) ?></b>
                            </div>
                            <div class="bg-info-soft p-3 mt-4 rounded-custom"">
                            Giriş metnindeki kelimeler: <b><?php echo implode(' - ', $result); ?></b>
                            </div>
                            <?php endif; ?>
                    </div>
                </div>
                <hr>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>Kelime Sayacı Nedir?</h4>
                        <p>
                            Kelime sayacı uygulaması, giriş parametresi olarak verilen bir metin parçacığında kaç kelimenin bulunduğunu hesaplayan online bir araçtır. Kelime sayacı uygulaması ile,
                            proje başvurusu ve ürün tanıtımı formları gibi açıklama kısımlarında kısıtlama getiren uygulamalarda, hazırladığınız bir metnin kaç kelimeden oluştuğunu basitçe bulabilirsiniz.
                        </p>
                        <h4>Kelime Sayacı Nasıl Çalışır?</h4>
                        <p>
                            Bir metnin içerisinde kaç kelime olduğunu bulmanın her programlama dilinde birden fazla yolu olsada en kolay ve en anlaşılır olanı PHP programlama dilindeki <b>str_word_count()</b> fonksiyonudur.
                            Detaylı bilgi için <a href="https://blogaktuel.com/php-str_word_count-fonksiyonu-nedir-nasil-kullanilir.html" target="_blank">buraya</a> tıklayarak Blog Aktüel üzerindeki yazımıza göz atabilirsiniz.

                        </p>
                    </div>
                </div>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>What is word counter?</h4>
                        <p>
                            The word counter application is an online tool that calculates how many words are contained in a text snippet given as an input parameter. With the word counter application, you can simply find how many words a text you have prepared consists of, in applications that impose restrictions on the explanation parts such as project application and product promotion forms.
                        </p>
                        <h4>How the Word Counter Works?</h4>
                        <p>
                            Although there are multiple ways in every programming language to find how many words are in a text, the easiest and most understandable one is the <b>str_word_count()</b> function in PHP programming language.
                            For detailed information, you can take a look at our article on Blog Aktüel by <a href="https://blogaktuel.com/php-str_word_count-fonksiyonu-nedir-nasil-kullanilir.html" target="_blank">clicking here</a>.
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