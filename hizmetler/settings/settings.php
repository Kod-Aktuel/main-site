<?php
require_once 'settings/config.php';
require_once 'settings/function.php';

define('TITLE','Kod Aktüel | Online Hizmetler');
define('DESC','Kod Aktüel Profesyonel Yazılım Evi tarafından hizmete sunulan online hizmetler.');
define('KEYW','kod aktüel, kod aktüel yazılım, online hizmetler, yazılım, programlama, online sistem, erzurum yazılım, md5 şifreleme, online md5, online md5 hash, online md5 generator, online md5 calculator, online md5 converter, online ip2logn, online ip2long converter, online long2ip, online long2ip converter');

$allModules = array(
    '/altinim-kac-lira' => array(
        'url' => '/altinim-kac-lira',
        'title' => 'Altınım Kaç Lira?',
        'sub-title' => 'Altınım Kaç Lira?',
        'desc' => 'Altınım Kaç Lira aracı, elinizde bulunan farklı tipteki altınların toplamda kaç türk lirası ettiğini hesaplayabilmeniz için geliştirilmiş basit bir hesaplama aracıdır.',
        'seo-title' => 'Kod Aktüel | Altınım Kaç Lira?',
        'seo-desc' => 'Kod Aktüel Online Hizmetler Altınım Kaç Lira uygulaması ile elinizde bulunan farklı cinsteki altınların toplam tutarını hesaplayabilirsiniz.',
        'seo-keyw' => 'altın fiyatları, altın araçları, altın fiyat hesaplama, altınım kaç lira, altın satış fiyatı, altın alış fiyatı, güncel altın fiyatları, gram altın, çeyrek altın, yarım altın, tam altın, kod aktüel, kodaktuel, kod aktüel online hizmetler',
    ),
    '/kelime-sayaci' => array(
        'url' => '/kelime-sayaci',
        'title' => 'Kelime Sayacı',
        'sub-title' => 'Word Counter',
        'desc' => 'Giriş parametresi olarak verilen bir metinde kaç kelimenin olduğunu veren online araçtır.',
        'seo-title' => 'Kod Aktüel | Kelime Sayacı',
        'seo-desc' => 'Kod Aktüel Online Hizmetler Kelime Sayacı uygulaması ile bir metin parçacığında kaç kelimenin var olduğunu kolay bir şekilde bulabilirsiniz.',
        'seo-keyw' => 'kelime sayacı, word counter, kaç kelime var, online kelime sayacı, online word counter, paragrafta kaç kelime var, how many words are in the paragraph, kod aktüel, kodaktuel, kod aktüel online hizmetler',
    ),
    '/md5-generator' => array(
        'url' => '/md5-generator',
        'title' => 'MD5 Şifreleme',
        'sub-title' => 'MD5 Generator',
        'desc' => 'MD5 (Message-Digest algorithm 5), yaygın olarak kullanılan bir şifreleme fonksiyonudur.',
        'seo-title' => 'Kod Aktüel | MD5-Generator',
        'seo-desc' => 'Kod Aktüel Online Hizmetler ile md5 şifreleme işlemini basit bir şekilde yapabilirsiniz. Aynı zamanda md5 nedir, md5 şifreleme algoritması nasıl çalışır sorularına cevap bulabilirsiniz.',
        'seo-keyw' => 'md5 şifreleme, php md5 şifreleme, online md5, online md5 hash, online md5 generator, online md5 calculator, md5 nedir, md5 şifreleme nedir, md5 hash nedir, md5 algoritması nasıl çalışır,kod aktüel, kodaktuel'
    ),
    '/ip2long' => array(
        'url' => '/ip2long',
        'title' => 'ip2long Dönüştürme',
        'sub-title' => 'ip2long Convert',
        'desc' => 'IPv4 adreslerini basit bir şekilde long veri tipine çevirerek kaydını kolaylaştırın.',
        'seo-title' => 'Kod Aktüel | ip2long',
        'seo-desc' => 'Kod Aktüel Online Hizmetler ile IPv4 adreslerini basit bir şekilde long veri tipine dönüştürün. Aynı zamanda ip2long fonksiyonu nasıl kullanılır, ip2long fonksiyonu nedir sorularına cevap bulun.',
        'seo-keyw' => 'kod aktüel, kod aktüel, kod aktuel, kodaktuel, ip2long, ip2long nedir, what is ip2long, ip2long converter, ip2long online, online ip2long, php ip2long'
  ),
    '/kdv-hesaplama' => array(
        'url' => '/kdv-hesaplama',
        'title' => 'KDV Hesaplama',
        'sub-title' => 'KDV Dahil / Hariç Fiyat Hesaplama',
        'desc' => 'KDV hesaplama aracı ile KDV dahil fiyattan KDV tutarını veya KDV hariç fiyattan toplam tutarı hesaplayabilirsiniz.',
        'seo-title' => 'Kod Aktüel | KDV Hesaplama - KDV Hariç veya Dahil Tutarı Hesaplama',
        'seo-desc' => 'KDV hesaplama aracı ile KDV dahil fiyattan KDV tutarını veya KDV hariç fiyattan toplam tutarı hesaplayabilirsiniz. KDV hariç tutarı bulma veya KDV dahil toplam tutarı bulma işlemleri bu araç ile artık çok kolay.',
        'seo-keyw' => 'kdv hesaplama, online kdv hesaplama, kdv hesaplama aracı, kdv nasıl hesaplanır, kdv hariç tutarı bulma, kdv dahil fiyat hesaplama, kdv dahil tutarı hesaplama, kod aktüel, kod aktüel, kod aktuel, kodaktuel'
  ),
    '/long2ip' => array(
        'url' => '/long2ip',
        'title' => 'long2ip Dönüştürme',
        'sub-title' => 'long2ip Convert',
        'desc' => 'IPv4 adreslerinin long karşılıklarını basit bir şekilde IPv4 adresine çevirin.',
        'seo-title' => 'Kod Aktüel | long2ip',
        'seo-desc' => 'Kod Aktüel Online Hizmetler ile IPv4 adreslerinin long karşılıklarını basit bir şekilde IPv4 adresine dönüştürün. Aynı zamanda long2ip fonksiyonu nasıl kullanılır, long2ip fonksiyonu nedir sorularına cevap bulun.',
        'seo-keyw' => 'long2ip, long2ip nedir, online long2ip, long to ip, what is long2ip, long2ip converter, long2ip online, online long2ip, php long2ip kod aktüel, kod aktuel, kodaktuel'
  ),
    '/tc-kimlik-no-dogrulama' => array(
        'url' => '/tc-kimlik-no-dogrulama',
        'title' => 'T.C. Kimlik No Doğrulama',
        'sub-title' => 'T.C. Kimlik Kontrol',
        'desc' => 'Bir T.C. kimlik numarasının geçerli olup olmadığını basit bir şekilde kontrol edebilirsiniz.',
        'seo-title' => 'Kod Aktüel | T.C. Kimlik No Doğrulama',
        'seo-desc' => 'Kod Aktüel Online Hizmetler ile bir T.C. kimlik numarasının geçerli olup olmadığını öğrenebilirsiniz.',
        'seo-keyw' => 'tc kimlik sorgula, online tc sorgula, online tc doğrula, tc kimlik sorgulama, tc kimlik no sorgulama, tc kimlik no doğrulama, tc kimlik kontrol, tc kimlik no kontrol, tc kimlik numarası kontrol, kod aktüel, kod aktuel, kodaktuel'
  ),
    '/metin-uzunlugu-bulma' => array(
        'url' => '/metin-uzunlugu-bulma',
        'title' => 'Metin Uzunluğu Bulma',
        'sub-title' => 'Finding Text Length',
        'desc' => 'Verilen bir metin değerinin karakter sayısı uzunluğunu hesaplayabileceğiniz ücretsiz bir hizmet.',
        'seo-title' => 'Kod Aktüel | Metin Uzunluğu Bulma',
        'seo-desc' => 'Kod Aktüel Online Hizmetler ile, verilen bir metin değerinin karakter sayısı uzunluğunu basit bir şekilde bulun.',
        'seo-keyw' => 'metin uzunluğu bulma, online metin uzunluğu bulma, metnin uzunluğunu alma, meitn kaç karakter, string uzunluğu alma, string uzunluğu bulma, get text lenght, text length, strlen, strlen nedir, what is strlen, php strlen, php strlen function, php strlen fonksiyonu, string uzunluğu bulma, get string size, get string length,kod aktüel, kod aktuel, kodaktuel, '
    ),
    '/url-encode' => array(
        'url' => '/url-encode',
        'title' => 'URL Encode',
        'sub-title' => 'URL Encode',
        'desc' => 'Normal bir string verinin URL formatına dönüştürülmüş halini verir.',
        'seo-title' => 'Kod Aktüel | URL Encode - URL Formata Dönüştürme',
        'seo-desc' => 'URL Encode fonksiyonu normal girilmiş metinlerin URL formatına uygun ASCII karşılıklarını veren birçok programlama dilinde yer alan fonksiyondur.',
        'seo-keyw' => 'url encode, online url encode,  url formatına dönüştürme, url kodlama, url ascii converter, url converter, url formatlama, url encode nedir, url encode nasıl çalışır, kod aktüel, kodaktüel, kodaktuel'
    ),
    '/url-decode' => array(
        'url' => '/url-decode',
        'title' => 'URL Decode',
        'sub-title' => 'URL Decode',
        'desc' => 'URL Formatına dönüştürülmüş metni orjinal hale dönüştüren online formatlama aracı',
        'seo-title' => 'Kod Aktüel | URL Decode - URL Formatı Dönüştürme',
        'seo-desc' => 'URL Decode fonksiyonu ASCII karakterleriyle URL formatına dönüştürülmüş bir metnin orjinal hale çevrilmesini sağlayan, birçok programlama dilinde yer alan bir fonksiyondur.',
        'seo-keyw' => 'url decode, online url decode,  url formatını orjinale dönüştürme, url dekodlama, url ascii converter, url converter, url formatlama, url decode nedir, url decode nasıl çalışır, kod aktüel, kodaktüel, kodaktuel'
    ),
//    '/google-sira-bulucu' => array(
//        'url' => '/google-sira-bulucu',
//        'title' => 'Google Sıra Bulucu',
//        'sub-title' => 'Google Page Rank Finder',
//        'desc' => 'Web sitesinizin verilen bir anahtar kelimeye göre Google arama motorunda kaçıncı sırada çıktığını bulabilirsiniz.',
//        'seo-title' => 'Kod Aktüel | Google Sıra Bulucu',
//        'seo-desc' => 'Kod Aktüel Online Hizmetler ile, web sitesinizin verilen bir anahtar kelimeye göre Google arama motorunda kaçıncı sırada çıktığını bulun.',
//        'seo-keyw' => 'kod aktüel, kod aktuel, kodaktuel, google kaçıncı sıradayım, google sıra bulucu, sıra bulucu, kaçıncı sırada çıkıyorum, google sitem kaçıncı sırada, page rank finder, google page rank finder, get page rank, get google page rank'
//    ),
);

?>