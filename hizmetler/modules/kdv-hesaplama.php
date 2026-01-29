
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
                            <h3>KDV Hesaplama Aracı</h3>
                            <form action="<?= $url['path'] ?>" method="post" style="font-size: 17px">
                                <div class="form-group mb-4">
                                    <label class="form-control-label">İşlem Tipi (*)</label> <br>
                                    <label class="form-control-label" style="padding: 8px 0"><input type="radio" onclick="changeKdvTitle('kdv-dahil')" name="kdv-tipi" class="" value="kdv-dahil" <?= isset($_POST['kdv-tipi']) && $_POST['kdv-tipi'] == 'kdv-dahil' ? 'checked' : null ?>> KDV Dahil Tutardan KDV Hariç Tutarı Hesaplama</label>
                                    <label class="form-control-label"  style="padding: 2px 0"><input type="radio" onclick="changeKdvTitle('kdv-haric')" name="kdv-tipi" class="" value="kdv-haric" <?= isset($_POST['kdv-tipi']) && $_POST['kdv-tipi'] == 'kdv-haric' ? 'checked' : null ?>> KDV Hariç Tutardan KDV Dahil Tutarı Hesaplama</label>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-control-label">KDV Oranı (*)</label> <br>
                                    <label class="form-control-label" style="margin-right: 10px"><input type="radio" name="kdv-orani-chk" class="" value="1" <?= isset($_POST['kdv-orani-chk']) && $_POST['kdv-orani-chk'] == '1' ? 'checked' : null ?>> %1</label>
                                    <label class="form-control-label" style="margin-right: 10px"><input type="radio" name="kdv-orani-chk" class="" value="8" <?= isset($_POST['kdv-orani-chk']) && $_POST['kdv-orani-chk'] == '8' ? 'checked' : null ?>> %8</label>
                                    <label class="form-control-label" style="margin-right: 10px"><input type="radio" name="kdv-orani-chk" class="" value="18" <?= isset($_POST['kdv-orani-chk']) && $_POST['kdv-orani-chk'] == '18' ? 'checked' : null ?>> %18</label>
                                    <label class="form-control-label" style="margin-right: 10px"><input type="radio" name="kdv-orani-chk" class="" value="diger" <?= isset($_POST['kdv-orani-chk']) && $_POST['kdv-orani-chk'] == 'diger' ? 'checked' : null ?>> Diğer
                                        <input type="number" class="" name="kdv-orani"  value="<?= isset($_POST['kdv-orani']) ? $_POST['kdv-orani'] : null ?>"></label>
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-control-label kdv-label">Tutar (*)</label> <br>
                                    <input type="number" class="form-control" autofocus name="tutar" value="<?= isset($_POST['tutar']) ? $_POST['tutar'] : null ?>"></label>
                                </div>
                                <div class="form-group">
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Hesapla</button>
                                </div>
                            </form>
                            <?php if($_POST && (isset($_POST['kdv-tipi']) && (isset($_POST['kdv-orani-chk']) || isset($_POST['kdv-orani'])) && isset($_POST['tutar']))): ?>
                            <?php
                                if($_POST['kdv-tipi'] == 'kdv-dahil'){
                                    $hesaplanan = $_POST['tutar'] * 100 / (100 + $_POST['kdv-orani-chk']);
                                    $sonuc = number_format($hesaplanan,2).' ₺';
                                    $kdvOrani = $_POST['kdv-orani-chk'] != 'diger' ? $_POST['kdv-orani-chk'] : $_POST['kdv-orani'];

                                    echo '<div class="p-3 mt-4 rounded-custom">';
                                    echo '<h5>Hesaplama Başarıyla Tamamlandı</h5>';
                                    echo '<table class="table table-bordered"><tbody>';
                                    echo '<tr><td><b>KDV Hariç Tutar:</b></td><td>'.$sonuc.'</td></tr>';
                                    echo '<tr><td><b>KDV Tutarı (%'.$kdvOrani.'):</b></td><td>'.number_format($_POST['tutar']-$hesaplanan,2).' ₺</td></tr>';
                                    echo '<tr><td><b>KDV Dahil Tutar:</b></td><td>'.number_format($_POST['tutar'],2).' ₺</td></tr>';
                                    echo '</tbody></table></div>';
                                }elseif($_POST['kdv-tipi'] == 'kdv-haric'){
                                    $kdvOrani = $_POST['kdv-orani-chk'] != 'diger' ? $_POST['kdv-orani-chk'] : $_POST['kdv-orani'];
                                    $kdv = $_POST['tutar'] * $kdvOrani / 100;

                                    echo '<div class="p-3 mt-4 rounded-custom">';
                                    echo '<h5>Hesaplama Başarıyla Tamamlandı</h5>';
                                    echo '<table class="table table-bordered"><tbody>';
                                    echo '<tr><td><b>KDV Hariç Tutar:</b></td><td>'.number_format($_POST['tutar'],2).' ₺</td></tr>';
                                    echo '<tr><td><b>KDV Tutarı (%'.$kdvOrani.'):</b></td><td>'.number_format($kdv,2).' ₺</td></tr>';
                                    echo '<tr><td><b>KDV Dahil Tutar:</b></td><td>'.number_format($kdv + $_POST['tutar'],2).' ₺</td></tr>';
                                    echo '</tbody></table></div>';
                                }
                            ?>
                            <?php elseif($_POST): ?>
                            <div class="bg-danger-soft p-3 mt-4 rounded-custom"">
                                (*) işaretli tüm alanları doldurmanız gerekmektedir!
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <hr>
                    <div class="card rounded-custom mt-5">
                        <div class="card-body p-5">
                            <h4>KDV Nedir?</h4>
                            <p>
                                Türkiye'de 1984 yılında kabul edilen 3065 sayılı kanuna göre uygulanan, yapılan mal ve hizmet teslimlerinde alıcının satıcıya ödediği tüketim vergisi niteliğinde olan bir vergidir. Böylece malın ilk üretiminden nihai tüketimine kadar geçen süre içerisinde her aşamadaki katma değeri vergileyen bir dolaylı vergidir.
                            </p>
                            <h4>KDV Nasıl Hesaplanır?</h4>
                            <p>
                                KDV hesaplaması aşağıdaki formüllere göre kolayca hesaplanabilir;
                                <br><br>
                                <b>KDV hariç tutardan KDV dahil tutarı bulma;</b>
                                <br>
                                KDV Tutarı = (Ana Para) * (KDV Oranı) / 100
                                <br>
                                KDV Dahil Tutar = (Ana Para) + (KDV Tutarı) = (Ana Para) + [(Ana Para) * (KDV Oranı) / 100]
                                <br><br>
                                <b>KDV dahil tutardan KDV hariç tutarı bulma;</b>
                                <br>
                                KDV Tutarı = (Ana Para) - [ (Ana Para) * 100 / (100 + KDV Oranı) ]
                                <br>
                                KDV Hariç Tutar = (Ana Para) - (KDV Tutarı)
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <?php require 'components/moduleSideMenu.php'; ?>
            </div>
        </div>
    </div>
</section>
<script>
    function changeKdvTitle(type){
        if(type == 'kdv-dahil'){
            $('.kdv-label').html('KDV Dahil Tutar');
        }else if(type == 'kdv-haric'){
            $('.kdv-label').html('KDV Hariç Tutar');
        }
    }
</script>