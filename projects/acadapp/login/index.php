<!DOCTYPE html>
<!----------------------------------------------
Template Name: Remark
Author: ATA-BAUM
Website: https://ap.atauni.edu.tr
Contact: atabaum@atauni.edu.tr
Coder: M. Yusuf TAŞKESENLİGİL
Date: 05.2021
---------------------------------------------->
<html class="no-js css-menubar" lang="tr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="">

    <title>ATAUNİ - Akademik Performans</title>
    <meta name="description" content="Atatürk Üniversitesi Akademik Performans Sistemi" />

    <link rel="shortcut icon" href="/img/uniLogoDairesel.png" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="/global/css/bootstrap.min.css">
    <link rel="stylesheet" href="/global/css/bootstrap-extend.min.css">
    <link rel="stylesheet" href="/assets/css/site.min.css">
    <link rel="stylesheet" href="/assets/css/custom.css">

    <!-- Plugins -->
    <link rel="stylesheet" href="/global/vendor/animsition/animsition.css">
    <link rel="stylesheet" href="/global/vendor/asscrollable/asScrollable.css">
    <link rel="stylesheet" href="/global/vendor/switchery/switchery.css">
    <link rel="stylesheet" href="/global/vendor/intro-js/introjs.css">
    <link rel="stylesheet" href="/global/vendor/slidepanel/slidePanel.css">
    <link rel="stylesheet" href="/global/vendor/flag-icon-css/flag-icon.css">
    <link rel="stylesheet" href="/global/fonts/font-awesome/font-awesome.css">

    <!-- Page -->
    <link rel="stylesheet" href="/assets/examples/css/pages/login-v3.min.css?v4.0.2">
    <link rel="stylesheet" href="/global/css/yukleyici.css">
    <!-- Fonts -->
    <link rel="stylesheet" href="/global/fonts/web-icons/web-icons.min.css">
    <link rel="stylesheet" href="/global/fonts/brand-icons/brand-icons.min.css">
    <link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Roboto:300,400,500,300italic'>

    <!-- Scripts -->
    <script src="/global/vendor/breakpoints/breakpoints.js"></script>
    <link rel="stylesheet" href="/giris/css/custom.css">
    <script>
        Breakpoints();
    </script>
</head>
<body class="animsition page-login-v3 layout-full">

<!-- Page -->
<div class="page vertical-align text-center" data-animsition-in="fade-in" data-animsition-out="fade-out" style="background-color: #292942!important">
    <div class="page-content vertical-align-middle animation-slide-top animation-duration-1">
        <div id="card">
            <div class="front">
                <div class="panel">
                    <div class="panel-body">
                        <div class="brand">
                            <img class="brand-img" src="/img/atauniRenkliLogo.png" alt="..." style="width:250px">
                            <h2 class="brand-text font-size-18">Akademik Performans Sistemi</h2>
                        </div>
                        <form method="post" id="frmLogin">
                            <div class="form-group form-material floating">
                                <input type="text" class="form-control" name="uMail"  required autofocus/>
                                <label class="floating-label">E-Posta</label>
                            </div>
                            <div class="form-group form-material floating" data-plugin="formMaterial">
                                <input type="password" class="form-control" name="uPassword"  required/>
                                <label class="floating-label">Şifre</label>
                            </div>
                            <div class="form-group clearfix">
                                <a class="float-right" name="btnForgotPassword" style="color: #292942!important; cursor:pointer">Şifremi Unuttum</a>
                            </div>
                            <button type="submit" class="btn btn-custom btn-block btn-lg mt-40">Giriş Yap</button>
                        </form>
                        <p><a href="/kayit" data-target=".example-modal-lg" data-toggle="modal" style="color:#292942!important;">Kayıt Ol</a></p>
<!--                        <p><button type="button" class="btn btn-primary" data-target=".example-modal-lg" data-toggle="modal">Kayıt Ol</button></p>-->
                    </div>
                </div>
            </div>
            <div class="back">
                <div class="panel">
                    <div class="panel-body">
                        <div class="brand">
                            <img class="brand-img" src="/img/atauniRenkliLogo.png" alt="..." style="width:250px">
                            <h2 class="brand-text font-size-18">Akademik Performans Sistemi</h2>
                        </div>
                        <form method="post" id="frmForgotPassword">
                            <div class="form-group form-material floating" data-plugin="formMaterial">
                                <input type="email" class="form-control" name="email"  required/>
                                <label class="floating-label">E-Posta</label>
                            </div>
                            <div class="form-group form-material floating" data-plugin="formMaterial">
                                <input type="text" class="form-control" name="phone" data-mask="(000) 000 0000" required/>
                                <label class="floating-label">Telefon No</label>
                            </div>
                            <div class="form-group clearfix">
                                <a class="float-right" name="btnLogin" style="color: #292942!important; cursor:pointer">Giriş Yap</a>
                            </div>
                            <button type="submit" class="btn btn-custom btn-block btn-lg mt-40">Şifre Gönder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <footer class="page-copyright page-copyright-inverse">
            <p>ATA-BAUM</p>
            <p>© 2021. Tüm Hakları Saklıdır.</p>
        </footer>
    </div>
</div>
<!-- End Page -->



<div id="mdlRegister" class="modal fade example-modal-lg" aria-labelledby="exampleOptionalLarge" role="dialog" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-simple modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title" id="exampleOptionalLarge">Kayıt Ol</h4>
            </div>
            <div class="modal-body">
                <form id="frmRegister" method="post">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Ünvan</label>
                                <select name="uTitle" class="form-control">
                                    <option value="Arş. Gör.">Arş. Gör.</option>
                                    <option value="Arş. Gör. Dr.">Arş. Gör. Dr.</option>
                                    <option value="Öğr. Gör.">Öğr. Gör.</option>
                                    <option value="Öğr. Gör. Dr.">Öğr. Gör. Dr.</option>
                                    <option value="Dr. Öğr. Üyesi">Dr. Öğr. Üyesi</option>
                                    <option value="Doç. Dr.">Doç. Dr.</option>
                                    <option value="Prof. Dr.">Prof. Dr.</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Ad</label>
                                <input type="text" name="uName" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Soyad</label>
                                <input type="text" name="uSurname" class="form-control" required >
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Mail Adresi</label>
                                <input type="text" name="uMail" class="form-control" required >
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Telefon Numarası</label>
                                <input type="text" name="uPhone" class="form-control" data-mask="(000) 000 0000" placeholder="(XXX) XXX XXXX" required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">TC Kimlik No</label>
                                <input type="text" name="uTCNo" class="form-control" data-mask="00000000000" required>
                            </div>
                        </div>
                        <!--<div class="col-lg-4">
                            <div class="form-group">
                                <label for="">ORCID No</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                                <input type="text" name="uOrcidNo" class="form-control"  required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Scopus ID</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                                <input type="text" name="uScopusId" class="form-control"  required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Research ID</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                                <input type="text" name="uResearchId" class="form-control"  required>
                            </div>
                        </div>-->
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Şifre</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Şifreniz en az 8 karakterli olmalı, en az 1 harf ve en az 1 rakam içermelidir."></i></span>
                                <input type="password" class="form-control" name="uPassword" required>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Şifre (Tekrar)</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Şifreniz en az 8 karakterli olmalı, en az 1 harf ve en az 1 rakam içermelidir."></i></span>
                                <input type="password" class="form-control" name="uPassword2" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-custom float-right">Kayıt Ol</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Core  -->
<script src="/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
<script src="/global/vendor/jquery/jquery.js"></script>
<script src="/global/vendor/popper-js/umd/popper.min.js"></script>
<script src="/global/vendor/bootstrap/bootstrap.js"></script>
<script src="/global/vendor/animsition/animsition.js"></script>
<script src="/global/vendor/mousewheel/jquery.mousewheel.js"></script>
<script src="/global/vendor/asscrollbar/jquery-asScrollbar.js"></script>
<script src="/global/vendor/asscrollable/jquery-asScrollable.js"></script>
<script src="/global/vendor/ashoverscroll/jquery-asHoverScroll.js"></script>

<!-- Plugins -->
<script src="/global/vendor/switchery/switchery.js"></script>
<script src="/global/vendor/intro-js/intro.js"></script>
<script src="/global/vendor/screenfull/screenfull.js"></script>
<script src="/global/vendor/slidepanel/jquery-slidePanel.js"></script>
<script src="/global/vendor/jquery-placeholder/jquery.placeholder.js"></script>

<!-- Scripts -->
<script src="/global/js/Component.js"></script>
<script src="/global/js/Plugin.js"></script>
<script src="/global/js/Base.js"></script>
<script src="/global/js/Config.js"></script>

<script src="/assets/js/Section/Menubar.js"></script>
<script src="/assets/js/Section/GridMenu.js"></script>
<script src="/assets/js/Section/Sidebar.js"></script>
<script src="/assets/js/Section/PageAside.js"></script>
<script src="/assets/js/Plugin/menu.js"></script>

<script src="/global/js/config/colors.js"></script>
<script src="/assets/js/config/tour.js"></script>
<script>Config.set('assets', '../../assets');</script>

<script src="/global/js/notify.js"></script>
<script src="/assets/js/mask.js"></script>

<script type="text/javascript" src="https://unpkg.com/sweetalert2@7.1.2/dist/sweetalert2.all.js"></script>
<script type="text/javascript" src="https://unpkg.com/sweetalert2@7.1.2/dist/sweetalert2.all.js"></script>

<!-- Page -->
<script src="/assets/js/Site.js"></script>
<script src="/global/js/Plugin/asscrollable.js"></script>
<script src="/global/js/Plugin/slidepanel.js"></script>
<script src="/global/js/Plugin/switchery.js"></script>
<script src="/global/js/Plugin/jquery-placeholder.js"></script>
<script type="text/javascript" src="/global/js/yukleyici.js"></script>

<script src="/login/func.js"></script>

<script src="/assets/js/flip.js"></script>

<script>
    (function(document, window, $){
        'use strict';

        var Site = window.Site;
        $(document).ready(function(){
            Site.run();
        });
    })(document, window, jQuery);

    $("#card").flip({
        axis: 'y',
        trigger: 'manual'
    });

    $('a[name=btnForgotPassword]').click(function (){
        $("#card").flip('toggle');
    });
    $('a[name=btnLogin]').click(function (){
        $("#card").flip('toggle');
    });
</script>
</body>
</html>
