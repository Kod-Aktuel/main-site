<?php require_once 'settings/settings.php'; ?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="light">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5FMCH0Q9T1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-5FMCH0Q9T1');
    </script>
    <!--required meta tags-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--twitter og-->
    <meta name="twitter:site" content="@kodaktuel">
    <meta name="twitter:creator" content="@kodaktuel">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= TITLE ?>">
    <meta name="twitter:description" content="<?= DESC ?>">
    <meta name="twitter:image" content="<?= IMG ?>">

    <!--facebook og-->
    <meta property="og:url" content="#">
    <meta name="twitter:title" content="<?= TITLE ?>">
    <meta property="og:description" content="<?= DESC ?>">
    <meta property="og:image" content="<?= IMG ?>">
    <meta property="og:image:secure_url" content="#">
    <meta property="og:image:type" content="image/jpg">
    <meta property="og:image:width" content="1280">
    <meta property="og:image:height" content="965">

    <!--meta-->
    <meta name="description" content="<?= DESC ?>">
    <meta name="keywords" content="<?= KEYW ?>">
    <meta name="author" content="Kod Aktüel Profesyonel Yazılım Evi">

    <!--favicon icon-->
    <link rel="icon" href="/assets/images/logo/ikon.png" type="image/png">

    <!--title-->
    <title><?= TITLE ?></title>

    <!--build:css-->
    <link rel="stylesheet" href="/assets/css/main.css">
    <!-- endbuild -->

    <!--custom css start-->
    <link rel="stylesheet" href="/assets/css/custom.css">
    <!--custom css end-->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Carattere&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/assets/css/fontawesome/fontawesome.css">
    <link rel="stylesheet" href="/assets/css/fontawesome/solid.css">


</head>

<body>

<!--preloader start-->
<div id="preloader" class="bg-light-subtle">
    <div class="preloader-wrap">
        <img src="/assets/images/logo/ikon.png" alt="logo" class="img-fluid preloader-icon">
        <div class="loading-bar"></div>
    </div>
</div>
<!--preloader end-->
<!--main content wrapper start-->
<div class="main-wrapper">

    <?php
    $yakindaEklenecekSayfalar = ['uzemportal','acadapp','akademikTesvik','lisansustuBasvuruSistemi','eticaretPortali','kisiselWebSitesi','haberPortali'];

    if(!isset($_GET['pageName'])){
        require 'components/header.php';

        require 'pages/anasayfa.php';

        require 'components/footer.php';
    }else{
        if(file_exists('pages/'.$_GET['pageName'].'.php')){
            if($_GET['pageName'] != 'odeme')
                require 'components/header.php';

            require 'pages/'.$_GET['pageName'].'.php';

            if($_GET['pageName'] != 'odeme')
                require 'components/footer.php';
        }
        else{
            if(in_array($_GET['pageName'], $yakindaEklenecekSayfalar))
                require 'pages/yakinda.php';
            else
                require 'pages/404.php';
        }
    }
    ?>

</div>


<!--build:js-->
<script src="/assets/js/vendors/jquery-3.6.0.min.js"></script>
<script src="/assets/js/vendors/bootstrap.bundle.min.js"></script>
<script src="/assets/js/vendors/swiper-bundle.min.js"></script>
<script src="/assets/js/vendors/jquery.magnific-popup.min.js"></script>
<script src="/assets/js/vendors/parallax.min.js"></script>
<script src="/assets/js/vendors/aos.js"></script>
<script src="/assets/js/vendors/massonry.min.js"></script>
<script src="/assets/js/app.js"></script>
<!--endbuild-->
</body>

</html>