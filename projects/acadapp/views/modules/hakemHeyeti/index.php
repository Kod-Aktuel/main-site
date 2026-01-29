<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Tamamlanmış Başvurular</h1>
        <div class="page-header-actions">

        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Aşağıdaki tabloda sistemde tamamlanmış olan başvurular listelenmiştir.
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
                        <th>Başvuru Sahibi</th>
                        <th>Başvuru Yapılan Kadro Tipi</th>
                        <th>Başvuru Yapılan Fakülte</th>
                        <th>Başvuru Yapılan A.B.D.</th>
                        <th>Başvuru Şartı</th>
                        <th>Başvuru Sahibi Özgeçmişi</th>
                        <th>Başvuru Detayları</th>
                        <th>Kriter Komisyonu Raporları</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $query = $db->from('tUserApplications')
                        ->join('tUsers','%s.uId = %s.uaUserId')
                        ->join('tAcademicStaffs', '%s.asId = %s.uaStaffId')
                        ->join('tUniversityFacultyAndInstutie','%s.ufiOBSId = tAcademicStaffs.asFacultyObsId')
                        ->join('tUniversityDepartmentAndABD','%s.udaOBSId = tAcademicStaffs.asABDObsId')
                        ->join('tAcademicStaffsRefereeCommittee', '%s.asrcStaffId = tAcademicStaffs.asId')
                        ->where('uaConfirmStatus', 2)
                        ->where('asrcUserId', $_SESSION['uId'])
                        ->all();

                    $i = 1;
                    foreach ($query as $item):
                        $finalizeResultCheck = $db->from('tAcademicStaffsRefereeResults')
                                                  ->where('asrrApplicationId',$item['uaId'])
                                                  ->where('asrrRefereeUserId',$_SESSION['uId'])
                                                  ->first();
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $item['uTitle'].' '.$item['uName'].' '.$item['uSurname'] ?></td>
                            <td><?= $item['asStaffTitle'] ?> </td>
                            <td><?= $item['ufiName'] ?></td>
                            <td><?= $item['udaName'] ?></td>
                            <td><?= $item['asRequirement'] ?></td>
                            <td> <a class="btn btn-custom btn-sm" href="<?= URL.'/ozgecmis/'.str_replace('/','ATA57',encrypt($item['uId'])) ?>" data-toggle="tooltip" data-placement="top" title="Özgeçmiş Görüntüle"> <i class="fa fa-user"></i> </a> </td>
                            <td> <a class="btn btn-custom btn-sm" href="<?= URL.'/basvuruDetay/'.str_replace('/','ATA57',encrypt($item['uaApplicationFormId'])) ?>" data-toggle="tooltip" data-placement="top" title="Başvuru Formunu Görüntüle"> <i class="fa fa-file"></i> </a> </td>
                            <td> <button class="btn btn-custom btn-sm" onclick="getCriteriaCommissionerReports('<?= encrypt($item['uaId']) ?>')" data-toggle="tooltip" data-placement="top" title="Raporları Görüntüle"> <i class="fa fa-search"></i> </button> </td>
                            <td>
                                <?php if($finalizeResultCheck): ?>
                                <span class="badge badge-<?= $finalizeResultCheck['asrrResult'] == 'Onaylandı' ? 'success' : 'danger' ?>" style="padding: 10px; font-size: 90%"><?= $finalizeResultCheck['asrrResult'] ?></span>
                                <?php else: ?>
                                <button onclick="finalizeApplication('<?= encrypt($item['uaId']) ?>','<?= encrypt('Onayla') ?>', '<?= encrypt($item['uTitle'].' '.$item['uName'].' '.$item['uSurname']) ?>')" class="btn btn-success btn-sm" data-toggle="tooltip" data-placement="top" title="Onayla"> <i class="fa fa-check"></i> </button>
                                <button onclick="finalizeApplication('<?= encrypt($item['uaId']) ?>','<?= encrypt('Reddet') ?>', '<?= encrypt($item['uTitle'].' '.$item['uName'].' '.$item['uSurname']) ?>')" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="Reddet"> <i class="fa fa-times"></i> </button>
                                <?php endif; ?>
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

<div class="modal fade" id="mdlCriteriaCommissionerReports" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Kriter Komisyonu Raporları</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>Komisyon Üyesi</th>
                        <th>Rapor</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="modal-footer text-left">
                <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
            </div>
        </div>
    </div>
</div>