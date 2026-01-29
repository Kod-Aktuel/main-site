<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Kadro İlanı Ekleme</h1>
        <div class="page-header-actions">
        </div>
    </div>
    <div class="page-content">
        <div class="panel">
            <header class="panel-heading">
                <div class="panel-actions"></div>
                <h3 class="panel-title"></h3>
            </header>
            <div class="panel-body">
                <form id="frmAddNewStaff">
                    <div class="row">
                        <div class="form-group col-lg-4">
                            <label for="">İlan Sahibi Fakülte/Yüksek Okul (*)</label>
                            <select name="asFacultyObsId" class="form-control" data-plugin="select2" required>
                                <option value="">Seçim Yapınız</option>
                                <?php
                                    $queryFaculties = $db->from('tUniversityFacultyAndInstutie')
                                                         ->where('ufiStatus',1)
                                                         ->orderBy('ufiName')
                                                         ->all();
                                    foreach ($queryFaculties as $faculty):
                                ?>
                                <option value="<?= encrypt($faculty['ufiOBSId']) ?>"><?= $faculty['ufiName'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">İlan Sahibi A.B.D. (*)</label>
                            <select name="asABDObsId" class="form-control" data-plugin="select2" required>

                            </select>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">Kadro Ünvanı (*)</label>
                            <select name="asStaffTitle" class="form-control" data-plugin="select2" required>
                                <?php
                                $queryTitles = $db->from('tAcademicTitles')
                                    ->orderBy('atName')
                                    ->all();
                                foreach ($queryTitles as $title):
                                    ?>
                                    <option value="<?= encrypt($title['atId']) ?>"><?= $title['atName'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group col-lg-2">
                            <label for="">Kadro Derecesi (*)</label>
                            <input type="number" name="asRate" class="form-control" required />
                        </div>
                        <div class="form-group col-lg-2">
                            <label for="">Kadro Sayısı (*)</label>
                            <input type="number" name="asCount" class="form-control" required />
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">İlan Başlangıç Tarihi (*)</label>
                            <input type="text" name="asStartDate" class="form-control" data-mask="00.00.0000" required placeholder="XX.XX.XXXX"/>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">İlan Bitiş Tarihi (*)</label>
                            <input type="text" name="asEndDate" class="form-control" data-mask="00.00.0000" required placeholder="XX.XX.XXXX"/>
                        </div>
                        <div class="form-group col-lg-12">
                            <label for="">İlan Şartları (*)</label>
                            <textarea id='asRequirement' name='asRequirement'></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-custom float-right"> <i class="fa fa-check"></i> Kaydet</button>
                </form>
            </div>
        </div>
    </div>
</div>

