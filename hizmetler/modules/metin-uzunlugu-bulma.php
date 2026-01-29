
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
                            <h3>Metin Uzunluğu Bulma</h3>
                            <form action="<?= CURRENT_PATH ?>" method="post">
                                <div class="form-group">
                                    <label class="form-control-label">String Veri</label>
                                    <textarea name="key" autofocus class="form-control" style="height:200px"><?= isset($_POST['key']) ? $_POST['key'] : null ?></textarea>
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Hesapla</button>
                                </div>
                            </form>
                            <?php if(isset($_POST['key'])): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                                Metin uzunluğu: <b><?= strlen($_POST['key']) ?></b>
                            </div>
                            <?php endif; ?>
                    </div>
                </div>
                <hr>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>strlen() fonksiyonu Nedir?</h4>
                        <h5>strlen() fonksiyonu Nasıl Kullanılır?</h5>
                        <p>
                            strlen fonksiyonu PHP programlama dilinde yer alan, parametre olarak verilen bir metnin uzunluğu dönen bir fonksiyondur.
                            <br>
                            Fonksiyon, sadece bir parametre alır ve sonuç olarak bu parametrenin metinsel uzunluğunu döner. Fonksiyonun giriş parametresi string veri tipinde olmalıdır. Buna karşın çıkış parametresi ise integer veri tipindedir.
                        </p>
                        <blockquote class="bg-white custom-shadow p-5 mt-5 rounded-custom border-4 border-danger border-top">
                            <h5>DİKKAT!</h5>
                            <p class="text-muted">
                                strlen fonksiyonu, parametre olarak verilen string ifadenin başında ve sonunda boşluk varsa, bu boşluk karakterlerini de sayar. Bu boşlukların hesaba katılmasını istemiyorsanız giriş parametrenizi önce PHP trim() fonksiyonuna vererek başındaki ve sonundaki boşlukları kaldırabilirsiniz.
                            </p>
                        </blockquote>

                    </div>
                </div>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>What is strlen() function?</h4>
                        <h5>How to use strlen() function?</h5>
                        <p>
                            The strlen function is a function in the PHP programming language that returns the length of a text given as a parameter.
                            <br>
                            The function takes only one parameter and as a result returns the textual length of that parameter. The input parameter of the function must be of string data type. On the other hand, the output parameter is of integer data type.
                        </p>
                        <blockquote class="bg-white custom-shadow p-5 mt-5 rounded-custom border-4 border-danger border-top">
                            <h5>WARNING!</h5>
                            <p class="text-muted">
                                The strlen function also counts whitespace characters if there are spaces at the beginning and end of the string expression given as a parameter. If you don't want these spaces to be taken into account, you can remove the leading and trailing spaces by first passing your input parameter to the PHP trim() function.
                            </p>
                        </blockquote>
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