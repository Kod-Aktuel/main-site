<?php
    $data = $db->from('tUsers')
               ->where('uId',$_SESSION['uId'])
               ->first();
?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Kişisel Bilgiler</h1>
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
                <form id="frmContactInfos" method="post">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="">Ünvan</label>
                            <select name="uTitle" class="form-control" required>
                                <option value="Arş. Gör." <?= $data['uTitle'] == 'Arş. Gör.' ? 'selected' : null ?>>Arş. Gör.</option>
                                <option value="Arş. Gör. Dr." <?= $data['uTitle'] == 'Arş. Gör. Dr.' ? 'selected' : null ?>>Arş. Gör. Dr.</option>
                                <option value="Öğr. Gör." <?= $data['uTitle'] == 'Öğr. Gör.' ? 'selected' : null ?>>Öğr. Gör.</option>
                                <option value="Öğr. Gör. Dr." <?= $data['uTitle'] == 'Öğr. Gör. Dr.' ? 'selected' : null ?>>Öğr. Gör. Dr.</option>
                                <option value="Dr. Öğr. Üyesi" <?= $data['uTitle'] == 'Dr. Öğr. Üyesi' ? 'selected' : null ?>>Dr. Öğr. Üyesi</option>
                                <option value="Doç. Dr." <?= $data['uTitle'] == 'Doç. Dr.' ? 'selected' : null ?>>Doç. Dr.</option>
                                <option value="Prof. Dr." <?= $data['uTitle'] == 'Prof. Dr.' ? 'selected' : null ?>>Prof. Dr.</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Ad</label>
                            <input type="text" class="form-control" name="uName" value="<?= $data['uName'] ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Soyad</label>
                            <input type="text" class="form-control" name="uSurname" value="<?= $data['uSurname'] ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="">Mail Adresi</label>
                            <input type="text" class="form-control" name="uMail" value="<?= $data['uMail'] ?>" required>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">Telefon Numarası</label>
                            <input type="text" name="uPhone" class="form-control" value="<?= $data['uPhone'] ?>" data-mask="(000) 000 0000" placeholder="(XXX) XXX XXXX" required>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">TC Kimlik No</label>
                            <input type="text" name="uTCNo" class="form-control" value="<?= $data['uTCNo'] ?>" data-mask="00000000000" required>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">ORCID No</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                            <input type="text" name="uOrcidNo" class="form-control" value="<?= $data['uOrcidNo'] ?>"  required>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">Scopus ID</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                            <input type="text" name="uScopusId" class="form-control" value="<?= $data['uScopusId'] ?>" required>
                        </div>
                        <div class="form-group col-lg-4">
                            <label for="">Research ID</label> <span><i class="fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Tooltip on top"></i></span>
                            <input type="text" name="uResearchId" class="form-control" value="<?= $data['uResearchId'] ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-custom float-right"><i class="fa fa-save"></i> Güncelle</button>
                </form>
            </div>
        </div>
    </div>
</div>