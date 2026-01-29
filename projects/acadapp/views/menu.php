<div class="site-menubar">
    <div class="site-menubar-body">
        <div>
            <div>
                <ul class="site-menu" data-plugin="menu">
                    <li class="site-menu-category">Menü</li>
                    <?php if($_SESSION['uType'] == 1){ ?>
                    <li class="site-menu-item <?= !isset($_GET['do']) ? 'active open' : null ?>">
                        <a href="<?= URL; ?>">
                            <i class="site-menu-icon fa fa-home" aria-hidden="true"></i>
                            <span class="site-menu-title">Anasayfa</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'kisiselBilgiler' ? 'active open' : null ?>">
                        <a href="/kisiselBilgiler">
                            <i class="site-menu-icon fa fa-user" aria-hidden="true"></i>
                            <span class="site-menu-title">Kişisel Bilgiler</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'ogrenimBilgisi' ? 'active open' : null ?>">
                        <a href="/ogrenimBilgisi">
                            <i class="site-menu-icon fa fa-graduation-cap" aria-hidden="true"></i>
                            <span class="site-menu-title">Öğrenim Bilgisi</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'ales' ? 'active open' : null ?>">
                        <a href="/ales">
                            <i class="site-menu-icon fa fa-language" aria-hidden="true"></i>
                            <span class="site-menu-title">ALES Bilgisi</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'yabanciDil' ? 'active open' : null ?>">
                        <a href="/yabanciDil">
                            <i class="site-menu-icon fa fa-language" aria-hidden="true"></i>
                            <span class="site-menu-title">Yabancı Dil Bilgisi</span>
                        </a>
                    </li>
                    <li class="site-menu-item has-sub <?= ($_GET['do'] == 'akademikGorev' || $_GET['do'] == 'idariGorev' || $_GET['do'] == 'universiteDisiDeneyim') ? 'active open' : null ?>">
                        <a href="javascript:void(0)">
                            <i class="site-menu-icon fa fa-id-card" aria-hidden="true"></i>
                            <span class="site-menu-title">Deneyimler</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <ul class="site-menu-sub">
                            <li class="site-menu-item <?= $_GET['do'] == 'akademikGorev' ? 'active open' : null ?>">
                                <a href="/akademikGorev">
                                    <span class="site-menu-title">Akademik Görev</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'idariGorev' ? 'active open' : null ?>">
                                <a href="/idariGorev">
                                    <span class="site-menu-title">İdari Görev</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'universiteDisiDeneyim' ? 'active open' : null ?>">
                                <a href="/universiteDisiDeneyim">
                                    <span class="site-menu-title">Üniversite Dışı Deneyim</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'dersler' ? 'active open' : null ?>">
                        <a href="/dersler">
                            <i class="site-menu-icon fa fa-briefcase" aria-hidden="true"></i>
                            <span class="site-menu-title">Dersler</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'projeGorevleri' ? 'active open' : null ?>">
                        <a href="/projeGorevleri">
                            <i class="site-menu-icon fa fa-flask" aria-hidden="true"></i>
                            <span class="site-menu-title">Proje Görevleri</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'yonetilenTezler' ? 'active open' : null ?>">
                        <a href="/yonetilenTezler">
                            <i class="site-menu-icon fa fa-check" aria-hidden="true"></i>
                            <span class="site-menu-title">Yönetilen Tezler</span>
                        </a>
                    </li>
                    <li class="site-menu-item has-sub <?= ($_GET['do'] == 'makaleler' || $_GET['do'] == 'kitaplar' || $_GET['do'] == 'bildiriler' || $_GET['do'] == 'editorluk') ? 'active open' : null ?>">
                        <a href="javascript:void(0)">
                            <i class="site-menu-icon fa fa-paperclip" aria-hidden="true"></i>
                            <span class="site-menu-title">Yayınlar</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <ul class="site-menu-sub">
                            <li class="site-menu-item <?= $_GET['do'] == 'makaleler' ? 'active open' : null ?>">
                                <a href="/makaleler">
                                    <span class="site-menu-title">Makale</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'kitaplar' ? 'active open' : null ?>">
                                <a href="/kitaplar">
                                    <span class="site-menu-title">Kitap</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'bildiriler' ? 'active open' : null ?>">
                                <a href="/bildiriler">
                                    <span class="site-menu-title">Tebliğ (Bildiri)</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'editorluk' ? 'active open' : null ?>">
                                <a href="/editorluk">
                                    <span class="site-menu-title">Editörlük</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="site-menu-item has-sub <?= ($_GET['do'] == 'tasarim' || $_GET['do'] == 'odul' || $_GET['do'] == 'patent') ? 'active open' : null ?>">
                        <a href="javascript:void(0)">
                            <i class="site-menu-icon fa fa-gift" aria-hidden="true"></i>
                            <span class="site-menu-title">Tasarım / Ödül / Patent</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <ul class="site-menu-sub">
                            <li class="site-menu-item <?= $_GET['do'] == 'tasarim' ? 'active open' : null ?>">
                                <a href="/tasarim">
                                    <span class="site-menu-title">Tasarım</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'odul' ? 'active open' : null ?>">
                                <a href="/odul">
                                    <span class="site-menu-title">Ödül</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'patent' ? 'active open' : null ?>">
                                <a href="/patent">
                                    <span class="site-menu-title">Patent</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'hakemlikler' ? 'active open' : null ?>">
                        <a href="/hakemlikler">
                            <i class="site-menu-icon fa fa-asterisk" aria-hidden="true"></i>
                            <span class="site-menu-title">Hakemlikler</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'sanatsalFaaliyet' ? 'active open' : null ?>">
                        <a href="/sanatsalFaaliyet">
                            <i class="site-menu-icon fa fa-paint-brush" aria-hidden="true"></i>
                            <span class="site-menu-title">Sanatsal Faaliyetler</span>
                        </a>
                    </li>
                    <li class="site-menu-item has-sub <?= ($_GET['do'] == 'arastirmaSertifika' || $_GET['do'] == 'uyelik') ? 'active open' : null ?>">
                        <a href="javascript:void(0)">
                            <i class="site-menu-icon fa fa-bars" aria-hidden="true"></i>
                            <span class="site-menu-title">Diğer</span>
                            <span class="site-menu-arrow"></span>
                        </a>
                        <ul class="site-menu-sub">
                            <li class="site-menu-item <?= $_GET['do'] == 'arastirmaSertifika' ? 'active open' : null ?>">
                                <a href="/arastirmaSertifika">
                                    <span class="site-menu-title">Araştırma/Sertifika/Diğer</span>
                                </a>
                            </li>
                            <li class="site-menu-item <?= $_GET['do'] == 'uyelik' ? 'active open' : null ?>">
                                <a href="/uyelik">
                                    <span class="site-menu-title">Üyelikler</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'akademikBasvuru' ? 'active open' : null ?>">
                        <a href="/akademikBasvuru">
                            <i class="site-menu-icon fa fa-plus" aria-hidden="true"></i>
                            <span class="site-menu-title">Akademik Başvuru</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'basvuruListe' ? 'active open' : null ?>">
                        <a href="/basvuruListe">
                            <i class="site-menu-icon fa fa-plus" aria-hidden="true"></i>
                            <span class="site-menu-title">Aktif Kadro İlanları</span>
                        </a>
                    </li>
                    <?php }elseif ($_SESSION['uType'] == 2){ ?>
                    <li class="site-menu-item <?= $_GET['do'] == 'kriterKomisyonu' ? 'active open' : null ?>">
                        <a href="/kriterKomisyonu">
                            <i class="site-menu-icon fa fa-check" aria-hidden="true"></i>
                            <span class="site-menu-title">Tamamlanmış Başvurular</span>
                        </a>
                    </li>
                    <?php }elseif ($_SESSION['uType'] == 3){ ?>
                    <li class="site-menu-item <?= $_GET['do'] == 'hakemHeyeti' ? 'active open' : null ?>">
                        <a href="/hakemHeyeti">
                            <i class="site-menu-icon fa fa-check" aria-hidden="true"></i>
                            <span class="site-menu-title">Tamamlanmış Başvurular</span>
                        </a>
                    </li>
                    <?php }elseif ($_SESSION['uType'] == 4){ ?>
                    <li class="site-menu-item <?= $_GET['do'] == 'kriterKomisyonuOlusturma' ? 'active open' : null ?>">
                        <a href="/kriterKomisyonuOlusturma">
                            <i class="site-menu-icon fa fa-user-plus" aria-hidden="true"></i>
                            <span class="site-menu-title">Kriter Komisyonu Oluşturma</span>
                        </a>
                    </li>
                    <?php }elseif ($_SESSION['uType'] == 5){ ?>
                    <li class="site-menu-item <?= $_GET['do'] == 'hakemHeyetiOlusturma' ? 'active open' : null ?>">
                        <a href="/hakemHeyetiOlusturma">
                            <i class="site-menu-icon fa fa-user-plus" aria-hidden="true"></i>
                            <span class="site-menu-title">Hakem Heyeti Oluşturma</span>
                        </a>
                    </li>
                    <li class="site-menu-item <?= $_GET['do'] == 'kadroIlanlari' ? 'active open' : null ?>">
                        <a href="/kadroIlanlari">
                            <i class="site-menu-icon fa fa-plus" aria-hidden="true"></i>
                            <span class="site-menu-title">Kardo İlanları</span>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</div>
