<!--
    -- Tablonun en altında oluşturduğumuz butonda bir link oluşturuyoruz ve oluşturduğumuz butonda şifreli veriler kullanıyoruz. Bazı verilerin şifreli hallerinde slash(/) işareti oluşuyor ve bu durum link yapısını bozduğu için str_replace ile (/) işaretini ATA57 diye bizim belirlediğimiz bir string ile dğeiştiriyoruz.
-->
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Aktif Başvurularım</h1>
        <div class="page-header-actions">
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağdıdaki tabloda daha önce yaptığınız tamamlanan/tamamlanmayan başvurularınız listelenmektedir.
        </div>

        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <table id="dataTable" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                    <thead>
                    <tr>
                        <th style="width: 30px!important;">#</th>
                        <th>Fakülte Adı</th>
                        <th>ABD Adı</th>
                        <th>Kadro Ünvanı</th>
                        <th>Başvuru Durumu</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $query = $db->from('tUserApplications')
                                ->join('tAcademicStaffs','%s.asId = %s.uaStaffId')
                                ->join('tUniversityFacultyAndInstutie','%s.ufiOBSId = tAcademicStaffs.asFacultyObsId')
                                ->join('tUniversityDepartmentAndABD','%s.udaOBSId = tAcademicStaffs.asABDObsId')
                                ->where('uaUserId',$_SESSION['uId'])
                                ->all();
                    $i = 1;
                    foreach ($query as $item):
                        switch ($item['uaConfirmStatus']){
                            case 'Hazırlık Sürecinde':
                                $className = 'warning';
                                break;

                            case 'İncelemede':
                                $className = 'info';
                                break;

                            case 'Sonuçlandı':
                                $className = 'success';
                                break;
                        }
                        $detailButton = URL.'/basvuruDetay/'.str_replace('/','ATA57',encrypt($item['uaId']));
                        $continueButton = URL.'/basvuru/'.str_replace('/','ATA57',encrypt($item['uaId'])).'/'.str_replace('/','ATA57',encrypt($item['asId']));
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $item['ufiName'] ?></td>
                            <td><?= $item['udaName'] ?></td>
                            <td><?= $item['asStaffTitle'] ?></td>
                            <td><span class="badge badge-<?= $className ?>" style="padding: 9px!important;font-size: inherit"><?= $item['uaConfirmStatus'] ?></span> </td>
                            <td>
                                <a class="btn btn-info btn-sm" href="<?= $detailButton ?>" data-toggle="tooltip" data-placement="top" title="Detay Görüntüle"> <i class="fa fa-search"></i> </a>
                                <?php if($className != 'warning'){ ?>
                                <button class="btn btn-danger btn-sm" onclick="unsubmitApplication('<?= encrypt($item['uaId']) ?>')" data-toggle="tooltip" data-placement="top" title="Başvuruyu Geri Çek"> <i class="fa fa-undo"></i> </button>
                                <?php }else{ ?>
                                <a class="btn btn-custom btn-sm" href="<?= $className == 'warning' ? $continueButton : 'javascript:void(0)' ?>" data-toggle="tooltip" data-placement="top" title="Başvuruya Devam Et"> <i class="fa fa-mouse-pointer"></i> </a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php
                        $i++;
                    endforeach;
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
