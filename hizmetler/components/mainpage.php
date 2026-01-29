<!--page header section start-->
<section class="page-header position-relative overflow-hidden ptb-120 bg-dark" style="background: url('assets/img/page-header-bg.svg')no-repeat bottom left">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-12">
                <h1 class="display-5 fw-bold">Online Hizmetler</h1>
                <p class="lead">En sıkışık zamanınızda işinizi kurtaracak online hizmetler bu sayfada.</p>
            </div>
        </div>
        <div class="bg-circle rounded-circle circle-shape-3 position-absolute bg-dark-light right-5"></div>
    </div>
</section>
<!--page header section end-->


<!--style guide block start-->
<div class="style-guide">
    <!--integration section start-->
    <section class="our-integration ptb-120 bg-light">
        <div class="container">
            <div class="position-relative w-100">
                <div class="row">
                    <?php foreach ($allModules as $item): ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="<?= $item['url'] ?>" class="position-relative text-decoration-none connected-app-single border border-2 promo-border-hover mt-4 transition-base bg-white rounded-custom d-block overflow-hidden p-5">
                            <div class="position-relative connected-app-content">
                                <div class="integration-logo bg-white rounded-circle shadow-lg p-2 d-inline-block">
                                    <img src="assets/images/logo/icon-100x100.jpg" width="40" alt="integration" class="img-fluid">
                                </div>
                                <h5><?= $item['title'] ?></h5>
                                <small><?= $item['sub-title'] ?></small>
                                <p class="mb-0 text-muted"><?= $item['desc'] ?></p>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <!--integration section end-->

</div>
<!--style guide block end-->