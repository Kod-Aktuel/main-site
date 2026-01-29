<?php

error_reporting(0);
$url ="https://api.genelpara.com/iframe/?symbol=altin&altin=GA,C,Y,T,CMR";
$curl = curl_init();
curl_setopt_array($curl,[
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
]);

$data = curl_exec($curl);
$doc = new DOMDocument();
$doc->loadHTML('<?xml version="1.0" encoding="utf-8"?>'.$data);
$xpath = new DOMXpath($doc);
$veri  = $xpath->query('//*/div/div/div/ul');

foreach ($veri as $a)
{
    $kisaltma = $xpath->query('li[1]', $a)->item(0)->nodeValue; //Kısaltmalar: Gram - Çeyrek - Yarım - Tam - Cumhuriyet
    $isim = $xpath->query   ('li[2]', $a)->item(0)->nodeValue;
    $deger = $xpath->query('li[3]/span', $a)->item(0)->nodeValue;

    $fiyatlar[$kisaltma] = [
        'isim' => $isim,
        'deger' => $deger,
    ];
}

?>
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
                            <h3>Altın Fiyatı Hesaplama</h3>
                            <table class="table table-bordered" style="text-align: center; margin-bottom: 0!important;">
                                <tr>
                                    <td><span><b><?= $fiyatlar['Gram']['isim']?></b></span> <br><?= $fiyatlar['Gram']['deger']?>₺</td>
                                    <td><span><b><?= $fiyatlar['Çeyrek']['isim']?></b></span> <br><?= $fiyatlar['Çeyrek']['deger']?>₺</td>
                                    <td><span><b><?= $fiyatlar['Yarım']['isim']?></b></span> <br><?= $fiyatlar['Yarım']['deger']?>₺</td>
                                    <td><span><b><?= $fiyatlar['Tam']['isim']?></b></span> <br><?= $fiyatlar['Tam']['deger']?>₺</td>
                                    <td><span><b><?= $fiyatlar['Cumhuriyet']['isim']?></b></span> <br><?= $fiyatlar['Cumhuriyet']['deger']?>₺</td>
                                </tr>
                            </table>
                            <small style="font-size: 8pt">* Güncel altın fiyatları <b><a href="https://genelpara.com" target="_blank">genelpara.com</a></b> web sayfasından alınmaktadır. Altın fiyatı hesaplama aracı <b>sadece bilgilendirme amaçlıdır.</b> Proje geliştiricisi olan <b>Kod Aktüel Profesyonel Yazılım Evi</b>, hiçbir şekilde sorumluluk kabul etmemektedir. Son güncellenme saati <b><?= date('d.m.Y H:i:s')?></b></small>
                            <form action="<?= CURRENT_PATH ?>" method="post" style="margin-top: 20px">
                                <div class="row">
                                    <div class="form-group">
                                        <label class="">Gram Altın Miktarı</label>
                                        <input type="text" class="form-control" name="Gram" value="<?= isset($_POST['Gram']) ? $_POST['Gram'] : null?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Çeyrek Altın Miktarı</label>
                                        <input type="text" class="form-control" name="Çeyrek" value="<?= isset($_POST['Çeyrek']) ? $_POST['Çeyrek'] : null?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Yarım Altın Miktarı</label>
                                        <input type="text" class="form-control" name="Yarım" value="<?= isset($_POST['Yarım']) ? $_POST['Yarım'] : null?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Tam Altın Miktarı</label>
                                        <input type="text" class="form-control" name="Tam" value="<?= isset($_POST['Tam']) ? $_POST['Tam'] : null?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="">Cumhuriyet Altını Miktarı</label>
                                        <input type="text" class="form-control" name="Cumhuriyet" value="<?= isset($_POST['Cumhuriyet']) ? $_POST['Cumhuriyet'] : null?>">
                                    </div>
                                    <div class="form-group">
                                        <br>
                                        <button type="submit" class="btn btn-primary btn-sm">Hesapla</button>
                                    </div>
                                </div>
                            </form>
                            <?php if($_POST): ?>
                            <div class="bg-success-soft p-3 mt-4 rounded-custom"">
                            <?php

                                function duzenle($fiyat){
                                    $fiyat = explode(',',$fiyat);
                                    $sonuc = substr_replace($fiyat[0],'.',-3,0);
                                    return $sonuc.','.$fiyat[1];
                                }
                                $gramFiyat = (float)str_replace(',','.',str_replace('.','',$fiyatlar['Gram']['deger'])) * (float)$_POST['Gram'];
                                $ceyrekFiyat = (float)str_replace(',','.',str_replace('.','',$fiyatlar['Çeyrek']['deger'])) * (float)$_POST['Çeyrek'];
                                $yarimFiyat = (float)str_replace(',','.',str_replace('.','',$fiyatlar['Yarım']['deger'])) * (float)$_POST['Yarım'];
                                $tamFiyat = (float)str_replace(',','.',str_replace('.','',$fiyatlar['Tam']['deger'])) * (float)$_POST['Tam'];
                                $cumhuriyetFiyat = (float)str_replace(',','.',str_replace('.','',$fiyatlar['Cumhuriyet']['deger'])) * (float)$_POST['Cumhuriyet'];

                                $toplam = (float)$gramFiyat + (float)$ceyrekFiyat + (float)$yarimFiyat + (float)$tamFiyat + (float)$cumhuriyetFiyat;
                                echo 'Altınlarınızın <b>'.date('d.m.Y').'</b> tarihi ve <b>'.date('H:i').'</b> saati itibariyle yaklaşık değeri: <b>'.duzenle(str_replace('.',',',$toplam)).'₺</b>';// number_format(str_replace('.',',',$toplam),4);
                            ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="card rounded-custom mt-5">
                    <div class="card-body p-5">
                        <h4>Altınım Kaç Lira Hesaplama Aracı Nedir?</h4>
                        <p>Altınım Kaç Lira hesaplama aracı, elinizde bulunan farklı tipteki altınların toplamda kaç türk lirası ettiğini hesaplayabilmeniz için geliştirilmiş basit bir hesaplama aracıdır.
                            <br>
                            <br>
                            Hesaplama yapabilmek için yukarıda ki forma, ilgili altın tipinden kaç adet olduğunu yazıp "Hesapla" butonuna tıklamanız yeterlidir.
                            <br>
                            <br>
                            <b>Ör:</b> elinizde 13 gram ve 2 yarım altın varsa <b>sadece gram altın ve yarım altın alanlarına</b> mevcut adetlerini yazı diğer alanları boş bırakınız.
                        <hr>
                            <b><i>Not: Güncel altın fiyatları <a href="https://genelpara.com" target="_blank">genelpara.com</a> web sayfasından alınmaktadır. Altın fiyatı hesaplama aracı sadece bilgilendirme amaçlıdır. Proje geliştiricisi olan Kod Aktüel Profesyonel Yazılım Evi, hiçbir şekilde sorumluluk kabul etmemektedir.</i></b>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <?php require 'components/moduleSideMenu.php'; ?>
            </div>
        </div>
    </div>
    </div>
</section>