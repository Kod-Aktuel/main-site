<?php
error_reporting(1);
require 'functions.php';

if(!isset($_GET['mail']))
    echo "<script>window.location = 'https://kodaktuel.com';</script>";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!--required meta tags-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

    <!--favicon icon-->
    <link rel="icon" href="/assets/images/logo/ikon.png" type="image/png" sizes="16x16">

    <!--title-->
    <title>Kod Aktüel | E-Posta Abonelik İptali</title>

    <!--google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&amp;family=Open+Sans:wght@400;600&amp;display=swap" rel="stylesheet">

    <!--build:css-->
    <link rel="stylesheet" href="/assets/css/main.css">
    <!-- endbuild -->

    <!--custom css start-->
    <link rel="stylesheet" href="/assets/css/custom.css">
    <!--custom css end-->

</head>

<body>

<!--preloader start-->
<div id="preloader">
    <div class="preloader-wrap">
        <img src="/assets/images/logo/ikon.png" alt="logo" class="img-fluid preloader-icon" />
        <div class="loading-bar"></div>
    </div>
</div>
<!--preloader end-->
<!--main content wrapper start-->
<div class="main-wrapper">
    <!--register section start-->
    <?php if($_POST){
        try {
            $db = new PDO("mysql:host=localhost;dbname=koda_mailler;charset=utf8", 'koda_admin', 's2ms10ik!');
        } catch ( PDOException $e ){
            echo $e->getMessage();
        }


        $query = $db->prepare('update allEmail set emailUnsubscribe = 1, emailUnsubscribeDate = :emailUnsubscribeDate, emailUnsubscribeIP = :emailUnsubscribeIP where email = :email');
        $query->execute(array(
           'emailUnsubscribeDate' => date('Y-m-d H:i:s'),
           'emailUnsubscribeIP' => ip2long($_SERVER['REMOTE_ADDR']),
           'email' => decrypt($_GET['mail']),
        ));

        ?>
        <section class="sign-up-in-section bg-dark ptb-60" style="background: url('https://quiety.themetags.com/assets/img/page-header-bg.svg')no-repeat right bottom">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-5 col-md-8 col-12">
                        <a href="/" class="mb-4 d-block text-center"><img src="/assets/images/logo/white-logo.png" alt="logo" class="img-fluid" style="width:180px"></a>
                        <div class="register-wrap p-5 bg-light shadow rounded-custom" style="text-align: center; ">
                            <h1 class="fw-bold h3"><?= $query->rowCount() ? 'Başarılı' : 'Birşeyler Ters Gitti' ?></h1>
                            <div style="margin: 20px 0;">
                                <?= $query->rowCount() ? '<img src="/assets/images/success.png" style="width: 100px" alt="">' : null ?>
                            </div>
                            <p class="text-muted"><?= $query->rowCount() ? 'E-Posta adresiniz, gönderim listelerimizden başarıyla silindi.' : 'Sistemsel bir hatadan dolayı e-posta adresinizi gönderim listemizden silinemedi. Lütfen daha sonra tekrar deneyiniz.' ?></p>
                            <p class="text-muted"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php }else{ ?>
        <section class="sign-up-in-section bg-dark ptb-60" style="background: url('https://quiety.themetags.com/assets/img/page-header-bg.svg')no-repeat right bottom">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-5 col-md-8 col-12">
                        <a href="/" class="mb-4 d-block text-center"><img src="/assets/images/logo/white-logo.png" alt="logo" class="img-fluid" style="width:180px"></a>
                        <div class="register-wrap p-5 bg-light shadow rounded-custom">
                            <h1 class="fw-bold h3">E-Posta Abonelik İptali</h1>
                            <p class="text-muted">Aboneliğinizi iptal ettiğiniz taktirde artık Kod Aktüel Profesyonel Yazılım Evi tarafından hiç bir e-posta almayacaksınız.</p>
                            <form action="<?= 'https://'.$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']; ?>" method="post" class="mt-5 register-form">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <label for="email" class="mb-1">E-Posta Adresiniz </label>
                                        <div class="input-group mb-3">
                                            <input type="email_show" class="form-control" placeholder="" id="email" aria-label="email" value="<?= decrypt($_GET['mail']) ?>" disabled style="color:#000">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <input type="hidden" name="email" value="<?= $_GET['mail'] ?>">
                                        <button type="submit" class="btn btn-primary mt-3 d-block w-100">Aboneliğimi İptal Et</button>
                                    </div>
                                </div>
                                <p class="font-monospace fw-medium text-center mt-3 pt-4 mb-0">
                                    <a href="/" class="text-decoration-none">Vazgeç</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php } ?>

    <!--register section end-->
</div>


<!--build:js-->
<script src="/assets/js/vendors/jquery-3.6.0.min.js"></script>
<script src="/assets/js/vendors/bootstrap.bundle.min.js"></script>
<script src="/assets/js/vendors/swiper-bundle.min.js"></script>
<script src="/assets/js/vendors/jquery.magnific-popup.min.js"></script>
<script src="/assets/js/vendors/parallax.min.js"></script>
<script src="/assets/js/vendors/aos.js"></script>
<script src="/assets/js/app.js"></script>
<!--endbuild-->
</body>

</html>