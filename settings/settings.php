<?php

define('URL','https://kodaktuel.com');
if(isset($_GET['pageName'])){
    switch ($_GET['pageName']){
        case 'labsis':
            define('TITLE','Aktüel LABSİS - Laboratuvar Envanter Yönetim Sistemi | Kod Aktüel');
            define('DESC','Aktüel LABSİS Laboratuvar Yönetim Sistemi ile stok takibi, envanter yönetimi, randevu yönetimi, kullanıcı yönetimi, proforma fatura işlemleri, döner sermaye işlemleri ve daha fazlası...');
            define('KEYW','labsis, laboruvar stok sistemi, merkezi laboratuvar sistemi, lbys, laboratuvar bilgi yönetim sistemi, stok sistemi, laboratuvar envanter sistemi, labsis laboratuvar yönetim sistemi,laboratuvar envanter yönetim sistemi, laboratuvar, laboratuvar yönetim sistemi, laboratuvar envanter kayıt ve yönetim sistemi, laboratuvar stok yönetimi, laboratuvar envanter yönetimi, laboratuvar kayıt sistemi, laboratuvar sistemi, laboratuvar kayıt, cihaz randevu yönetimi, laboratuvar otomasyonu');
            define('IMG',URL.'/assets/images/products/labsis-kutu.jpg');
            break;

        case 'konvexity':
            define('TITLE','Konvexity - Kongre Yönetim Sistemi | Kod Aktüel');
            define('DESC','Konvexity, ulusal veya uluslararası bir kongrenin tüm süreçlerini dijitalleştiren, süreçlerin işleyişini hızlandıran, iş yükünü en aza indiren ve kongrenize profesyonellik katan bir kongre yönetim sistemidir.');
            define('KEYW','Konvexity, kongre, kongre yönetim sistemi, openconf, ulusal kongre, uluslararası kongre, kongre uzmanı, congress, congress management, aktüel kongre, kod aktüel kongre');
            define('IMG',URL.'/assets/images/products/konvexity.jpg');
            break;

        case 'offease':
            define('TITLE','OffEase - Büro Yönetim Sistemi | Kod Aktüel');
            define('DESC','OffEase, hukuk bürolarına yönelik hazırlanmış olan, müvekkillerin takibinden, büronun gelir giderine kadar bir çok işlevi yerine getiren bir büro yönetim sistemidir.');
            define('KEYW','offease, ofis yönetim sistemi, büro yönetim sistemi, büro yönetim otomasyonu, büro yönetimi, ofis yönetimi, aktüel ofis, kod aktüel büro, kod aktüel büro yönetim');
            define('IMG',URL.'/assets/images/products/offease.jpg');
            break;

        case 'acadapp':
            define('TITLE','AcadApp - Akademik Başvuru & Yönetim Sistemi | Kod Aktüel');
            define('DESC','AcadApp, üniversitelerde akademik kadrolara ve lisans üstü programlara başvuru sürecini yönetmenizi sağlayan ve süreci dijitalleştirerek iş yükünüzü minimize eden bir yönetim sistemidir.');
            define('KEYW','acadapp, akademik başvuru sistemi, akademik başvuru, lisansüstü başvuru sistemi, lisansüstü program başvurusu, lisansüstü başvuru programı, kod aktüel acadapp, academic application');
            define('IMG',URL.'/assets/images/products/acadapp.jpg');
            break;

        case 'iletisim':
            define('TITLE','İletişim | Kod Aktüel');
            define('DESC','Projelerimiz hakkında bilgi almak veya fikirlerinizi projeye dönüştürmek için bizimle iletişime geçin.');
            define('KEYW','kod aktüel iletişim, kod aktüel, kod aktuel, kodaktuel, aktüel, dijital dünyanın aktüel hali, yazılım, tasarım, akademik yazılımlar, profesyonel yazılım, erzurum yazılım, web yazılım, yusuf taşkesenligil, muhammed yusuf taşkesenligil, muhammed güler');
            define('IMG',URL.'/assets/images/products/color-logo-transparent.png');
            break;

        case 'hakkimizda':
            define('TITLE','Hakkımızda | Kod Aktüel');
            define('DESC','Biz web ve mobil dünyanın avantajlarını kullanarak iş ortaklarının iş yüklerini minimuma indirme amacıyla projeler üreten, her biri alanında uzman ve tecrübeli bir ekipten oluşan bir aileyiz.');
            define('KEYW','kod aktüel hakkında, kod aktüel ne zaman kuruldu, kod aktüel, kod aktuel, kodaktuel, aktüel, dijital dünyanın aktüel hali, yazılım, tasarım, akademik yazılımlar, profesyonel yazılım, erzurum yazılım, web yazılım, yusuf taşkesenligil, muhammed yusuf taşkesenligil, muhammed güler');
            define('IMG',URL.'/assets/images/products/color-logo-transparent.png');
            break;

        case 'basinda-biz':
            define('TITLE','Basında Biz | Kod Aktüel');
            define('DESC','Kod Aktüel ve ürünleri hakkında yerel, ulusal ve uluslararası yazılı ve görsel basında yer almış olan haberlerimiz.');
            define('KEYW','kod aktüel haber, kod aktüel haberleri, yazılım haberleri, erzurum kod aktüel haberleri, erzurum yazılım haberleri, erzurum yazılım şirketi haberleri,labsis haberleri, kod aktüel basın, yusuf taşkesenligil, muhammed yusuf taşkesenligil, muhammed güler');
            define('IMG',URL.'/assets/images/products/color-logo-transparent.png');
            break;

        default:
            define('TITLE','Kod Aktüel | Profesyonel Yazılım Evi');
            define('DESC','Aradığınız sayfa bulunamadı!');
            define('KEYW','kod aktüel, kod aktuel, kodaktuel, aktüel, dijital dünyanın aktüel hali, yazılım, tasarım, akademik yazılımlar, profesyonel yazılım, erzurum yazılım, erzurum yazılım firması, doğu anadolu yazılım firması, erzurum web yazılım firmaları, erzurum uygulama geliştirme, web yazılım, yusuf taşkesenligil, muhammed yusuf taşkesenligil, muhammed güler');
            define('IMG',URL.'/assets/images/products/color-logo-transparent.png');
            break;
    }
}else{
    define('TITLE','Kod Aktüel | Profesyonel Yazılım Evi');
    define('DESC','Kod Aktüel Profesyonel Yazılım Evi resmi web sitesi. Dijital dünyanın aktüel hali.');
    define('KEYW','kod aktüel, kod aktüel yazılım, yazılım, programlama, otomasyon sistemi, labsis, laboratuvar sistemi, takip sistemi, portal, online sistem, web yazılım, web sistemi, yazılım geliştirme, erzurum, erzurum yazılım, web sitesi, yusuf taşkesenligil, muhammed yusuf taşkesenligil, taşkesenligil, muhammed güler, güler, bilgisayar mühendisliği, web sitesi yapımı, erzurum yazılım geliştirme, erzurum sistem geliştirme');
    define('IMG',URL.'/assets/images/products/color-logo-transparent.png');
}

