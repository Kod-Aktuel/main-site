<?php
	/* Saat ve tarih ayarlamaları için gerekli tanımlamalar */
	date_default_timezone_set('Europe/Istanbul');

	require_once "config.php";
	require_once "functions.php";
	require_once "scoreCalculation.php";
	require_once "lib/yoksis.php";
	require_once "lib/ubysService.php";
	require_once "lib/yoksisAkademik.php";
	require_once "lib/personelPuanBilgileri.php";

	function getPageTitle($link){
		switch ($link){
			case 'akademikBasvuru':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Akademik Başvuru';
				break;

			case 'akademikGorev':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Akademik Görevler';
				break;

			case 'ales':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - ALES Puanları';
				break;

			case 'arastirmaSertifika':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Araştırma & Sertifika';
				break;

			case 'basvuru':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Başvuru';
				break;

			case 'basvuruDetay':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Başvuru Detay';
				break;

			case 'basvurularim':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Başvurularım';
				break;

			case 'basvuruListe':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Başvuru Listesi';
				break;

			case 'bildiriler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Bildiriler';
				break;

			case 'deneme':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Deneme Sayfası';
				break;

			case 'dersler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Dersler';
				break;

			case 'editorluk':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Editörlük';
				break;

			case 'hakemHeyeti':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Hakem Heyeti';
				break;

			case 'hakemHeyetiOlusturma':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Hakem Heyeti Oluşturma';
				break;

			case 'hakemlikler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Hakemlikle';
				break;

			case 'idariGorev':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - İdari Görev';
				break;

			case 'kisiselBilgiler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Kişisel Bilgiler';
				break;

			case 'kitaplar':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Kitaplar';
				break;

			case 'kriterKomisyonu':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Kriter Komisyonu';
				break;

			case 'kriterKomisyonuOlusturma':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Kriter Komisyonu Oluşturma';
				break;

			case 'makaleler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Makaleler';
				break;

			case 'odul':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Ödüller';
				break;

			case 'ogrenimBilgisi':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Öğrenim Bilgisi';
				break;

			case 'ozgecmis':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Özgeçmiş';
				break;

			case 'patent':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Patent';
				break;

			case 'projeGorevleri':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Proje Görevleri';
				break;

			case 'sanatsalFaaliyet':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Sanatsal Faaliyet';
				break;

			case 'tasarim':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Tasarım';
				break;

			case 'universiteDisiDeneyim':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Üniversite Dışı Deneyim';
				break;

			case 'uyelik':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Üyelik';
				break;

			case 'yabanciDil':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Yabancı Dil';
				break;

			case 'yonetilenTezler':
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Yönetilen Tezler';
				break;

			default:
				$pageTitle = 'Atatürk Üniversitesi - Akademik Performans & Atama Sistemi - Ana Sayfa';
				break;
		}

		return $pageTitle;
	}

	function sideMenu($activePageUrl){
		global $db;

		/*
		$control = $db->from('tModules m')
					  ->select('m.mId as parentModuleId, m.mName as parentModuleName, mm.mId as moduleId, mm.mName as moduleName')
					  ->leftJoin('tModules mm','mm.mParentMenuId = m.mId')
					  ->where('mm.mLink',$activePageUrl)
					  ->first();
		*/

		$query = $db->from('tModules m')
					->select('m.mId as parentMenuId, m.mName as parentMenuName, m.mLink as parentMenuLink, m.mIcon as parentMenuIcon, mm.mId as menuId, mm.mName as menuName, mm.mLink as menuLink, mm.mIcon as menuIcon')
					->leftJoin('tModules mm','mm.mParentMenuId = m.mId')
					->join('tGroupModule gm','gm.gmModuleId = m.mId')
					->join('tGroupUser gu','gu.guGroupId = gm.gmGroupId')
					->where('gu.guUserId',$_SESSION['uId'])
					->where('m.mStatus',1)
					->orderBy('m.mOrder')
					->all();

		/*
		$query = $db->prepare('select m.mId as ustMenuId, m.mAdi as ustMenuAdi,  m.mLink as ustMenuLink, m.mMenuIkon as ustMenuIkon,
								mm.mId as menuId, mm.mAdi as menuAdi, mm.mLink as menuLink, mm.mMenuIkon as menuIkon
								from tModuller m
								inner join tModuller mm on mm.mUstMenuId = m.mId
								inner join tGrupModul gm on gm.gmModulId = mm.mId
								inner join tGrupKullanici gk on gk.gkGrupId = gm.gmGrupId
								where gk.gkKulId = :kulId and m.mAktif = 1 and mm.mAktif = 1
								order by m.mSira, mm.mSira, concat(m.mId + if(mm.mUstMenuId, mm.mUstMenuId , 0), mm.mId)');
		*/

		/*
		$queryControl = $db->prepare('select m.mId as ustMenuId, m.mAdi as ustMenuAdi, mm.mId as menuId, mm.mAdi as menuAdi 
												from tModuller m
												inner join tModuller mm on mm.mUstMenuId = m.mId
												where mm.mLink = :sayfaLink');
		$queryControl->execute(array(
			'sayfaLink' => $acikOlanSayfaLink
		));
		$rowControl = $queryControl->fetch();
		*/

		var_dump($query);
	}
?>
