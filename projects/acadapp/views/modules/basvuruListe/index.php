<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Başvurulabilecek Kadrolar</h1>
        <div class="page-header-actions">
            <!-- <button type="button" style="float:right!important" name="kimyasalmaddestoktakippdfAl" class="btn btn-primary btn-round"> <i class="fa fa-print"></i> PDF Rapor Al</button> -->
            <a href="/akademikBasvuru" style="float:right!important" class="btn btn-primary btn-round btn-custom"> <i class="fa fa-bookmark"></i> Başvuru Formlarım</a>
        </div>
    </div>
    <div class="page-content">

        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <?php
//                    echo encrypt('Dr. Öğr. Üyesi');
//                    echo "<br>";
                ?>
                <table id="dataTable" class="table table-hover dataTable table-striped w-full" data-plugin="dataTable">
                    <thead>
                    <tr>
                        <th style="width: 30px!important;">#</th>
                        <th>Fakülte Adı</th>
                        <th>ABD Adı</th>
                        <th>Kadro Ünvanı</th>
                        <th>Adedi</th>
                        <th>Derece</th>
                        <th>Ön Şart</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = $db->from('tAcademicStaffs')
                                        ->join('tUniversityFacultyAndInstutie','%s.ufiOBSId = %s.asFacultyObsId')
                                        ->join('tUniversityDepartmentAndABD','%s.udaOBSId = %s.asABDObsId')
                                        ->where('asStatus',1)
                                        ->all();
                            $i = 1;

                            $applicationControl = $db->from('tUserApplications')
                                                     ->where('uaUserId',$_SESSION['uId'])
                                                     ->all();
                            if($applicationControl)
                                $disabledButton = 'disabled';
                            else
                                $disabledButton = false;

                            foreach ($query as $item):
                                $control = $db->from('tUserApplications')
                                              ->join('tUserApplicationForms','%s.uafId = %s.uaApplicationFormId')
                                              ->where('uaStaffId',$item['asId'])
                                              ->where('uaUserId',$_SESSION['uId'])
                                              ->first();

                                //$button = '<a class="btn btn-info btn-sm" href="'.URL.'/basvuru/'.str_replace('/','ATA57',encrypt($control['uaId'])).'/'.str_replace('/','ATA57',encrypt($item['asId'])).'"> <i class="fa fa-caret-right"></i> Devam Et</a>';
                                if($control){
                                    $button = '<a class="btn btn-info btn-sm" href="/basvuru/'.str_replace('/','ATA57',encrypt($control['uafAcademicTitleId'])).'/'.str_replace('/','ATA57',encrypt($control['uafDepartmentAreaId'])).'" data-toggle="tooltip" data-placement="top" title="Başvuru Formunu Düzenle"> <i class="fa fa-pencil"></i> </a>';
                                    $button2 = '<a class="btn btn-warning btn-sm" href="/basvuruDetay/'.str_replace('/','ATA57',encrypt($control['uafId'])).'" data-toggle="tooltip" data-placement="top" title="Başvuru Formunu Görüntüle"> <i class="fa fa-search"></i> </a>';
                                }else{
                                    $button = '<button class="btn btn-custom btn-sm" onclick="openMdlApplicationForms(\''.encrypt($item['asId']).'\')" data-toggle="tooltip" data-placement="top" title="Başvuru Yap" '.$disabledButton.' > <i class="fa fa-plus"></i> </button>';
                                    $button2 = '';
                                }
                            ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $item['ufiName'] ?></td>
                                <td><?= $item['udaName'] ?></td>
                                <td><?= $item['asStaffTitle'] ?></td>
                                <td><?= $item['asCount'] ?></td>
                                <td><?= $item['asRate'] ?></td>
                                <td><?= $item['asRequirement'] ?></td>
                                <td><?= $button.' '.$button2 ?></td>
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

<div class="modal fade example-modal-lg" id="mdlApplicationForms" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-lg" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Başvuru Formları</h4>
            </div>
            <div class="modal-body">
                <div class="panel">
                    <div class="panel-body container-fluid">
                        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                            Daha önceden hazırladığınız uygulama formlarınız aşağıda listelenmektedir.
                        </div>
                        <input type="hidden" name="asId">
                        <table id="tblApplicationForms" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Alan</th>
                                    <th>Kadro Tipi</th>
                                    <th>Oluşturma Tarihi</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
        </div>
    </div>
</div>