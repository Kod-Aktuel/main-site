<?php
	echo !defined("GUVENLIK") ? die("ERİŞİM ENGELLENDİ !") : null;

	function getApplicationRelationRecordFromDB($tableName = '', $recordDBId, $categoryCode, $score, $inputCount){
		global $db;
		switch ($tableName) {

			case 'tAdminExperience':
				$queryRecord = $db->from('tAdminExperience')
					->where('adeId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['adeUniversityName'] . ' / ' . $queryRecord['adeJobName'] . ' / ' . $queryRecord['adeStartYear'] . '-' . $queryRecord['adeEndYear'],
					'score' => $score,
				);
				break;

			case 'tArticles':
				$queryRecord = $db->from('tArticles')
					->where('aId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['aName'] . ' / ' . $queryRecord['aJournal'] . ' / ' . $queryRecord['aDate'],
					'score' => $score,
				);
				break;

			case 'tArtisticActivity':
				$queryRecord = $db->from('tArtisticActivity')
					->where('aaId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['aaUniversityName'] . ' / ' . $queryRecord['aaActivityName'] . ' / ' . $queryRecord['aaActivityStartDate'] . '-' . $queryRecord['aaActivityEndDate'],
					'score' => $score,
				);
				break;

			case 'tAward':
				$queryRecord = $db->from('tAward')
					->where('aId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['aNameOfOrganization'] . ' / ' . $queryRecord['aType'] . ' / ' . $queryRecord['aName'] . ' / ' . $queryRecord['aYear'],
					'score' => $score,
				);
				break;

			case 'tBooks':
				$queryRecord = $db->from('tBooks')
					->where('bId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['bType'] . ' / ' . $queryRecord['bName'] . '(ISBN: ' . $queryRecord['bISBN'] . ') / ' . $queryRecord['bContributionLevel'] . ' / ' . $queryRecord['bSectionName'] . ' / ' . $queryRecord['bYear'],
					'score' => $score,
				);
				break;

			case 'tCourses':
				$queryRecord = $db->from('tCourses')
					->where('cId', $recordDBId)
					->first();

				if($queryRecord['cCredit'])
					$creditInfo = $queryRecord['cCredit'] . ' kredi';
				else
					$creditInfo = ' (Dersin kredi bilgisi girilmemiş!) ';

				$recordInfo = array(
					'content' => $queryRecord['cAcademicYear'] . ' / ' . $queryRecord['cName'] . ' / ' . $queryRecord['cLevel'] . ' / ' . $creditInfo,
					'score' => $score * $queryRecord['cWeekTime'],
				);
				break;

			case 'tDesign':
				$queryRecord = $db->from('tDesign')
					->where('dId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['dType'] . ' / ' . $queryRecord['dName'] . ' / ' . $queryRecord['dStartDate'] . '-' . $queryRecord['dEndDate'],
					'score' => $score,
				);
				break;

			case 'tEditorships':
				$queryRecord = $db->from('tEditorships')
					->where('eId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['eType'] . ' / ' . $queryRecord['eMission'] . ' / ' . $queryRecord['ePublishName'] . ' / ' . $queryRecord['eYear'],
					'score' => $score,
				);
				break;

			case 'tManagedThesis':
				$queryRecord = $db->from('tManagedThesis')
					->where('mtId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['mtType'] . ' / ' . $queryRecord['mtThesisYear'] . ' / ' . $queryRecord['mtAuthor'] . ' / ' . $queryRecord['mtStatus'] . ' / ' . $queryRecord['mtUniversity'] . '-' . $queryRecord['mtInstitute'] . '-' . $queryRecord['mtABD'],
					'score' => $score,
				);
				break;

			case 'tMembership':
				$queryRecord = $db->from('tMembership')
					->where('mId', $recordDBId)
					->first();

				//üyelik halen devam ediyorsa mEndYear sütunu boş gelir. Ozaman bitiş yılını şu an bulunduğumuz yıl olarak alır, ona göre puan hesabı yaparız.
				$endYear = $queryRecord['mEndYear'] ? $queryRecord['mEndYear'] : date('Y');

				//Bu 4 kategoride puan hesabı, üye olunan her yıl için alındığından böyle bir if yapısı konuldu.
				if ($categoryCode == '02.03.01' || $categoryCode == '02.03.02' || $categoryCode == '02.04.01' || $categoryCode == '02.04.02')
					$score2 = $score * ($endYear - $queryRecord['mStartYear']);
				else
					$score2 = $score;

				$recordInfo = array(
					'content' => $queryRecord['mInstutionType'] . ' / ' . $queryRecord['mInstutionName'] . ' / ' . $queryRecord['mMembershipStatus'] . ' / ' . $queryRecord['mStartYear'] . '-' . $queryRecord['mEndYear'],
					'score' => $score2,
				);
				break;

			case 'tNonAcademicExperience':
				$queryRecord = $db->from('tNonAcademicExperience')
					->where('naeId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['naeCompanyName'] . ' / ' . $queryRecord['naeMission'] . ' / ' . $queryRecord['naeStartYear'] . '-' . $queryRecord['naeEndYear'],
					'score' => $score,
				);
				break;

			case 'tPatent':
				$queryRecord = $db->from('tPatent')
					->where('pId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['pApplicationType'] . ' / ' . $queryRecord['pTitle'] . ' / ' . $queryRecord['pPatentCategory'] . ' / ' . $queryRecord['pYear'],
					'score' => $score,
				);
				break;

			case 'tProceedings':
				$queryRecord = $db->from('tProceedings')
					->where('pId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['pType'] . ' / ' . $queryRecord['pName'] . ' / ' . $queryRecord['pLang'] . ' / ' . $queryRecord['pActivity'] . ' / ' . $queryRecord['pPresentType'] . ' / ' . $queryRecord['pIssueDate'],
					'score' => $score,
				);
				break;

			case 'tProjects':
				$queryRecord = $db->from('tProjects')
					->where('pId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['pType'] . ' / ' . $queryRecord['pUserRole'] . ' / ' . $queryRecord['pScope'] . ' / ' . $queryRecord['pName'] . ' (' . pStatus . ')' . ' / ' . $queryRecord['pStartDate'] . '-' . $queryRecord['pEndDate'],
					'score' => $score,
				);
				break;

			case 'tRefereeings':
				$queryRecord = $db->from('tRefereeings')
					->where('rId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['rScope'] . ' / ' . $queryRecord['rType'] . ' / ' . $queryRecord['rIndex'] . ' / ' . $queryRecord['rPublishPlace'],
					'score' => $score,
				);
				break;

			case 'tResearhAndCertificate':
				$queryRecord = $db->from('tResearhAndCertificate')
					->where('rcId', $recordDBId)
					->first();

				$recordInfo = array(
					'content' => $queryRecord['rcType'] . ' / ' . $queryRecord['rcName'] . ' / ' . $queryRecord['rcScope'] . ' / ' . $queryRecord['rcPlace'] . ' / ' . $queryRecord['rcStartDate'] . '-' . $queryRecord['rcEndDate'],
					'score' => $score,
				);
				break;

			case 'tUserLanguageScores':
				$queryRecord = $db->from('tUserLanguageScores')
					->where('usId', $recordDBId)
					->first();

				if($queryRecord['usSource'] == 'manual'){
					if($queryRecord['usExamFile'])
						$examFile = ' / <a class="btn btn-xs btn-round btn-info" href="' . URL . '/files/examFiles/' . $queryRecord['usExamFile'] . '" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';
					else
						$examFile = ' / <i class="fa fa-exclamation-circle" style="font-size: 18pt; color:orange;" data-toggle="tooltip" data-placement="top" title="Manuel eklenilen sınav puanları için kanıtlayıcı belge yüklenmeli!"></i>';
				}else{
					$examFile = '';
				}

				$recordInfo = array(
					'content' => $queryRecord['usExamName'] . ' / ' . $queryRecord['usExamDate'] . ' / ' . $queryRecord['usExamScore'] . $examFile,
					'score' => $score,
				);
				break;

			case '':
				if($categoryCode == '02.14.01'){
					$button = '<a class="btn btn-xs btn-round btn-info" href="' . URL . '/files/criteriaFile/' . $recordDBId . '" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';

					$recordInfo = array(
						'content' => 'Girilen toplam '. $inputCount .' atıf - İlişkili kaydın dosyası : ' . $button,
						'score' => $score * $inputCount,
					);
				}elseif($categoryCode == '02.14.02'){
					$button = '<a class="btn btn-xs btn-round btn-info" href="' . URL . '/files/criteriaFile/' . $recordDBId . '" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';

					$recordInfo = array(
						'content' => 'Girilen H-Index Değeri : '. $inputCount .' - İlişkili kaydın dosyası : ' . $button,
						'score' => $score * $inputCount,
					);
				}else{
					$button = '<a class="btn btn-xs btn-round btn-info" href="' . URL . '/files/criteriaFile/' . $recordDBId . '" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';

					$recordInfo = array(
						'content' => 'Kanıtlayıcı dosya yüklenmiş içerik. ' . $button,
						'score' => $score,
					);
				}
				break;
		}

		return $recordInfo;
	}

	function getCriteriaAllCodes($criteriaCategoryCode){
		global $db;

		$criteriaCodes = explode('.',$criteriaCategoryCode);
		$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCodes[0])->first();
		$criteriaCodeArr[] = array(
			'code' => $criteriaCodesQuery['acCategoryCode'],
			'name' => $criteriaCodesQuery['acCriteriaName'],
			'type' => $criteriaCodesQuery['acType'],
		);
		$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCodes[0].'.'.$criteriaCodes[1])->first();
		$criteriaCodeArr[] = array(
			'code' => $criteriaCodesQuery['acCategoryCode'],
			'name' => $criteriaCodesQuery['acCriteriaName'],
			'type' => $criteriaCodesQuery['acType'],
		);
		if(count($criteriaCodes) == 3){
			$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCodes[0].'.'.$criteriaCodes[1].'.'.$criteriaCodes[2])->first();
			$criteriaCodeArr[] = array(
				'code' => $criteriaCodesQuery['acCategoryCode'],
				'name' => $criteriaCodesQuery['acCriteriaName'],
				'type' => $criteriaCodesQuery['acType'],
			);
		}else{
			$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCodes[0].'.'.$criteriaCodes[1].'.'.$criteriaCodes[2])->first();
			$criteriaCodeArr[] = array(
				'code' => $criteriaCodesQuery['acCategoryCode'],
				'name' => $criteriaCodesQuery['acCriteriaName'],
				'type' => $criteriaCodesQuery['acType'],
			);
			$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCodes[0].'.'.$criteriaCodes[1].'.'.$criteriaCodes[2].'.'.$criteriaCodes[3])->first();
			$criteriaCodeArr[] = array(
				'code' => $criteriaCodesQuery['acCategoryCode'],
				'name' => $criteriaCodesQuery['acCriteriaName'],
				'type' => $criteriaCodesQuery['acType'],
			);
		}
		return $criteriaCodeArr;
	}

	function getCriteriaAllCodes1($criteriaCategoryCode){
		global $db;


		$criteriaCodesQuery = $db->from('tApplicationCriteria')->where('acCategoryCode',$criteriaCategoryCode)->first();
		$criteriaCodeArr[] = array(
			'code' => $criteriaCodesQuery['acCategoryCode'],
			'name' => $criteriaCodesQuery['acCriteriaName'],
			'type' => $criteriaCodesQuery['acType'],
		);

		return $criteriaCodeArr;
	}

	function getMountCountBetweenTwoDates($startDate, $endDate){
		// startDate ve endDate format -> GG-AA-YYYY

		$ts1 = strtotime($startDate);
		$ts2 = strtotime($endDate);

		$year1 = date('Y', $ts1);
		$year2 = date('Y', $ts2);

		$month1 = date('m', $ts1);
		$month2 = date('m', $ts2);

		$diff = (($year2 - $year1) * 12) + ($month2 - $month1);
		return $diff;
	}

	function getCritriaRecords($criteria)
	{
		global $db;
		switch ($criteria){
			case 'tAdminExperience':
				$queryRecord = $db->from('tAdminExperience')
					->where('adeId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['adeUniversityName'].' / '.$queryRecord['adeJobName'].' / '.$queryRecord['adeStartYear'].'-'.$queryRecord['adeEndYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tArticles':
				$queryRecord = $db->from('tArticles')
					->where('aId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['aName'].' / '.$queryRecord['aJournal'].' / '.$queryRecord['aDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tArtisticActivity':
				$queryRecord = $db->from('tArtisticActivity')
					->where('aaId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['aaUniversityName'].' / '.$queryRecord['aaActivityName'].' / '.$queryRecord['aaActivityStartDate'].'-'.$queryRecord['aaActivityEndDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tAward':
				$queryRecord = $db->from('tAward')
					->where('aId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['aNameOfOrganization'].' / '.$queryRecord['aType'].' / '.$queryRecord['aName'].' / '.$queryRecord['aYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tBooks':
				$queryRecord = $db->from('tBooks')
					->where('bId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['bType'].' / '.$queryRecord['bName'].'(ISBN: '.$queryRecord['bISBN'].') / '.$queryRecord['bContributionLevel'].' / '.$queryRecord['bSectionName'].' / '.$queryRecord['bYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tCourses':
				$queryRecord = $db->from('tCourses')
					->where('cId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['cAcademicYear'].' / '.$queryRecord['cName'].' / '.$queryRecord['cLevel'].' / '.$queryRecord['cWeekTime'].' kredi',
					'score' => $criteria['acCriteriaScore']*$queryRecord['cWeekTime'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tDesign':
				$queryRecord = $db->from('tDesign')
					->where('dId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['dType'].' / '.$queryRecord['dName'].' / '.$queryRecord['dStartDate'].'-'.$queryRecord['dEndDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tEditorships':
				$queryRecord = $db->from('tEditorships')
					->where('eId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['eType'].' / '.$queryRecord['eMission'].' / '.$queryRecord['ePublishName'].' / '.$queryRecord['eYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tManagedThesis':
				$queryRecord = $db->from('tManagedThesis')
					->where('mtId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['mtType'].' / '.$queryRecord['mtThesisYear'].' / '.$queryRecord['mtStatus'].' / '.$queryRecord['mtUniversity'].'-'.$queryRecord['mtInstitute'].'-'.$queryRecord['mtABD'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tMembership':
				$queryRecord = $db->from('tMembership')
					->where('mId',$criteria['uaiRelationRecordId'])
					->first();

				//üyelik halen devam ediyorsa mEndYear sütunu boş gelir. Ozaman bitiş yılını şu an bulunduğumuz yıl olarak alır, ona göre puan hesabı yaparız.
				$endYear = $queryRecord['mEndYear'] ? $queryRecord['mEndYear'] : date('Y');

				//Bu 4 kategoride puan hesabı, üye olunan her yıl için alındığından böyle bir if yapısı konuldu.
				if($criteria['acCategoryCode'] == '02.03.01' || $criteria['acCategoryCode'] == '02.03.02' || $criteria['acCategoryCode'] == '02.04.01' || $criteria['acCategoryCode'] == '02.04.02')
					$score = $criteria['acCriteriaScore']*($queryRecord['mEndYear']-$queryRecord['mStartYear']);
				else
					$score = $criteria['acCriteriaScore'];

				$recordInfo[] = array(
					'content' => $queryRecord['mInstutionType'].' / '.$queryRecord['mInstutionName'].' / '.$queryRecord['mMembershipStatus'].' / '.$queryRecord['mStartYear'].'-'.$queryRecord['mEndYear'],
					'score' => $score,
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tNonAcademicExperience':
				$queryRecord = $db->from('tNonAcademicExperience')
					->where('naeId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['naeCompanyName'].' / '.$queryRecord['naeMission'].' / '.$queryRecord['naeStartYear'].'-'.$queryRecord['naeEndYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tPatent':
				$queryRecord = $db->from('tPatent')
					->where('pId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['pApplicationType'].' / '.$queryRecord['pTitle'].' / '.$queryRecord['pPatentCategory'].' / '.$queryRecord['pYear'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tProceedings':
				$queryRecord = $db->from('tProceedings')
					->where('pId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['pType'].' / '.$queryRecord['pName'].' / '.$queryRecord['pLang'].' / '.$queryRecord['pActivity'].' / '.$queryRecord['pPresentType'].' / '.$queryRecord['pIssueDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tProjects':
				$queryRecord = $db->from('tProjects')
					->where('pId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['pType'].' / '.$queryRecord['pUserRole'].' / '.$queryRecord['pScope'].' / '.$queryRecord['pName'].' ('.pStatus.')'.' / '.$queryRecord['pStartDate'].'-'.$queryRecord['pEndDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tRefereeings':
				$queryRecord = $db->from('tRefereeings')
					->where('rId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['rScope'].' / '.$queryRecord['rType'].' / '.$queryRecord['rIndex'].' / '.$queryRecord['rPublishPlace'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;

			case 'tResearhAndCertificate':
				$queryRecord = $db->from('tResearhAndCertificate')
					->where('rcId',$criteria['uaiRelationRecordId'])
					->first();

				$recordInfo[] = array(
					'content' => $queryRecord['rcType'].' / '.$queryRecord['rcName'].' / '.$queryRecord['rcScope'].' / '.$queryRecord['rcPlace'].' / '.$queryRecord['rcStartDate'].'-'.$queryRecord['rcEndDate'],
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;
			/*
        case '':
            $queryRecord = $db->from('')
                ->where('Id',$criteria['uaiRelationRecordId'])
                ->first();

            $recordInfo[] = array(
                'content' => $queryRecord[''].' / '.$queryRecord[''].' / '.$queryRecord[''].' / '.$queryRecord[''],
                'score' => $criteria['acCriteriaScore'],
                'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
            );
            break;
            */

			case '':
				$button = '<a class="btn btn-xs btn-round btn-info" href="'.URL.'/files/criteriaFile/'.$criteria['uaiRelationFile'].'" target="_blank"><i class="fa fa-search"></i> Görüntüle</a>';

				$recordInfo[] = array(
					'content' => 'Kanıtlayıcı dosya yüklenmiş içerik. '.$button,
					'score' => $criteria['acCriteriaScore'],
					'criteriaInfo' => getCriteriaAllCodes($criteria['acCategoryCode']),
					'applicationItemId' => $criteria['uaiId'],
				);
				break;
		}
		return $recordInfo;
	}

	function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds'){
		$sets = array();
		if(strpos($available_sets, 'l') !== false)
			$sets[] = 'abcdefghjkmnpqrstuvwxyz';
		if(strpos($available_sets, 'u') !== false)
			$sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
		if(strpos($available_sets, 'd') !== false)
			$sets[] = '23456789';
		if(strpos($available_sets, 's') !== false)
			$sets[] = '!@#$%&*?';

		$all = '';
		$password = '';
		foreach($sets as $set)
		{
			$password .= $set[array_rand(str_split($set))];
			$all .= $set;
		}

		$all = str_split($all);
		for($i = 0; $i < $length - count($sets); $i++)
			$password .= $all[array_rand($all)];

		$password = str_shuffle($password);

		if(!$add_dashes)
			return $password;

		$dash_len = floor(sqrt($length));
		$dash_str = '';
		while(strlen($password) > $dash_len)
		{
			$dash_str .= substr($password, 0, $dash_len) . '-';
			$password = substr($password, $dash_len);
		}
		$dash_str .= $password;
		return $dash_str;
	}

	function encrypt ($data){
//		return CRYPTO_METHOD;
//		return $data;
		$ivlen = openssl_cipher_iv_length(CRYPTO_METHOD);
		$iv = openssl_random_pseudo_bytes($ivlen);
		$iv = '123';
//		return openssl_encrypt($data, CRYPTO_METHOD, CRYPTO_KEY);
		return openssl_encrypt($data, CRYPTO_METHOD, CRYPTO_KEY,$options=0,$iv);

	}

	function decrypt ($data){
		$ivlen = openssl_cipher_iv_length(CRYPTO_METHOD);
		$iv = openssl_random_pseudo_bytes($ivlen);
		$iv = '123';

//		return openssl_decrypt($data, CRYPTO_METHOD, CRYPTO_KEY);
		return openssl_decrypt($data, CRYPTO_METHOD, CRYPTO_KEY,$options=0,$iv);
	}

	function tcDogrula($tc){
		if(strlen($tc) != 11){
			return "TC Kimlik numarası 11 haneli olmalı!";
		}else{
			$arrTC = str_split($tc);
			$arrTC2 = str_split($tc);
			$sum1 = $arrTC[0]+$arrTC[2]+$arrTC[4]+$arrTC[6]+$arrTC[8];
			$sum2 = $arrTC[1]+$arrTC[3]+$arrTC[5]+$arrTC[7];
			$sonuc1 = ($sum1 * 7) + ($sum2 * 9);
			array_pop($arrTC);
			$sonuc2 = array_sum($arrTC);

			if(substr($sonuc1,-1) == $arrTC[9] && substr($sonuc2,-1) == $arrTC2[10]){
				return 'basarili';
			}else{
				return "TC Kimlik numarası geçerli değil!";
			}
		}
	}

	function uploadFileToPath($path, $uploadedFile){
		$tmp_name = $uploadedFile["tmp_name"];

		$file = $uploadedFile["name"];
		$fileExtension = end((explode(".",$file)));

		// $dosya_adi = explode(".",$dosya)[0];
		$fileName = md5(uniqid());
		$fileName .= ".".$fileExtension;

		if(move_uploaded_file($tmp_name, $path.$fileName)){
			// $_SESSION["kimysalaMsds"] = $dosya_adi;
			return $fileName;
		}else{
			return null;
		}
	}

	function passwordControl($pwd){

		if (strlen($pwd) < 8) {
	      $errors[] = "Şifreniz en az 8 karakterli olmalı";
	  }

	  if (!preg_match("#[0-9]+#", $pwd)) {
	      $errors[] = "Şifreniz en az 1 rakam içermeli";
	  }

	  if (!preg_match("#[a-zA-Z]+#", $pwd)) {
	      $errors[] = "Şifreniz en az 1 harf içermeli";
	  }

    return $errors;
	}

	function createPassword($length = 9, $add_dashes = false, $available_sets = 'luds'){
		$sets = array();
		if(strpos($available_sets, 'l') !== false)
			$sets[] = 'abcdefghjkmnpqrstuvwxyz';
		if(strpos($available_sets, 'u') !== false)
			$sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
		if(strpos($available_sets, 'd') !== false)
			$sets[] = '23456789';
		if(strpos($available_sets, 's') !== false)
			$sets[] = '!@#$%&*?';

		$all = '';
		$password = '';
		foreach($sets as $set)
		{
			$password .= $set[array_rand(str_split($set))];
			$all .= $set;
		}

		$all = str_split($all);
		for($i = 0; $i < $length - count($sets); $i++)
			$password .= $all[array_rand($all)];

		$password = str_shuffle($password);

		if(!$add_dashes)
			return $password;

		$dash_len = floor(sqrt($length));
		$dash_str = '';
		while(strlen($password) > $dash_len)
		{
			$dash_str .= substr($password, 0, $dash_len) . '-';
			$password = substr($password, $dash_len);
		}
		$dash_str .= $password;
		return $dash_str;
	}

	function personelGirisYap($mail, $sifre){
		global $db;
		$return = array();

		$query = $db->prepare("select * from tKullanici where kMail = :kMail and kSifre = :kSifre");
		$query->execute(array(
		     "kMail" => $mail,
		     "kSifre" => md5($sifre)
		));

		if($query->rowCount()){
			$row = $query->fetch();

      $session = array(
        "login" => true,
        "kId" => $row["kId"],
        "kAdi" => $row["kAdi"],
        "kSoyadi" => $row["kSoyadi"],
        "kUnvan" => $row["kUnvan"],
        "kYetki" => $row["kYetki"]
      );

      $return["tip"] = "success";
			$return['session'] = $session;
		}else{
		  $return["tip"] = "error";
		  $return["bilgi"] = "Lütfen giriş bilgilerinizi kontrol edip tekrar deneyiniz";
		  $return["baslik"] = "Hatalı Bilgi Girişi";
		}

		return $return;
	}

	function sendEmail($adsoyad, $eposta, $konu, $mesaj){
		include 'class.phpmailer.php';
		$mail = new PHPMailer();
		$mail->IsSMTP();
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = 'tls';
		$mail->Host = EPOSTA_HOST; //Sunucumuzun mail host adresi
		$mail->Port = EPOSTA_PORT; //Sunucumuzun mail port numarası
		$mail->Username = EPOSTA_USERNAME; //Alinin gönderdiği mesajı alacağımız mail adresi
		$mail->Password = EPOSTA_PASS; //Alinin gönderdiği mesajı alacağımız mailin şifresi
		$mail->SetFrom(EPOSTA_USERNAME, EPOSTA_TITLE);
		$mail->AddAddress($eposta, $adsoyad);
		// $mail->SetFrom($eposta, $adsoyad);
		// $mail->AddAddress(EPOSTA, 'KodAktuel');
		$mail->CharSet = 'UTF-8';
		$mail->Subject = $konu;
		$content = $mesaj;
		$mail->MsgHTML($content);
		if($mail->Send()) {
			// e-posta başarılı ile gönderildi
			return true;
		} else {
			// bir sorun var, sorunu ekrana bastıralım
			return false;
		}
	}

	function tarihDonusturDBdenHTMLye($tarih){
		$tarih = explode(' ',$tarih)[0];
		return explode("-",$tarih)[2]."/".explode("-",$tarih)[1]."/".explode("-",$tarih)[0];
	}

	function tarihDonusturHTMLdenDBye($tarih){
		return explode("/",$tarih)[2]."-".explode("/",$tarih)[1]."-".explode("/",$tarih)[0];
		// return explode("/",$tarih)[2]."-".explode("/",$tarih)[1]."-".explode("/",$tarih)[0]." 00:00:00.000";
	}

	function klasor_listele($dizin){
		$dizinAc = opendir($dizin) or die ("Dizin Bulunamadı!");
		while($dosya = readdir($dizinAc)){
			if(is_dir($dizin."/".$dosya) && $dosya != '.' && $dosya != '..'){
				echo "<option ";
				echo $dosya == TEMA_DIR ? 'selected' : null;
				echo " value='{$dosya}'>{$dosya}</option>";
			}
		}
	}

	function p($par, $st = false){
		if($st){
			return htmlspecialchars(addslashes(trim($_POST[$par])));
		}else{
			return addslashes(trim($_POST[$par]));
		}
	}

	function g($par){
		return strip_tags(trim(addslashes($_GET[$par])));
	}

	function kisalt($par, $uzunluk = 50){
		if(strlen($par) > $uzunluk){
			$par = mb_substr($par, 0, $uzunluk, "UTF-8")."..";
		}
		return $par;
	}

	function go($par, $time = 0){
		if($time == 0){
			echo "<script> window.location.href='".$par."' </script>";
			//header("Location: $par");
		}else{
			//echo "yusuf";
			echo "<script> setTimeout(function(){window.location.href='".$par."'},".$time.") </script>";
			//header("Refresh: $time; url=$par");
		}
	}

	function session($par){
		if($_SESSION[$par]){
			return $_SESSION[$par];
		}else{
			return false;
		}
	}

	function cookie($par){
		if($_COOKIE[$par]){
			return $_COOKIE[$par];
		}else{
			return false;
		}
	}

	function createSession($par){
		foreach ($par as $anahtar => $deger) {
			$_SESSION[$anahtar] = $deger;
		}
	}

	function sef_link($url){
		$bul = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı', '+', '#');
		$yap = array('c', 's', 'g', 'u', 'i', 'o', 'c', 's', 'g', 'u', 'o', 'i', 'plus', 'sharp');
		$perma = strtolower(str_replace($bul, $yap, $url));
		$perma = preg_replace("@[^A-Za-z0-9\-_\.\+]@i", ' ', $perma);
		$perma = trim(preg_replace('/\s+/', ' ', $perma));
		$perma = str_replace(' ', '-', $perma);
		return $perma;
	}

	function turkceKarakter($url){
		$bul = array('Ç', 'Ş', 'Ğ', 'Ü', 'İ', 'Ö', 'ç', 'ş', 'ğ', 'ü', 'ö', 'ı');
		$yap = array('C', 'S', 'G', 'U', 'I', 'O', 'c', 's', 'g', 'u', 'o', 'i');
		$perma = str_replace($bul, $yap, $url);
		return $perma;
	}

	function ss($par){
		return stripslashes($par);
	}

	function timeConvert ( $zaman ){
	   $zaman =  strtotime($zaman);
	   $zaman_farki = time() - $zaman;
	   $saniye = $zaman_farki;
	   $dakika = round($zaman_farki/60);
	   $saat = round($zaman_farki/3600);
	   $gun = round($zaman_farki/86400);
	   $hafta = round($zaman_farki/604800);
	   $ay = round($zaman_farki/2419200);
	   $yil = round($zaman_farki/29030400);
	   if( $saniye < 60 ){
	      if ($saniye == 0){
	         return "az önce";
	      } else {
	         return $saniye .'sn';
	      }
	   } else if ( $dakika < 60 ){
	      return $dakika .'dk';
	   } else if ( $saat < 24 ){
	      return $saat.'sa';
	   } else if ( $gun < 7 ){
	      return $gun .'g';
	   } else if ( $hafta < 4 ){
	      return $hafta.'h';
	   } else if ( $ay < 12 ){
	      return $ay .'ay';
	   } else {
	      return $yil.'yıl';
	   }
	}

	function convertDate( $tarih ){
//		return explode("-",explode(" ",$tarih)[0])[2]."/".explode("-",explode(" ",$tarih)[0])[1]."/".explode("-",explode(" ",$tarih)[0])[0]." ".explode(":",explode(" ",$tarih)[1])[0].":".explode(":",explode(" ",$tarih)[1])[1];
		return explode('-',explode('T',$tarih)[0])[2].'-'.explode('-',explode('T',$tarih)[0])[1].'-'.explode('-',explode('T',$tarih)[0])[0];
	}

	function tarih_donustur2( $tarih ){

		$aylar = array(
			"01" => "Ocak",
			"02" => "Şubat",
			"03" => "Mart",
			"04" => "Nisan",
			"05" => "Mayıs",
			"06" => "Haziran",
			"07" => "Temmuz",
			"08" => "Ağustos",
			"09" => "Eylül",
			"10" => "Ekim",
			"11" => "Kasım",
			"12" => "Aralık"
		);

		$parcali = explode("-",$tarih);
		$gun = $parcali[1];
		$ay = $parcali[2];
		$yil = $parcali[0];

		return $gun." ".$aylar[$ay]." ".$yil;
	}

	function tarih_donustur3( $tarih ){

		$aylar = array(
			"01" => "Ocak",
			"02" => "Şubat",
			"03" => "Mart",
			"04" => "Nisan",
			"05" => "Mayıs",
			"06" => "Haziran",
			"07" => "Temmuz",
			"08" => "Ağustos",
			"09" => "Eylül",
			"10" => "Ekim",
			"11" => "Kasım",
			"12" => "Aralık"
		);

		$parcali = explode("-",$tarih);
		$gun = $parcali[2];
		$ay = $parcali[1];
		$yil = $parcali[0];

		return $gun." ".$aylar[$ay]." ".$yil;
	}

?>
