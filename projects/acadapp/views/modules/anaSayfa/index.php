<div class="page">
    <div class="page-content container-fluid">
        <div class="row">
            <div class="col-lg-3">
                <!-- Page Widget -->
                <div class="card card-shadow text-center" style="height: inherit">
                    <div class="card-block">
                        <a class="avatar avatar-lg" href="javascript:void(0)">
                            <img src="/img/atauniDaireselLogo.png" alt="...">
                        </a>
                        <h4 class="profile-user"><?= $_SESSION['uName'].' '.$_SESSION['uSurname'] ?></h4>
                        <p class="profile-job"><?= $_SESSION['uTitle'] ?></p>
                        <hr>
                        <p> Atatürk Üniversitesi</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row">
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/dersler" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-info">
                                        <i class="icon fa fa-briefcase"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Ders Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tCourses')
                                            ->where('cUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/projeGorevleri" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-danger">
                                        <i class="icon fa fa-flask"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Proje Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tProjects')
                                            ->where('pUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/yonetilenTezler" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-success">
                                        <i class="icon fa fa-check"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Yönetilen Tez Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tManagedThesis')
                                            ->where('mtUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/patent" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-warning">
                                        <i class="icon fa fa-gift"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Patent Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tPatent')
                                            ->where('pUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/makaleler" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-warning">
                                        <i class="icon fa fa-file"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Makale Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tArticles')
                                            ->where('aUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/kitaplar" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-info">
                                        <i class="icon fa fa-book"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Kitap Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tBooks')
                                            ->where('bUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/bildiriler" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-danger">
                                        <i class="icon fa fa-bullhorn"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Bildiri Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tProceedings')
                                            ->where('pUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-md-4 col-sm-6 info-panel">
                        <a href="/editorluk" style="text-decoration: none">
                            <div class="card card-shadow">
                                <div class="card-block bg-custom p-20">
                                    <button type="button" class="btn btn-floating btn-sm btn-success">
                                        <i class="icon fa fa-pencil"></i>
                                    </button>
                                    <span class="ml-15 font-weight-400">Editörlük Sayısı</span>
                                    <div class="content-text text-center mb-0">
                                    <span class="font-size-40 font-weight-100">
                                        <?php
                                        $count = $db->from('tEditorships')
                                            ->where('eUserId',$_SESSION['uId'])
                                            ->all();

                                        echo count($count);
                                        ?>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
<!--            <div class="col-lg-6">-->
<!--                <div class="panel">-->
<!--                    <header class="panel-heading">-->
<!--                        <div class="panel-actions"></div>-->
<!--                        <h3 class="panel-title">Duyurular</h3>-->
<!--                    </header>-->
<!--                    <div class="panel-body">-->
<!--                        <table class="table table-hover">-->
<!--                            <tbody>-->
<!--                            <tr>-->
<!--                                <td>1</td>-->
<!--                                <td>Doçentlik ve Doktora Öğretim Üyesi alım kriterleri güncellendi. Alım kriterlerinin detaylarına ulaşmak için-->
<!--                                    <a href="https://atauni.edu.tr/--366/atamalar" target="_blank">tıklayınız</a> (03.08.2021)</td>-->
<!--                            </tr>-->
<!--                            <tr>-->
<!--                                <td>2</td>-->
<!--                                <td>Doçentlik ve Doktora Öğretim Üyesi alım ilanı için son başvuru tarihi 15.08.2021 (03.08.2021)</td>-->
<!--                            </tr>-->
<!--                            <tr>-->
<!--                                <td>3</td>-->
<!--                                <td>Akademik Performans Başvuru Sistemi yayına alındı. (02.08.2021)</td>-->
<!--                            </tr>-->
<!--                            </tbody>-->
<!--                        </table>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
            <div class="col-lg-12">
                <div class="panel">
                    <header class="panel-heading">
                        <div class="panel-actions"></div>
                        <h3 class="panel-title">Sistem Tanıtım Videosu</h3>
                    </header>
                    <div class="panel-body">
                        <video width="640" height="370" controls style="display: block; margin: 0 auto;">
                            <source src="https://atama.atauni.edu.tr/atamasistemi.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>