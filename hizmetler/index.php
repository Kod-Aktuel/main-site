<?php
require_once 'settings/settings.php';
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <!--required meta tags-->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

    <!--twitter og-->
    <meta name="twitter:site" content="@kodaktuel">
    <meta name="twitter:creator" content="@kodaktuel">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= CURRENT_PATH == '/' ? TITLE : (isset($allModules[CURRENT_PATH]['seo-title']) ? $allModules[CURRENT_PATH]['seo-title'] : 'Aradığınız sayfa bulunamadı!') ?>">
    <meta name="twitter:description" content="<?= CURRENT_PATH == '/' ? DESC : (isset($allModules[CURRENT_PATH]['seo-desc']) ? $allModules[CURRENT_PATH]['seo-desc'] : 'Aradığınız sayfa bulunamadı!') ?>">
    <meta name="twitter:image" content="#">

    <!--facebook og-->
    <meta property="og:url" content="#">
    <meta name="twitter:title" content="<?= CURRENT_PATH == '/' ? TITLE : (isset($allModules[CURRENT_PATH]['seo-title']) ? $allModules[CURRENT_PATH]['seo-title'] : 'Aradığınız sayfa bulunamadı!') ?>">
    <meta property="og:description" content="<?= CURRENT_PATH == '/' ? DESC : (isset($allModules[CURRENT_PATH]['seo-desc']) ? $allModules[CURRENT_PATH]['seo-desc'] : 'Aradığınız sayfa bulunamadı!') ?>">
    <meta property="og:image" content="#">
    <meta property="og:image:secure_url" content="#">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="600">

    <!--meta-->
    <meta name="description" content="<?= CURRENT_PATH == '/' ? DESC : (isset($allModules[CURRENT_PATH]['seo-desc']) ? $allModules[CURRENT_PATH]['seo-desc'] : 'Aradığınız sayfa bulunamadı!') ?>">
    <meta name="keywords" content="<?= CURRENT_PATH == '/' ? KEYW : (isset($allModules[CURRENT_PATH]['seo-keyw']) ? $allModules[CURRENT_PATH]['seo-keyw'] : null) ?>">
    <meta name="author" content="Kod Aktüel Profesyonel Yazılım Evi">

    <!--favicon icon-->
    <link rel="icon" href="/assets/images/logo/icon-100x100.jpg" type="image/png">

    <!--title-->
    <title><?= CURRENT_PATH == '/' ? TITLE : (isset($allModules[CURRENT_PATH]['seo-title']) ? $allModules[CURRENT_PATH]['seo-title'] : 'Aradığınız sayfa bulunamadı!') ?></title>

    <!--google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&amp;family=Open+Sans:wght@400;600&amp;display=swap" rel="stylesheet">

    <!--build:css-->
    <link rel="stylesheet" href="/assets/css/main.css">
    <!-- endbuild -->

    <!--custom css start-->
    <link rel="stylesheet" href="/assets/css/custom.css">
    <!--custom css end-->

    <script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.1.1/css/fontawesome.min.css"></script>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-156929847-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-156929847-1');
    </script>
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

    <?php
    if(!isset($_GET['pageName'])){
        require 'components/header.php';

        require 'components/mainpage.php';

        require 'components/footer.php';
    }else{
        if(file_exists('modules/'.$_GET['pageName'].'.php')){
            require 'components/header.php';

            require 'modules/'.$_GET['pageName'].'.php';

            require 'components/footer.php';
        }
        else{
            require 'components/404.php';
        }
    }
    ?>

</div>

<!--build:js-->
<script src="assets/js/vendors/jquery-3.6.0.min.js"></script>
<script src="assets/js/vendors/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<!--endbuild-->
</body>

</html>