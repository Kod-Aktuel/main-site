<?php
require_once __DIR__.'/../settings/sliders.php';

$heroSliders = kodaktuelHeroSliders();
?>

<!--hero section start-->
<section class="hero-it-solution hero-nine-bg ptb-120" style="background: url('/assets/img/hero-9-img.png')no-repeat center center">
    <div class="container">
        <div id="kodaktuelHeroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
            <?php if (count($heroSliders) > 1): ?>
                <div class="carousel-indicators">
                    <?php foreach ($heroSliders as $index => $slider): ?>
                        <button
                            type="button"
                            data-bs-target="#kodaktuelHeroSlider"
                            data-bs-slide-to="<?= $index ?>"
                            class="<?= $index === 0 ? 'active' : '' ?>"
                            aria-current="<?= $index === 0 ? 'true' : 'false' ?>"
                            aria-label="Slider <?= $index + 1 ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="carousel-inner">
                <?php foreach ($heroSliders as $index => $slider): ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row align-items-center">
                            <div class="col-lg-6 col-md-10">
                                <div class="hero-content-wrap mt-5 mt-lg-0 mt-xl-0">
                                    <h1 class="fw-bold display-5"><?= e($slider['title']) ?></h1>
                                    <p class="lead">
                                        <?= nl2br(e($slider['description'])) ?>
                                    </p>
                                    <?php if (! empty($slider['buttonText']) && ! empty($slider['buttonUrl'])): ?>
                                        <a href="<?= e($slider['buttonUrl']) ?>" class="btn btn-primary mt-3">
                                            <?= e($slider['buttonText']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-img position-relative mt-5 mt-lg-0">
                                    <img src="<?= e($slider['imageUrl']) ?>" alt="<?= e($slider['imageAlt']) ?>" class="img-fluid" />
                                    <div class="dots">
                                        <img src="/assets/img/banner_dot.png" alt="dot" class="dot-1" />
                                        <img src="/assets/img/banner_dot.png" alt="dot" class="dot-2" />
                                    </div>
                                    <div class="bubble">
                                        <span class="bubble-1"></span>
                                        <span class="bubble-2"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($heroSliders) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#kodaktuelHeroSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Önceki</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#kodaktuelHeroSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Sonraki</span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</section>
<!--hero section end-->

<!-- About Start -->
<section class="ptb-120">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-left text-lg-center mb-32 mb-lg-0">
                    <img src="/assets/imgs/about.jpg" alt="" class="img-fluid" />
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-right">
<!--                    <h4 class="text-primary h5 mb-3">Neden Kod Aktüel?</h4>-->
                    <h2 class="mb-4">
                        Dijital Dünyada İz Bırakan <br> Web Uygulamaları
                    </h2>
                    <p>
                        Gelişmiş teknolojilerle donatılmış bir ekibimizle, markanızı dijital dünyada ön plana çıkarmak için
                        etkileyici web tasarım ve web uygulamaları sunuyoruz. Kullanıcı dostu arayüzler, hızlı performans ve
                        özelleştirilmiş çözümlerle, müşterilerinizin dikkatini çekmek, markanızı güçlendirmek ve işinizi
                        büyütmek için size yardımcı oluyoruz. Profesyonel yaklaşımımız, kreatif vizyonumuz ve müşteri odaklı
                        hizmetlerimizle markanızın dijital varlığını güçlendirmek için bizimle çalışmanın farkını yaşayın!
                    </p>

                    <ul class="list-unstyled d-flex flex-wrap list-two-col mt-4 mb-4">
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            Otomasyon Sistemleri
                        </li>
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            Başvuru Sistemleri
                        </li>
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            Stok Yönetim Sistemleri
                        </li>
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            Organizasyon Yönetim Sistemleri
                        </li>
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            E-Ticaret Sistemleri
                        </li>
                        <li class="py-1">
                            <i class="fas fa-check-circle me-2 text-primary"></i>
                            Kişisel/Kurumsal Web Siteleri
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About End -->

<!-- tech tabs start -->
<section class="ptb-120 bg-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6">
                <div class="text-center">
                    <h2>İhtiyacınız Olan Her Teknolojiye Hakimiz</h2>
                    <p>
                        Kurumunuz veya şirketiniz için ihtiyaç duyduğunuz her teknolojiye hakimiz ve ihtiyacınız olan her ürünü sizler için geliştirebiliriz.
                    </p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="service-tabs">
                    <ul class="nav nav-pills d-flex justify-content-center" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active me-4" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                <i class="fas fa-desktop me-3"></i>
                                <span>Web</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link me-4" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">
                                <i class="fas fa-tablet-alt me-3"></i>
                                <span>Mobil</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">
                                <i class="fas fa-vector-square me-2"></i>
                                <span>Grafik Tasarım</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    <div class="tab-content-wrapper pt-60">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="text-center mb-5 mb-lg-0">
                                    <img src="/assets/imgs/web.png" alt="" class="img-fluid" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="tab-right-content">
                                    <h2>
                                        %100 mobil uyumlu <br />
                                        kullanıcı dostu arayüzlerle
                                    </h2>
                                    <p>
                                        Geliştirdiğimiz tüm web tabanlı sistem ve sitelerde kullanıcı dostu,
                                        hem kullanıcı hem yönetici açısından kullanım kolaylığı sunan web projeleri geliştiriyoruz.
                                    </p>
                                    <ul class="list-unstyled">
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Büyük ölçekli otomasyon sistemleri</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Online satış sistemleri</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Kurumsal web siteleri</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Etkinlik/organizasyon siteleri</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="tab-content-wrapper pt-60">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="pe-5 mb-5 mb-lg-0">
                                    <img src="/assets/imgs/mobile.png" alt="" class="img-fluid" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="tab-right-content">
                                    <h2>İnovasyonun Gücüyle Mobil Uygulamalarınızı Hayata Geçirin!</h2>
                                    <p>
                                        Müşteri deneyimini artıran, iş süreçlerini optimize eden ve güvenliğe öncelik veren mobil uygulamalar için bize ulaşın ve inovasyonun gücünü keşfedin
                                    </p>
                                    <ul class="list-unstyled">
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Ürün Tanıtımı</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Şirket / Kurum Tanıtımı</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Kullanıcı Etkileşimi</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                    <div class="tab-content-wrapper pt-60">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="mb-5 mb-lg-0">
                                    <img src="/assets/imgs/design.png" alt="" class="img-fluid" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="tab-right-content">
                                    <h2>Görsel Kimliğinizi Güçlendiren Profesyonel Grafik Tasarım Hizmetleri</h2>
                                    <p>
                                        Deneyimli grafik tasarım ekibimizle hayal gücünüzü gerçeğe dönüştürüyoruz.
                                        Modern, şık ve kullanıcı odaklı tasarımlarla markanızı ön plana çıkarıyoruz.
                                    </p>
                                    <ul class="list-unstyled">
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Kurumsal Kimlik Tasarımı</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Grafik Tasarım ve Baskı</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check text-primary"></i>
                                            <span>Dijital Medya Tasarımı</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- taech tabs end -->

<!-- app two feature three start -->
<section class="services-icon ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-10">
                <div class="section-heading text-center">
                    <h2>Hizmetlerimiz</h2>
                    <p>
                        Uzman ekibimizle web ve mobil uygulama geliştirme, yazılım danışmanlığı hizmetleri sunuyoruz.
                        Müşteri odaklı yaklaşımımız ve güçlü teknik yeteneklerimizle dijital dönüşümünüzü hızlandırıyor,
                        işinizi büyütmenize yardımcı oluyoruz.
                    </p>
                </div>
                ,
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 p-0">
                <div class="single-service p-lg-5 p-4 text-center mt-3 border-end">
                    <div class="service-icon icon-center">
                        <img src="/assets/imgs/service/coding.png" alt="service icon" width="65" height="65" />
                    </div>
                    <div class="service-info-wrap">
                        <h3 class="h5">Web Uygulama Geliştirme</h3>
                        <p>
                            Web uygulamalarınızı geleceğe taşıyan yaratıcı çözümlerle iş süreçlerinizi optimize ediyor,
                            müşteri deneyimini güçlendiriyor ve rekabette her zaman bir adım önde olmanızı sağlıyoruz.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0">
                <div class="single-service p-lg-5 p-4 text-center mt-3 border-end">
                    <div class="service-icon icon-center">
                        <img src="/assets/imgs/service/app-development.png" alt="service icon" width="65" height="65" />
                    </div>
                    <div class="service-info-wrap">
                        <h3 class="h5">Mobil Uygulama Geliştirme</h3>
                        <p>
                            Güçlü performansa sahip, kullanıcı odaklı mobil uygulamalarla işinizi mobil
                            platformlarda bir adım öne taşıyor, kullanıcılarınızın ihtiyaçlarına özel çözümler sunuyoruz
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 p-0">
                <div class="single-service p-lg-5 p-4 text-center mt-3">
                    <div class="service-icon icon-center">
                        <img src="/assets/imgs/service/graphic-design.png" alt="service icon" width="65" height="65" />
                    </div>
                    <div class="service-info-wrap">
                        <h3 class="h5">Yazılım Danışmanlığı</h3>
                        <p>
                            Deneyimli ekibimizle şirketinize özel yazılım danışmanlığı sunuyor, iş süreçlerinizi
                            optimize ederek, teknolojik dönüşümünüzü yönlendiriyor ve rekabet avantajı elde etmenizi sağlıyoruz.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- app two feature three end -->

<!-- portfolio start -->
<section class="portfolio bg-light-subtle ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-10">
                <div class="section-heading text-center">
                    <h2>Portföyümüz</h2>
                    <p>
                        İşte gururla sunduğumuz portföyümüzde yer alan öncü ürünlerimizi keşfedin!
                    </p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="tab-button mb-5">
                    <ul class="nav nav-pills d-flex justify-content-center" id="pills-tab" role="tablist">
                        <!--<li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-all-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab" aria-controls="pills-all" aria-selected="true">
                                Hepsi
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-branding-tab" data-bs-toggle="pill" data-bs-target="#pills-branding" type="button" role="tab" aria-controls="pills-branding" aria-selected="false">
                                Branding
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-design-tab" data-bs-toggle="pill" data-bs-target="#pills-design" type="button" role="tab" aria-controls="pills-design" aria-selected="false">
                                Design
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-logo-tab" data-bs-toggle="pill" data-bs-target="#pills-logo" type="button" role="tab" aria-controls="pills-logo" aria-selected="false">
                                Logo
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-web-tab" data-bs-toggle="pill" data-bs-target="#pills-web" type="button" role="tab" aria-controls="pills-web" aria-selected="false">
                                Web
                            </button>
                        </li>-->
                    </ul>
                </div>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <!-- All -->
                <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="single-portfolio-item mb-30">
                                <div class="portfolio-item-img">
                                    <img src="/assets/images/products/labsis-kutu.jpg" alt="portfolio photo" class="img-fluid" />
                                    <div class="portfolio-info">
                                        <h5>
                                            <a href="/labsis" class="text-decoration-none text-white">LABSİS | Laboratuvar Yönetim Sistemi</a>
                                        </h5>
<!--                                        <div class="categories">-->
<!--                                            <span>Design,</span>-->
<!--                                            <span>Web</span>-->
<!--                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-portfolio-item mb-30">
                                <div class="portfolio-item-img">
                                    <img src="/assets/images/products/konvexity.jpg" alt="portfolio photo" class="img-fluid" />
                                    <div class="portfolio-info">
                                        <h5>
                                            <a href="/konvexity" class="text-decoration-none text-white">Konvexity | Kongre Yönetim Sistemi
                                            </a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-portfolio-item mb-30">
                                <div class="portfolio-item-img">
                                    <img src="/assets/images/products/offease.jpg" alt="portfolio photo" class="img-fluid" />
                                    <div class="portfolio-info">
                                        <h5>
                                            <a href="/offease" class="text-decoration-none text-white">OffEase | Büro Yönetim Sistemi
                                            </a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="single-portfolio-item mb-30">
                                <div class="portfolio-item-img">
                                    <img src="/assets/images/products/acadapp.jpg" alt="portfolio photo" class="img-fluid" />
                                    <div class="portfolio-info">
                                        <h5>
                                            <a href="/acadapp" class="text-decoration-none text-white">AcadApp | Akademik Başvuru & Yönetim Sis.
                                            </a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- portfolio end -->
<style>
    .brand-logo-grid img{
        margin-bottom: 10px;
    }
    .brand-logo-grid .bg-white span{
        padding: 3px 45px;
        border-top: 1px solid;
        margin-bottom: -5px;
    }
</style>
<!-- app two customer review start -->
<section class="brand-logo ptb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">
                <div class="section-heading text-center">
                    <h2>Referanslarımız</h2>
                    <p>Bugüne kadar birlikte çalıştığımız kurum, kuruluş ve organizasyonlar.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <ul class="brand-logo-grid list-unstyled">
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/atauni-color.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/agri-logo-renkli.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/ktuc-color.jpg" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/inonu.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/yyu-logo.png" width="135" alt="brand logo" />
                </li>
            </ul>
            <ul class="brand-logo-grid list-unstyled">
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/dicle-logo.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/ng-logo.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/ruyam-cicekcilik.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/gok-hukuk.png" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/1ebat.jpg" width="135" alt="brand logo" />
                </li>
            </ul>
            <ul class="brand-logo-grid list-unstyled">
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/2ebat.jpg" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/1enviro.jpg" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/5ilac.jpg" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/6ilac.jpg" width="135" alt="brand logo" />
                </li>
                <li class="bg-white">
                    <img src="/assets/images/ref-logo/7ilac.jpg" width="135" alt="brand logo" />
                </li>
            </ul>
        </div>
    </div>
</section>
<!-- app two customer review end -->
