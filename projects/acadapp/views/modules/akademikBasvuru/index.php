<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Akademik Başvuru</h1>
        <div class="page-header-actions">
        </div>
    </div>
    <div class="page-content">
        <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
            Bu sayfadan, istediğiniz herhangi bir alan için başvuru formu oluşturabilirsiniz. Oluşturacağınız başvuru formu sistemde kaydedilir ve bir kadroya başvuracağınız zaman bu formu kullanabilirsiniz.
        </div>
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title">Yeni Başvuru Formu Oluştur</h3>
            </header>
            <div class="panel-body">
                <div class="example-wrap">
                    <div class="list-group bg-blue-grey-100 bg-inherit">
                        <?php
                        /*$faculties = $db->from('tUniversityFacultyAndInstutie')
                                        ->join('tDepartmentArea','%s.daId = %s.ufiDepartmentArea')
                                        ->where('ufiStatus',1)
                                        ->orderBy('ufiName')
                                        ->all();
                        foreach ($faculties as $faculty):*/

                        $departmentAreas = $db->from('tDepartmentArea')->all();
                        foreach ($departmentAreas as $departmentArea):
                            ?>
                            <a class="list-group-item blue-grey-500" href="javascript:void(0)">
                                <i class="fa fa-building" aria-hidden="true"></i> <?= $departmentArea['daName'] ?>
                                <button class="btn btn-custom btn-xs float-right" onclick="openMdlAcademicTitle('<?= str_replace('/','ATA57',encrypt($departmentArea['daId'])) ?>')" data-toggle="tooltip" data-placement="top" title="Başvuru Formu Oluştur"> <i class="fa fa-plus"></i> </button>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title">Daha Önce Oluşturduğunuz Başvuru Formları</h3>
            </header>
            <div class="panel-body">
                <table class="table table-hover dataTable table-striped w-full">
                    <thead>
                    <tr>
                        <th>Başvuru Alanı</th>
                        <th>Başvuru Yapılan Kadro Tipi</th>
                        <th>Oluşturma Tarihi</th>
                        <th>İşlem</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php
                            $userForms = $db->from('tUserApplicationForms')
                                           ->join('tAcademicTitles','%s.atId = %s.uafAcademicTitleId')
                                           ->join('tDepartmentArea','%s.daId = %s.uafDepartmentAreaId')
                                           ->where('uafUserId',$_SESSION['uId'])
                                           ->all();
                            foreach ($userForms as $userForm):
                        ?>
                        <tr>
                            <td><?= $userForm['daName'] ?></td>
                            <td><?= $userForm['atName'] ?></td>
                            <td><?= tarihDonusturDBdenHTMLye($userForm['uafCreateDate']) ?></td>
                            <td>
                                <a class="btn btn-sm btn-custom" href="/basvuru/<?= str_replace('/','ATA57',encrypt($userForm['atId'])) ?>/<?= str_replace('/','ATA57',encrypt($userForm['daId'])) ?>"> <i class="fa fa-caret-right"></i> Devam Et</a>
                                <a class="btn btn-sm btn-danger text-white" onclick="deleteApplicationForm('<?= encrypt($userForm['uafId']) ?>','<?= $userForm['daName'] ?>','<?= $userForm['atName'] ?>','<?= tarihDonusturDBdenHTMLye($userForm['uafCreateDate']) ?>')"> <i class="fa fa-trash"></i> Formu Sil</a>
                                <a href="<?= URL ?>views/modules/akademikBasvuru/export.php?uafId=<?= encrypt($userForm['uafId']) ?>" class="btn btn-sm btn-success text-white"><i class="fa fa-file"></i> Excel'e Aktar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade example-modal" id="mdlAcademicTitle" aria-hidden="true" role="dialog" tabindex="-1">
    <div class="modal-dialog" style="/*max-width: none; width: 70%*/">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h4 class="modal-title">Ünvan Seçimi</h4>
            </div>
            <form id="frmAcademicTitle" method="post">
                <div class="modal-body">
                    <div class="panel">
                        <div class="panel-body container-fluid">
                            <div class="alert alert-alt alert-primary alert-dismissible alert-custom" role="alert">
                                Başvuru yapacağınız ünvanı seçiniz
                            </div>
                            <input type="hidden" name="daId">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label class="form-control-label" for="inputBasicLastName">Ünvan Tipi</label>
                                    <select name="atId" class="form-control" required>
                                        <option value="">Seçim Yapınız</option>
                                        <?php
                                            $academicTitles = $db->from('tAcademicTitles')->all();
                                            foreach ($academicTitles as $academicTitle):
                                        ?>
                                           <option value="<?= str_replace('/','ATA57',encrypt($academicTitle['atId'])) ?>"><?= $academicTitle['atName'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer text-left">
                    <button type="submit" class="btn btn-custom">Devam Et</button>
                    <button class="btn btn-sm btn-white" data-dismiss="modal" href="javascript:void(0)">Vazgeç</button>
                </div>
            </form>
        </div>
    </div>
</div>