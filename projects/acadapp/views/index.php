<!DOCTYPE html>
<!----------------------------------------------
Template Name: Remark
Author: ATA-BAUM
Website: https://ap.atauni.edu.tr
Contact: atabaum@atauni.edu.tr
Coder: M. Yusuf TAŞKESENLİGİL
Date: 05.2021
---------------------------------------------->
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="Atatürk Üniversitesi">

    <title> <?= getPageTitle($_GET['do']) ?> </title>
<!--    <title>Atatürk Üniversitesi - Akademik Performans & Atama</title>-->
    <meta name="description" content="Atatürk Üniversitesi Akademik Performans & Atama Sistemi" />

    <link rel="shortcut icon" href="/img/uniLogoDairesel.png" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= URL; ?>/global/css/bootstrap.min.css?v=1">
    <link rel="stylesheet" href="<?= URL; ?>/global/css/bootstrap-extend.min.css?v=1">
    <link rel="stylesheet" href="<?= URL; ?>/assets/css/site.min.css?v4.0.4">

    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/select2/select2.css?v=2">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/tables/basic.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/structure/alerts.min.css?v4.0.2">
    <!-- Plugins For This Page -->
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/formvalidation/formValidation.min.css?v4.0.2">

    <!-- Page -->
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/forms/validation.min.css?v4.0.2">
    <!-- Plugins -->
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/animsition/animsition.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/asscrollable/asScrollable.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/switchery/switchery.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/intro-js/introjs.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/icheck/icheck.min.css?v4.0.2">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/slidepanel/slidePanel.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/flag-icon-css/flag-icon.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/pages/login-v2.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/dashboard/v2.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/fonts/font-awesome/font-awesome.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/webui-popover/webui-popover.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/pages/profile.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/dropify/dropify.min.css?v4.0.2">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/multi-select/multi-select.css?v4.0.2">
    <link rel="stylesheet" href="<?= URL; ?>/global/css/bootstrap-datepicker.min.css">

    <!-- DataTable -->
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-fixedheader-bs4/dataTables.fixedheader.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-fixedcolumns-bs4/dataTables.fixedcolumns.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-rowgroup-bs4/dataTables.rowgroup.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-scroller-bs4/dataTables.scroller.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-select-bs4/dataTables.select.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-responsive-bs4/dataTables.responsive.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/datatables.net-buttons-bs4/dataTables.buttons.bootstrap4.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/tables/datatable.css">
    <link rel="stylesheet" href="<?= URL; ?>/assets/examples/css/pages/project.min.css?v4.0.2">
<!--    <link rel="stylesheet" href="--><?//= URL; ?><!--/global/vendor/sortable/sortable.min.css?v4.0.2">-->

    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/nestable/nestable.min.css?v4.0.2">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/tasklist/tasklist.min.css?v4.0.2">
    <link rel="stylesheet" href="<?= URL; ?>/global/vendor/sortable/sortable.min.css?v4.0.2">

    <!-- Fonts -->
    <link rel="stylesheet" href="<?= URL; ?>/global/fonts/web-icons/web-icons.min.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/fonts/brand-icons/brand-icons.min.css">
    <link rel="stylesheet" href="<?= URL; ?>/global/css/yukleyici.css">

    <link rel="stylesheet" href="<?= URL; ?>/assets/css/custom.css">

    <!-- Scripts -->
    <script src="<?= URL; ?>/global/vendor/breakpoints/breakpoints.js"></script>


    <script src="<?= URL; ?>/global/vendor/jquery/jquery.js"></script>

    <!-- <script src="https://cdn.ckeditor.com/4.8.0/standard-all/ckeditor.js"></script> -->
    <script src="<?= URL; ?>/global/vendor/ckeditor/ckeditor.js"></script>


    <!-- SweetAlert2 -->
    <script type="text/javascript" src="<?= URL; ?>/global/js/sweetalert2.all.js"></script>


    <script>
        Breakpoints();
    </script>
    <style media="screen">
        canvas {
            width:100%;
            height:100%;
            z-index:1000;
            position:absolute;
        }
    </style>
    <?php //if(date("d:m")=="23:04"){ ?>
    <style media="screen">
        /* .page-header{
          background-image: url("../img/defaultBack.png")!important;
        } */
    </style>
    <?php //} ?>
</head>
<body class="animsition dashboard  app-message page-aside-left page-aside-scroll page-project <?= !isset($_GET['do']) ? 'page-profile' : null ?>">
<div id="preloader" >
    <div id="loader"></div>
</div>
<nav class="site-navbar navbar navbar-default navbar-fixed-top navbar-mega" role="navigation">

    <div class="navbar-header">
        <button type="button" class="navbar-toggler hamburger hamburger-close navbar-toggler-left hided"
                data-toggle="menubar">
            <span class="sr-only">Toggle navigation</span>
            <span class="hamburger-bar"></span>
        </button>
        <button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-collapse"
                data-toggle="collapse">
            <i class="icon wb-more-horizontal" aria-hidden="true"></i>
        </button>
        <div class="navbar-brand navbar-brand-center site-gridmenu-toggle" style="padding:1rem 1.3rem!important">
            <img class="navbar-brand-logo" src="<?= URL; ?>/img/atauniGuncellogo.png" style="margin-top: -4.857rem !important;
                                                                                            margin-left: -2rem !important;
                                                                                            width: 250px !important;
                                                                                            height: auto;">
        </div>
        <button type="button" class="navbar-toggler collapsed" data-target="#site-navbar-search"
                data-toggle="collapse">
            <span class="sr-only">Toggle Search</span>
            <i class="icon wb-search" aria-hidden="true"></i>
        </button>
    </div>

    <div class="navbar-container container-fluid">
        <!-- Navbar Collapse -->
        <div class="collapse navbar-collapse navbar-collapse-toolbar" id="site-navbar-collapse">
            <!-- Navbar Toolbar -->
            <ul class="nav navbar-toolbar">
                <li class="nav-item hidden-float" id="toggleMenubar">
                    <a class="nav-link" data-toggle="menubar" href="#" role="button">
                        <i class="icon hamburger hamburger-arrow-left">
                            <span class="sr-only">Toggle menubar</span>
                            <span class="hamburger-bar"></span>
                        </i>
                    </a>
                </li>
                <li class="nav-item hidden-float" id="toggleMenubar">
                    <a class="nav-link" data-toggle="menubar" href="#" role="button">
                        Akademik Performans & Atama Sistemi
                    </a>
                </li>
            </ul>

            <ul class="nav navbar-toolbar navbar-right navbar-toolbar-right">
                <li class="nav-item" style="padding:25px;"><?= session("uTitle")." ".session("uName")." ".session("uSurname"); ?></li>
                <li class="nav-item">
                    <a href="/cikis" class="nav-link" data-toggle="tooltip" data-placement="bottom" title="Çıkış Yap"> <i class="icon fa fa-sign-out" aria-hidden="true" style="font-size: 15pt"></i> </a>
                </li>
            </ul>
        </div>

        <div class="collapse navbar-search-overlap" id="site-navbar-search">
            <form role="search">
                <div class="form-group">
                    <div class="input-search">
                        <i class="input-search-icon wb-search" aria-hidden="true"></i>
                        <input type="text" class="form-control" name="site-search" placeholder="Ara...">
                        <button type="button" class="input-search-close icon wb-close" data-target="#site-navbar-search"
                                data-toggle="collapse" aria-label="Close"></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</nav>


<?php require("menu.php"); ?>

<?php
    if(isset($_GET['do'])){
//        echo __DIR__.'/modules/'.$_GET['do'].'/index.php';
        if(file_exists(__DIR__.'/modules/'.$_GET['do'].'/index.php'))
            require __DIR__.'/modules/'.$_GET['do'].'/index.php';
        else
            require '404.php';
    }else{
        require __DIR__.'/modules/anaSayfa/index.php';
    }
?>

<?php if($_SESSION['uType'] == 1){ ?>
<div class="modal fade example-modal-lg" id="mdlUpdateUserYokId" aria-hidden="true" role="dialog" tabindex="-1" data-backdrop="static">
    <div class="modal-dialog modal-lg" style="max-width: none; width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">YÖKSİS İle Eşleştirme</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            Size ait verilerin YÖK servisinden (YÖKSİS) sağlıklı bir şekilde seçilebilmesi için aşağıdaki listeden kendinizi bulup, <b>Bu Benim</b> butonuna tıklayarak üyeliğinizi YÖKSİS ile eşleştirmeniz gerekmektedir.
                        </div>
                        <input type="hidden" name="bBookId">
                        <div class="row">
                            <table id="table" class="table table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Yazar Tipi</th>
                                    <th>Ünvan</th>
                                    <th>Ad-Soyad</th>
                                    <th>Birim</th>
                                    <th>İşlem</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if(!$_SESSION['uYokId']):
                                        $yoksisAkademik = new yoksisAkademik;
                                        $data = $yoksisAkademik->getirAkademikYokTurler($_SESSION['uName'].' '.$_SESSION['uSurname']);
                                        $data2 = $yoksisAkademik->getriAkademikAramaSonuclari($data[0]['ad'],$data[0]['adres']);
                                        $i = 1;
                                        foreach ($data2['icerik'] as $key => $item){
                                            $userYokId = explode('&authorId=',$item['adres']);
                                        ?>
                                            <tr>
                                                <td><?= $i ?></td>
                                                <td><?= $item['unvan'] ?></td>
                                                <td><?= $item['adSoyad'] ?></td>
                                                <td><?= $item['birim'] ?></td>
                                                <td><?= $item['baslik'] ?></td>
                                                <td> <button class="btn btn-custom btn-xs btn-round" onclick="updateUserYOKId('<?= encrypt($userYokId[1]) ?>','<?= $item['unvan'] ?>','<?= $item['adSoyad'] ?>','<?= $item['birim'] ?>','<?= $item['baslik'] ?>')"> <i class="fa fa-check"></i> Bu Benim </button> </td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                    endif;
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- Footer -->
<footer class="site-footer">
    <div class="site-footer-legal">© <a href="https://atauni.edu.tr/atabaum" target="_blank" style="color:#535556">ATA-BAUM</a> | 2021</div>
    <div class="site-footer-right">

    </div>
</footer>

<!-- Core  -->
<script src="<?= URL; ?>/global/vendor/babel-external-helpers/babel-external-helpers.js"></script>
<script src="<?= URL; ?>/global/vendor/popper-js/umd/popper.min.js"></script>
<script src="<?= URL; ?>/global/vendor/bootstrap/bootstrap.js"></script>
<script src="<?= URL; ?>/global/vendor/animsition/animsition.js"></script>
<script src="<?= URL; ?>/global/vendor/mousewheel/jquery.mousewheel.js"></script>
<script src="<?= URL; ?>/global/vendor/asscrollbar/jquery-asScrollbar.js"></script>
<script src="<?= URL; ?>/global/vendor/asscrollable/jquery-asScrollable.js"></script>
<script src="<?= URL; ?>/global/vendor/ashoverscroll/jquery-asHoverScroll.js"></script>

<!-- Plugins -->
<script src="<?= URL; ?>/global/vendor/switchery/switchery.js"></script>
<script src="<?= URL; ?>/global/vendor/intro-js/intro.js"></script>
<script src="<?= URL; ?>/global/vendor/screenfull/screenfull.js"></script>
<script src="<?= URL; ?>/global/vendor/slidepanel/jquery-slidePanel.js"></script>
<script src="<?= URL; ?>/global/vendor/chartist/chartist.min.js"></script>
<script src="<?= URL; ?>/global/vendor/gmaps/gmaps.js"></script>
<script src="<?= URL; ?>/global/vendor/matchheight/jquery.matchHeight-min.js"></script>

<!-- Scripts -->
<script src="<?= URL; ?>/global/js/Component.js"></script>
<script src="<?= URL; ?>/global/js/Plugin.js"></script>
<script src="<?= URL; ?>/global/js/Base.js"></script>
<script src="<?= URL; ?>/global/js/Config.js"></script>

<script src="<?= URL; ?>/assets/js/Section/Menubar.js"></script>
<script src="<?= URL; ?>/assets/js/Section/GridMenu.js"></script>
<script src="<?= URL; ?>/assets/js/Section/Sidebar.js"></script>
<script src="<?= URL; ?>/assets/js/Section/PageAside.js"></script>
<script src="<?= URL; ?>/assets/js/Plugin/menu.js"></script>

<script src="<?= URL; ?>/global/js/config/colors.js"></script>
<script src="<?= URL; ?>/assets/js/config/tour.js"></script>
<script>Config.set('assets', '../../assets');</script>

<!-- Page -->
<script src="<?= URL; ?>/assets/js/Site.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/asscrollable.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/slidepanel.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/switchery.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/gmaps.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/matchheight.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/asscrollable.js"></script>

<script src="<?= URL; ?>/assets/examples/js/dashboard/v2.js"></script>

<script src="<?= URL; ?>/global/js/Plugin/datatables.js"></script>
<script src="<?= URL; ?>/assets/examples/js/tables/datatable.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net/jquery.dataTables.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-bs4/dataTables.bootstrap4.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-fixedheader/dataTables.fixedHeader.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-fixedcolumns/dataTables.fixedColumns.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-rowgroup/dataTables.rowGroup.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-scroller/dataTables.scroller.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-responsive/dataTables.responsive.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-responsive-bs4/responsive.bootstrap4.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons/dataTables.buttons.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons/buttons.html5.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons/buttons.flash.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons/buttons.print.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons/buttons.colVis.js"></script>
<script src="<?= URL; ?>/global/vendor/datatables.net-buttons-bs4/buttons.bootstrap4.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/webui-popover.js"></script>
<script src="<?= URL; ?>/assets/examples/js/uikit/tooltip-popover.js"></script>
<script src="<?= URL; ?>/global/vendor/webui-popover/jquery.webui-popover.min.js"></script>
<script src="<?= URL; ?>/assets/js/Plugin/datepicker.js"></script>
<script src="<?= URL; ?>/global/vendor/bootstrap-datepicker/bootstrap-datepicker.js?v4.0.3"></script>
<script src="<?= URL; ?>/global/js/Plugin/bootstrap-datepicker.js?v4.0.3"></script>
<script src="<?= URL; ?>/global/vendor/icheck/icheck.min.js?v4.0.2"></script>


<script src="<?= URL; ?>/global/vendor/select2/select2.full.min.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/select2.js"></script>
<script src="<?= URL; ?>/assets/js/mask.js"></script>

<script src="<?= URL; ?>/global/js/notify.js"></script>

<script src="<?= URL; ?>/global/js/Plugin/asselectable.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/selectable.js"></script>
<script src="<?= URL; ?>/global/js/Plugin/table.js"></script>
<script src="<?= URL; ?>/assets/examples/js/uikit/tooltip-popover.js"></script>
<script src="<?= URL; ?>/assets/examples/js/pages/project.js?v4.0.2"></script>

<!-- Plugins For This Page -->
<script src="<?= URL; ?>/global/vendor/formvalidation/formValidation.min.js?v4.0.2"></script>
<script src="<?= URL; ?>/global/vendor/formvalidation/framework/bootstrap4.min.js?v4.0.2"></script>

<!--<script src="--><?//= URL; ?><!--/global/vendor/sortable/Sortable.min.js?v4.0.2"></script>-->
<!--<script src="--><?//= URL; ?><!--/global/js/Plugin/sortable.js?v4.0.2"></script>-->
<script src="<?= URL; ?>/assets/js/sortable.js"></script>

<script src="<?= URL; ?>/global/vendor/multi-select/jquery.multi-select.js?v4.0.2"></script>
<script src="<?= URL; ?>/global/js/Plugin/multi-select.js?v4.0.2"></script>
<script src="<?= URL; ?>/assets/examples/js/forms/validation.js?v4.0.2"></script>
<script src="<?= URL; ?>/global/js/Plugin/input-group-file.js?v4.0.2"></script>

<script type="text/javascript" src="js/canvas.js"></script>

<script type="text/javascript" src="js/main.js"></script>
<script type="text/javascript" src="/global/js/yukleyici.js"></script>


<script src="<?= URL; ?>//global/vendor/nestable/jquery.nestable.min.js?v4.0.2"></script>
<script src="<?= URL; ?>/global/js/Plugin/nestable.min.js?v4.0.2"></script>
<!--<script src="//code.jquery.com/jquery-1.12.4.js"></script>-->
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/614b336925797d7a8900488a/1fg6s1l1d';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();
</script>
<!--End of Tawk.to Script-->

<?php if(!$_SESSION['uYokId']): ?>
<script>
    $(document).ready(function (){
       $('#mdlUpdateUserYokId').modal('show');
    });
</script>
<?php endif; ?>

<?php if(isset($_GET['do'])){ ?>
    <script type="text/javascript" src="/views/modules/<?= $_GET['do'] ?>/func.js?v=1.8"></script>
<?php }else{ ?>
    <script type="text/javascript" src="/views/modules/anaSayfa/func.js"></script>
<?php } ?>


</body>
</html>
