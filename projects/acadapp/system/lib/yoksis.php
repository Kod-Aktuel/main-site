<?php
error_reporting(1);
//@session_start();
class yoksisProfilBilgi {

    private $kullanici_ad;
    private $kullanici_sifre;
    private $wsdl;
    private $servis;
    private $yoksisCevap;

    function __construct() {
        $this->kullanici_ad     = (float) 45793049270;
        $this->kullanici_sifre  = 'GA331#$vfr';
        //$this->wsdl             = 'http://servisler.yok.gov.tr/ws/ozgecmisv1?wsdl';
        $this->wsdl             = 'https://servisler.yok.gov.tr/ws/OzgecmisV2?wsdl';
        $context = stream_context_create([
            'ssl' => [
                // set some SSL/TLS specific options
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);
        //$this->servis           = new SOAPClient($this->wsdl,['stream_context' => $context]);
	try {
	        $this->servis = new SoapClient($this->wsdl, array('stream_context' => $context, "login" => '103545', "password" => '92hTAc3@g!'));
	} catch (Exception $e) {
		return "Serviste Hata Oluştu";
	}
    }


    function parametre ($tc)
    {
        return array(
            array(
                "parametre" =>
                    array(
                        'P_KULLANICI_ID'    => $this->kullanici_ad,
                        'P_SIFRE'           => $this->kullanici_sifre,
                        'P_TC_KIMLIK_NO'    => (float) $tc,
                    )
            )
        );

    }

    function parametreDetay ($tc, $eserId)
    {
        return array(
            array(
                "parametre" =>
                    array(
                        'P_KULLANICI_ID'    => $this->kullanici_ad,
                        'P_SIFRE'           => $this->kullanici_sifre,
                        'P_TC_KIMLIK_NO'    => (float) $tc,
                        'P_ESER_ID'    => (float) $eserId,
                    )
            )
        );

    }

    function getirUAKTemelAlan()
    {
        $liste   = $this->servis->__soapCall("getTemelAlanBilgisiV1",$this->parametre());
        $liste   = is_array($liste->temelAlanListe) ? $liste->temelAlanListe : array($liste->temelAlanListe);
        $veriler = false;
        $alanlar = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):

                if ( $bilgiler->ANAHTARKELIME1_AD ) { $alanlar[] = $bilgiler->ANAHTARKELIME1_AD; }
                if ( $bilgiler->ANAHTARKELIME2_AD ) { $alanlar[] = $bilgiler->ANAHTARKELIME2_AD; }
                if ( $bilgiler->ANAHTARKELIME3_AD ) { $alanlar[] = $bilgiler->ANAHTARKELIME3_AD; }

                $veriler = array(
                    'uak_temelalan' => $bilgiler->TEMEL_ALAN_AD,
                    'uak_bilimalan' => $bilgiler->BILIM_ALAN_AD,
                    'uak_kelimeler' => implode( ", ", $alanlar )
                );

            endif;
        endforeach;

        return $veriler;
    }

    function getirOgrenimBilgiler($tc)
    {
        $liste   = $this->servis->__soapCall("getirOgrenimBilgisiListesi",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->OgrenimBilgisiListesi) ? $liste->OgrenimBilgisiListesi : array($liste->OgrenimBilgisiListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[$bilgiler->BITTAR1] = array(
                    'ogrenim_id'      => $bilgiler->ID,
                    'ogrenim_seviye'      => $bilgiler->PROGRAM_ADI,
                    'ogrenim_universite'  => $bilgiler->UNV_BIRIM_ADI,
                    'ogrenim_fakulte'     => $bilgiler->FAKULTEBILGISI,
                    'ogrenim_bolum'       => $bilgiler->BOLUMBILGISI,
                    'ogrenim_abd'         => $bilgiler->ALANBILGISI,
                    'ogrenim_tez'         => $bilgiler->TEZ_ADI,
                    'ogrenim_byil'        => $bilgiler->BASTAR1,
                    'ogrenim_syil'        => $bilgiler->BITTAR1
                );
            endif;
        endforeach;
        return $veriler;
    }

    function getirAkademikGorevler($tc)
    {
        $liste   = $this->servis->__soapCall("getirAkademikGorevListesi",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->AkademikGorevListesi) ? $liste->AkademikGorevListesi : array($liste->AkademikGorevListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[] = array(
                    'gorev_id'          => $bilgiler->GOREV_ID,
                    'gorev_ulke'          => $bilgiler->ULKE_AD,
                    'gorev_universite'    => $bilgiler->UNIV_BIRIM_ADI,
                    'gorev_fakulte'       => $bilgiler->FAKULTEBILGISI,
                    'gorev_bolum'         => $bilgiler->BOLUMBILGISI,
                    'gorev_alan'          => $bilgiler->ALANBILGISI,
                    'gorev_unvan'         => $bilgiler->KADRO_UNVAN_ADI,
                    'gorev_byil'          => $bilgiler->BASTAR1,
                    'gorev_syil'          => $bilgiler->BITTAR1
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirMakaleler($tc)
    {

        $liste   = $this->servis->__soapCall("getMakaleBilgisiV1",$this->parametre($tc));

//        return $liste;

        $liste   = is_array($liste->makaleListe) ? $liste->makaleListe : array($liste->makaleListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[] = $this->getirMakaleDetay($tc, $bilgiler->YAYIN_ID);
//                array_push($veriler, $this->getirMakaleDetay($tc, $bilgiler->YAYIN_ID));
//                $veriler[] = array(
//                    'yayin_ad'      => $bilgiler->MAKALE_ADI,
//                    'yayin_tur'     => $bilgiler->ENDEKS,
//                    'yayin_yazar'   => $bilgiler->YAZAR_ADI,
//                    'yayin_dergi'   => $bilgiler->DERGI_ADI,
//                    'yayin_yil'     => $bilgiler->YIL,
//                    'yayin_sayi'    => $bilgiler->SAYI,
//                    'yayin_issn'    => $bilgiler->ISSN,
//                    'yayin_doi'     => $bilgiler->DOI,
//                    'yayin_bsayfa'  => $bilgiler->ILK_SAYFA,
//                    'yayin_ssayfa'  => $bilgiler->SON_SAYFA,
//                    'yayin_url'     => $bilgiler->ERISIM_LINKI,
//                    'yayin_dil'     => $bilgiler->YAYIN_DILI_ADI
//                );
            endif;
        endforeach;
        return $veriler;
    }

    function getirMakaleDetay($tc, $eserId)
    {

        $liste   = $this->servis->__soapCall("getMakaleBilgisiDetayV1",$this->parametreDetay($tc,$eserId));
//        return $liste;
        $liste   = is_array($liste->makaleListesiDetay) ? $liste->makaleListesiDetay : array($liste->makaleListesiDetay);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler = array(
                    'yayin_id'      => $bilgiler->YAYIN_ID,
                    'yayin_ad'      => $bilgiler->MAKALE_ADI,
                    'yayin_tur'     => $bilgiler->ENDEKS,
                    'yayin_yazar'   => $bilgiler->YAZAR_ADI,
                    'yayin_dergi'   => $bilgiler->DERGI_ADI,
                    'yayin_yil'     => $bilgiler->YIL,
                    'yayin_sayi'    => isset($bilgiler->SAYI) ? $bilgiler->SAYI : null,
                    'yayin_issn'    => isset($bilgiler->ISSN) ? $bilgiler->ISSN : null,
                    'yayin_doi'     => isset($bilgiler->DOI) ? $bilgiler->DOI : null,
                    'yayin_url'     => isset($bilgiler->ERISIM_LINKI) ? $bilgiler->ERISIM_LINKI : null,
                    'yayin_dil'     => $bilgiler->YAYIN_DILI_ADI
                );
            endif;
        endforeach;
        return $veriler;
    }

    function getirUnvanDisiDeneyimler($tc)
    {
        $liste   = $this->servis->__soapCall("getirUnvDisiDeneyimListesi",$this->parametre($tc));
        
        $liste   = is_array($liste->deneyimListesi) ? $liste->deneyimListesi : array($liste->deneyimListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[] = array(
                    'deneyim_id' => $bilgiler->DENEYIM_ID,
                    'deneyim_kurum' => $bilgiler->KURULUS_ADI,
                    'deneyim_gorev' => $bilgiler->GOREV_ADI,
                    'deneyim_byil'  => $bilgiler->BAS_TAR,
                    'deneyim_syil'  => $bilgiler->BIT_TAR,
                    'deneyim_detay' => trim($bilgiler->IS_TANIMI) ? trim($bilgiler->IS_TANIMI) : null
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirTezDanismanliklar($tc)
    {
        $liste   = $this->servis->__soapCall("getirTezDanismanListesi",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->tezDanismanListesi) ? $liste->tezDanismanListesi : array($liste->tezDanismanListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler[] = array(
                    'tez_kayit_id'      => $bilgiler->KAYIT_ID,
                    'tez_kaynak'        => $bilgiler->VERIKAYNAK,
                    'tez_yer_adi'       => $bilgiler->YER_ADI,
                    'tez_ulke'          => $bilgiler->ULKE,
                    'tez_tur'           => $bilgiler->TUR_ADI,
                    'tez_ad'            => $bilgiler->TEZ_ADI,
                    'tez_yil'           => $bilgiler->YIL,
                    'tez_durum'         => $bilgiler->DURUM_ADI,
                    'tez_yazar'         => $bilgiler->YAZAR_ADI . " " . $bilgiler->YAZAR_SOYADI,
                    'tez_universite'    => $bilgiler->UNIVERSITE_AD,
                    'tez_enstitu'       => $bilgiler->ENSTITU_AD,
                    'tez_abd'           => $bilgiler->ABD_AD
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirOduller($tc)
    {
        $liste   = $this->servis->__soapCall("getOdulListesiV1",$this->parametre($tc));
        $liste   = is_array($liste->odulListesi) ? $liste->odulListesi : array($liste->odulListesi);
        $veriler = array();
        foreach ($liste as $bilgiler):
            $veriler[] = array(
                'odul_id'           => $bilgiler->ODUL_ID,
                'odul_ad'           => $bilgiler->ODUL_ADI,
                'odul_yil'          => $bilgiler->ODUL_TARIH,
                'odul_detay'        => $bilgiler->FAAL_DETAY_ADI,
                'odul_tur'          => $bilgiler->ODUL_TURU,
                'odul_kisi_sayi'    => $bilgiler->KISI_SAYISI,
                'odul_kisi_sira'    => $bilgiler->ODUL_KISI_SIRA,
                'odul_kurum_tur'   => $bilgiler->ISYERI_TURU_ADI,
                'odul_kurum'        => $bilgiler->KURULUS_ADI,
                'odul_tesvik_puan'  => $bilgiler->TESV_PUAN,
                'odul_ulke'         => $bilgiler->ULKE_AD

            );
        endforeach;

        return $veriler;
    }

    function getirSanatsalFaalietler($tc)
    {
        $liste   = $this->servis->__soapCall("getSanatsalFaalV1",$this->parametre($tc));
        $liste   = is_array($liste->sanatsalFaalListe) ? $liste->sanatsalFaalListe : array($liste->sanatsalFaalListe);
        $veriler = array();
        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[] = array(
                    'faal_id'            => $bilgiler->S_ID,
                    'faal_ana_tur'       => $bilgiler->ANATUR_ADI,
                    'faal_kapsam'        => $bilgiler->KAPSAM_AD,
                    'faal_tip'           => $bilgiler->TIP_ADI,
                    'faal_etkinlik'      => $bilgiler->ETKINLIK_ADI,
                    'faal_etklinlik_yeri'=> $bilgiler->ETKINLIK_YERI,
                    'faal_etkinlik_turu' => $bilgiler->ETKINLIK_TURU_AD,
                    'faal_bas_tarihi'    => $bilgiler->BAS_TARIH,
                    'faal_bit_tarihi'    => $bilgiler->BIT_TARIH,
                    'faal_ulke'          => $bilgiler->ULKE_ADI,
                    'faal_dil'           => $bilgiler->DIL_ADI,
                    'faal_kisi_sayisi'   => $bilgiler->KISI_SAYISI,
                    'faal_kisi_sirasi'   => $bilgiler->KISI_SIRASI,
                    'faal_sure'          => $bilgiler->ETKINLIK_SURESI,
                    'faal_kurum_adi'     => $bilgiler->KURUM_AD,

                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirUyelikler($tc)
    {
        $liste   = $this->servis->__soapCall("getirUyelikListesi",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->uyelikListesi) ? $liste->uyelikListesi : array($liste->uyelikListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if($bilgiler->AKTIF_PASIF == 1):
                $veriler[] = array(
                    'uyelik_id'       => $bilgiler->UYELIK_ID,
                    'uyelik_kurum'    => $bilgiler->KURULUS_ADI,
                    'uyelik_byil'     => $bilgiler->BAS_TAR,
                    'uyelik_syil'     => $bilgiler->BIT_TAR,
                    'uyelik_pozisyon' => $bilgiler->UYELIK_DURUMU_AD,
                    'kurulus_turu'    => $bilgiler->KURULUS_TURU_AD,
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirPatentler($tc)
    {
        $liste   = $this->servis->__soapCall("getPatentBilgisiV1",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->patentListe) ? $liste->patentListe : array($liste->patentListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            $veriler[] = $this->getirPatentDetay($tc,$bilgiler->PATENT_ID);
//            $veriler[] = array(
//                'patent_id'                 => $bilgiler->PATENT_ID,
//                'patent_ad'                 => $bilgiler->PATENT_ADI,
//                'patent_kategori'           => $bilgiler->KATEGORI,
//                'patent_kapsam'             => $bilgiler->KAPSAM,
//                'patent_no'                 => $bilgiler->PATENT_NO,
//                'patent_basvuru_sahipler'   => $bilgiler->BASVURU_SAHIPLERI,
//                'patent_bulus_sahipler'     => $bilgiler->BULUS_SAHIPLERI,
//                'patent_sinif'              => $bilgiler->PATENT_SINIF,
//                'patent_tarih'              => $bilgiler->PATENT_TARIHI,
//                'patent_kisi_sayi'          => $bilgiler->KISI_SAYISI,
//                'patent_tesvik_puan'        => $bilgiler->TESV_PUAN
//            );
        endforeach;

        return $veriler;
    }

    function getirPatentDetay($tc, $eserId)
    {
        $liste   = $this->servis->__soapCall("getPatentBilgisiDetayV1",$this->parametreDetay($tc,$eserId));
//        return $liste;
        $liste   = is_array($liste->patentListe) ? $liste->patentListe : array($liste->patentListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler = array(
                    'patent_id'                 => $bilgiler->PATENT_ID,
                    'patent_ad'                 => $bilgiler->PATENT_ADI,
                    'patent_kategori'           => $bilgiler->KATEGORI,
                    'patent_kapsam'             => $bilgiler->KAPSAM,
                    'patent_no'                 => $bilgiler->PATENT_NO,
                    'patent_basvuru_sahipler'   => $bilgiler->BASVURU_SAHIPLERI,
                    'patent_bulus_sahipler'     => $bilgiler->BULUS_SAHIPLERI,
                    'patent_sinif'              => $bilgiler->PATENT_SINIF,
                    'patent_tarih'              => $bilgiler->PATENT_TARIHI,
                    'patent_kisi_sayi'          => $bilgiler->KISI_SAYISI,
                    'patent_tesvik_puan'        => $bilgiler->TESV_PUAN
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirTasarimlar($tc)
    {
        $liste   = $this->servis->__soapCall("getTasarimBilgisiV1",$this->parametre($tc));
        $liste   = is_array($liste->tasarimListesi) ? $liste->tasarimListesi : array($liste->tasarimListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if(count($bilgiler) == 0)
            {
                return;
            }
            $veriler[] = array(
                'tasarim_id'            => $bilgiler->P_TASARIM_ID,
                'tasarim_sahipleri'     => $bilgiler->TASARIM_SAHIPLERI,
                'tasarim_tur'           => $bilgiler->TASARIM_TURU_ADI,
                'tasarim_tur_detay'     => $bilgiler->TASARIM_TURU_DETAY_AD,
                'tasarim_ad'            => $bilgiler->TASARIM_ADI,
                'tasarim_btarih'        => $bilgiler->BAS_TARIHI,
                'tasarim_starih'        => $bilgiler->BITIS_TARIHI,
                'tasarim_kisi_sayi'     => $bilgiler->KISI_SAYISI,
                'tasarim_tesvik_puan'   => $bilgiler->TESV_PUAN
            );
        endforeach;


        return $veriler;
    }

    function getirProjeler($tc)
    {
        $liste   = $this->servis->__soapCall("getirProjeListesi",$this->parametre($tc));
        $liste   = is_array($liste->projeListe) ? $liste->projeListe : array($liste->projeListe);
        $veriler = array();
        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler[] = $this->getirProjeDetay($tc, $bilgiler->PROJE_ID);
//                $veriler[] = array(
//                    'proje_id'      => $bilgiler->PROJE_ID,
//                    'proje_ad'      => $bilgiler->PROJE_AD,
//                    'proje_durum'   => $bilgiler->PROJE_DURUMU_AD,
//                    'proje_tur_ad'  => $bilgiler->PROJE_TURU_AD,
//                    'proje_konum'   => $bilgiler->PROJE_KONUMU_AD,
//                    'proje_kapsam'  => $bilgiler->KAPSAM_AD,
//                    'proje_btarih'  => $bilgiler->BAS_TAR,
//                    'proje_starih'  => $bilgiler->BIT_TAR,
//                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirProjeDetay($tc, $eserId)
    {
        $liste   = $this->servis->__soapCall("getirProjeListesiDetay",$this->parametreDetay($tc, $eserId));
        $liste   = is_array($liste->projeListe) ? $liste->projeListe : array($liste->projeListe);
        $veriler = array();
        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler = array(
                    'proje_id'      => $bilgiler->PROJE_ID,
                    'proje_ad'      => $bilgiler->PROJE_AD,
                    'proje_durum'   => $bilgiler->PROJE_DURUMU_AD,
                    'proje_tur_ad'  => $bilgiler->PROJE_TURU_AD,
                    'proje_konum'   => $bilgiler->PROJE_KONUMU_AD,
                    'proje_kapsam'  => $bilgiler->KAPSAM_AD,
                    'proje_btarih'  => $bilgiler->BAS_TAR,
                    'proje_starih'  => $bilgiler->BIT_TAR,
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirHakemlikler($tc)
    {
        $liste   = $this->servis->__soapCall("getHakemlikBilgisiV1",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->hakemlikListe) ? $liste->hakemlikListe : array($liste->hakemlikListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if(count($bilgiler) == 0)
            {
                return;
            }
            $veriler[] = array(
                'hakemlik_id'           => $bilgiler->YAYIN_ID,
                'hakemlik_alan'         => $bilgiler->ALAN_BILGISI,
                'hakemlik_yayin_ev'     => $bilgiler->YAYIN_YERI,
                'hakemlik_tur'          => $bilgiler->HAKEMLIK_TURU_AD,
                'hakemlik_kapsam'       => $bilgiler->KAPSAM_AD,
                'hakemlik_yayin_dil'    => $bilgiler->YAYIN_DILI_ADI,
                'hakemlik_sayi'         => $bilgiler->HAKEMLIK_SAYISI,
                'hakemlik_endeks'       => $bilgiler->ENDEKS
            );
        endforeach;

        return $veriler;
    }

    function getirKitaplar($tc)
    {
        $liste   = $this->servis->__soapCall("getKitapBilgisiV1",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->kitapListe) ? $liste->kitapListe : array($liste->kitapListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler[] = $this->getirKitapDetay($tc, $bilgiler->YAYIN_ID);
//                $veriler[] = array(
//                    'yayin_id'          => $bilgiler->YAYIN_ID,
//                    'kitap_kapsam'      => $bilgiler->KAPSAM_AD,
//                    'kitap_tur'         => $bilgiler->KITAP_TUR,
//                    'kitap_adi'         => $bilgiler->KITAP_ADI,
//                    'kitap_katki'       => $bilgiler->KATKI_DUZEYI_AD,
//                    'kitap_bolum_adi'   => $bilgiler->BOLUM_ADI,
//                    'kitap_yazar'       => $bilgiler->YAZAR_ADI,
//                    'kitap_yazar_yok_id'=> $bilgiler->YAZAR_ID,
//                    'kitap_editor'      => $bilgiler->EDITOR_ADI,
//                    'kitap_ulke'        => $bilgiler->ULKE_ADI,
//                    'kitap_yil'         => $bilgiler->YIL,
//                    'kitap_isbn'        => $bilgiler->ISBN,
//                    'kitap_yayin_dili'  => $bilgiler->YAYIN_DILI_ADI,
//                    'kitap_alan_bilgisi'=> $bilgiler->ALAN_BILGISI,
//                    'kitap_guncelleme'  => $bilgiler->GUNCELLEME_TARIHI,
//                    'kitap_yayinevi'  => $bilgiler->YAYIN_EVI,
//                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirKitapDetay($tc, $eserId)
    {
        $liste   = $this->servis->__soapCall("getKitapBilgisiDetayV1",$this->parametreDetay($tc,$eserId));
//        return $liste;
        $liste   = is_array($liste->kitapListe) ? $liste->kitapListe : array($liste->kitapListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if( (int) $bilgiler->AKTIF_PASIF == 1):
                $veriler = array(
                    'yayin_id'          => $bilgiler->YAYIN_ID,
                    'kitap_kapsam'      => $bilgiler->KAPSAM_AD,
                    'kitap_tur'         => $bilgiler->KITAP_TUR,
                    'kitap_adi'         => $bilgiler->KITAP_ADI,
                    'kitap_katki'       => $bilgiler->KATKI_DUZEYI_AD,
                    'kitap_bolum_adi'   => $bilgiler->BOLUM_ADI,
                    'kitap_yazar'       => $bilgiler->YAZAR_ADI,
                    'kitap_yazar_yok_id'=> $bilgiler->YAZAR_ID,
                    'kitap_editor'      => $bilgiler->EDITOR_ADI,
                    'kitap_ulke'        => $bilgiler->ULKE_ADI,
                    'kitap_yil'         => $bilgiler->YIL,
                    'kitap_isbn'        => $bilgiler->ISBN,
                    'kitap_yayin_dili'  => $bilgiler->YAYIN_DILI_ADI,
                    'kitap_alan_bilgisi'=> $bilgiler->ALAN_BILGISI,
                    'kitap_guncelleme'  => $bilgiler->GUNCELLEME_TARIHI,
                    'kitap_yayinevi'  => $bilgiler->YAYIN_EVI,
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirIdariGorevler($tc)
    {
        $liste   = $this->servis->__soapCall("getirIdariGorevListesi",$this->parametre($tc));
        $liste   = is_array($liste->idariGorevListesi) ? $liste->idariGorevListesi : array($liste->idariGorevListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            $veriler[] = array(
                'idari_gorev_id'        => $bilgiler->IDGOR_ID,
                'idari_gorev_ad'        => $bilgiler->GOREV_ADI,
                'idari_gorev_kurulus'   => $bilgiler->UNV_BIRIM_ADI,
                'idari_gorev_birim'     => $bilgiler->FAKULTEMYOENST,
                'idari_gorev_ulke'      => $bilgiler->ULKE_ADI,
                'idari_gorev_bolum'     => $bilgiler->BOLUM,
                'idari_gorev_abd'       => $bilgiler->ABD,
                'idari_gorev_btarih'    => $bilgiler->BAS_TAR,
                'idari_gorev_starih'    => $bilgiler->BIT_TAR
            );
        endforeach;

        return $veriler;
    }

    function getirEditorluk($tc)
    {
        $liste   = $this->servis->__soapCall("getEditorlukBilgisiV1",$this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->editorlukListe) ? $liste->editorlukListe : array($liste->editorlukListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if ( (int) $bilgiler->AKTIF_PASIF == 1 ) :
                $veriler[] = array(
                    'editorluk_id'        => isset($bilgiler->YAYIN_ID) ? $bilgiler->YAYIN_ID : null,
                    'editorluk_kapsam'    => isset($bilgiler->KAPSAM_AD) ? $bilgiler->KAPSAM_AD : null,
                    'editorluk_tur'       => isset($bilgiler->EDITORLUK_TUR_AD) ? $bilgiler->EDITORLUK_TUR_AD : null,
                    'editorluk_gorev'     => isset($bilgiler->EDITOR_GOREV_AD) ? $bilgiler->EDITOR_GOREV_AD : null,
                    'editorluk_eser'      => isset($bilgiler->YAYIN_ADI) ? $bilgiler->YAYIN_ADI : null,
                    'editorluk_yazar_id'  => isset($bilgiler->YAZAR_ID) ? $bilgiler->YAZAR_ID : null,
                    'editorluk_yazar'     => isset($bilgiler->YAZAR_ADI) ? $bilgiler->YAZAR_ADI : null,
                    'editorluk_ulke'      => isset($bilgiler->ULKE_ADI) ? $bilgiler->ULKE_ADI : null,
                    'editorluk_sehir'     => isset($bilgiler->SEHIR) ? $bilgiler->SEHIR : null,
                    'editorluk_yayinev'   => isset($bilgiler->YAYIN_EVI) ? $bilgiler->YAYIN_EVI : null,
                    'editorluk_dil'       => isset($bilgiler->YAYIN_DILI_ADI) ? $bilgiler->YAYIN_DILI_ADI : null,
                    'editorluk_yil'       => isset($bilgiler->YIL) ? $bilgiler->YIL : null,
                    'editorluk_endeks'    => isset($bilgiler->ENDEKS) ? $bilgiler->ENDEKS : null,
                    'editorluk_bas_tarihi'=> isset($bilgiler->BAS_TARIH) ? $bilgiler->BAS_TARIH : null,
                    'editorluk_bit_tarihi'=> isset($bilgiler->BIT_TARIH) ? $bilgiler->BIT_TARIH : null,
                    'editorluk_isbn'      => isset($bilgiler->ISBN) ? $bilgiler->ISBN : null,
                    'editorluk_erisim_tur'=> isset($bilgiler->ERISIM_TURU_AD) ? $bilgiler->ERISIM_TURU_AD : null,
                    'editorluk_alan'      => isset($bilgiler->ALAN_BILGISI) ? $bilgiler->ALAN_BILGISI : null,
                    'editorluk_puan'      => isset($bilgiler->TESV_PUAN) ? $bilgiler->TESV_PUAN : null,
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirDersler($tc)
    {
        $liste   = $this->servis->__soapCall("getirDersListesi",$this->parametre($tc));
        $liste   = is_array($liste->dersListesi) ? $liste->dersListesi : array($liste->dersListesi);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if ( (int) $bilgiler->AKTIF_PASIF == 1 ) :
                $veriler[] = array(
                    'ders_id'     => $bilgiler->DERS_ID,
                    'ders_ad'     => $bilgiler->DERS_ADI,
                    'ders_seviye' => $bilgiler->OGRENIM_ADI,
                    'ders_yil'    => $bilgiler->AKADEMIK_YIL,
                    'ders_dil'    => $bilgiler->DIL_ADI,
                    'ders_saat'   => $bilgiler->DERS_SAATI
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirBildiriler($tc)
    {
        $liste   = $this->servis->__soapCall("getBildiriBilgisiV1",$this->parametre($tc));
        $liste   = is_array($liste->bildiriListe) ? $liste->bildiriListe : array($liste->bildiriListe);
        $veriler = array();

        foreach ($liste as $key => $bilgiler):
            if ( (int) $bilgiler->AKTIF_PASIF == 1 ):
                try {
                    $veriler[] = @$this->getirBildiriDetay($tc, $bilgiler->YAYIN_ID);
                }catch (Exception $e){

                }
            endif;
        endforeach;

        return $veriler;
    }

    function getirBildiriDetay($tc, $eserId)
    {
        $liste   = $this->servis->__soapCall("getBildiriBilgisiDetayV1",$this->parametreDetay($tc, $eserId));
        $liste   = is_array($liste->bildiriListe) ? $liste->bildiriListe : array($liste->bildiriListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if ( (int) $bilgiler->AKTIF_PASIF == 1 ) :
                $veriler = array(
                    'bildiri_yayin_id'   => $bilgiler->YAYIN_ID,
                    'bildiri_kapsam'     => $bilgiler->KAPSAM_AD,
                    'bildiri_tur'        => $bilgiler->BILDIRI_TUR,
                    'bildiri_ad'         => $bilgiler->BILDIRI_ADI,
                    'bildiri_yazar'      => $bilgiler->YAZAR_ADI,
                    'bildiri_ulke'       => $bilgiler->ULKE_ADI,
                    'bildiri_etkinlik'   => $bilgiler->ETKINLIK_ADI,
                    'bildiri_dil'        => $bilgiler->YAYIN_DILI_ADI,
                    'bildiri_alan'       => $bilgiler->ALAN_BILGISI,
                    'bildiri_sunum_turu' => $bilgiler->BILDIRI_SUNUM_TURU_AD,
                    'bildiri_yazar_id'   => $bilgiler->YAZAR_ID,
                    'bildiri_basim_tarihi'=> isset($bilgiler->BASIM_TARIHI) ? $bilgiler->BASIM_TARIHI : null,
                    'bildiri_basim_turu' => isset($bilgiler->BASIM_TURU_AD) ? $bilgiler->BASIM_TURU_AD : null,
                    'bildiri_link'       => isset($bilgiler->ERISIM_LINKI) ? $bilgiler->ERISIM_LINKI : null,
                    'bildiri_puan'       => isset($bilgiler->TESV_PUAN) ? $bilgiler->TESV_PUAN : null,
                );
            endif;
        endforeach;

        return $veriler;
    }

    function getirArastirmaSertifikalar($tc)
    {
        $liste   = $this->servis->__soapCall("getArastirmaSertifkaBilgisiV1", $this->parametre($tc));
//        return $liste;
        $liste   = is_array($liste->arastirmaListe) ? $liste->arastirmaListe : array($liste->arastirmaListe);
        $veriler = array();

        foreach ($liste as $bilgiler):
            if ( (int) $bilgiler->AKTIF_PASIF == 1 ) :
                $veriler[] = array(
                    'sertifika_id'        => $bilgiler->S_ID,
                    'sertifika_tur'       => $bilgiler->TUR_ADI,
                    'sertifika_ad'        => $bilgiler->ADI,
                    'sertifika_detay'     => $bilgiler->ICERIK,
                    'sertifika_yer'     => $bilgiler->YER,
                    'sertifika_kapsam'    => $bilgiler->KAPSAM_AD,
                    'sertifika_btarih'    => $bilgiler->BASTAR,
                    'sertifika_starih'    => $bilgiler->BITTAR,
                    'sertifika_unvan'     => $bilgiler->UNVAN_AD,
                    'sertifika_kurum'     => $bilgiler->KURUM_AD,
                    'sertifika_kisi_say'  => $bilgiler->KISI_SAYISI,
                    'sertifika_ulke_sehir'=> $bilgiler->ULKE_SEHIR,
                );
            endif;
        endforeach;

        return $veriler;
    }

}

if ( isset( $_GET['islem'] ) && method_exists( "yoksisProfilBilgi", $_GET['islem'] ) ) :

    //ePortal nesnesi olusturuluyor
    $yoksisProfilBilgi = new yoksisProfilBilgi();

    //metod cagriliyor
    $cevap = call_user_func( array( $yoksisProfilBilgi, $_GET['islem'] ) );

    echo json_encode($cevap);
endif;
?>
