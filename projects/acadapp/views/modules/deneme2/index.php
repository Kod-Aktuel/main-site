<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Yayınlar</h1>
    </div>
    <div class="page-content">
        <?php

        //        function olusturBelge
        //        (
        //            $belge_tur,
        //            $user_id,
        //        )
        //        {
        //
        //            $parametre =
        //                array
        //                (
        //                    "jsonAuthentication" =>
        //                        array
        //                        (
        //                            "Password"      => '54ab2524',
        //                            "Username"      => 'portaluser'
        //                        ),
        //                );
        //
        //            return
        //                $this->servis->AddRecordFromOutside($parametre);
        //
        //        }
        function ygg($mail)
        {
            $username  = "portaluser";
            $password  = "54ab2524";
            $wsdl      = 'http://172.16.6.60:92/JsonServices/HRM.svc?wsdl';
            $servis = new SoapClient($wsdl, array());
            $parametre =
                array
                (
                    "jsonAuthentication" =>
                        array
                        (
                            "Username"      => $username,
                            "Password"      => $password,
                        ),
                    "mail" => $mail
                );

            // try {
            // echo "<pre>";
            // $veriler=json_decode($servis->SearchPersonsPositionsV2($parametre)->SearchPersonsPositionsV2Result);
            $veriler=json_decode($servis->PersonelBilgisiGetirV2($parametre)->PersonelBilgisiGetirV2Result);
            // foreach ($veriler as $key) {
            //   for ($i=0; $i <count($key) ; $i++) {
            //     if($key[$i]->PositionName!="")
            //     $Positondurumlar[] =array($key[$i]->PersonPositionId,$key[$i]->PositionName);
            //   }
            // }
            // var_dump($Positondurumlar);
            // echo "</pre>";
            // } catch (\Exception $e) {
            //   return $e;
            // }
            return $veriler;
        }

        echo "<pre>";
        var_dump(ygg('serdar@atauni.edu.tr'));
        //        $authhost	= "{posta.atauni.edu.tr:110/pop3/novalidate-cert}";
        //        $user 		= 'my.taskesenligil@atauni.edu.tr';
        //        $pass		= 'Yiğit1209';
        //        $mbox = @imap_open( $authhost, $user, $pass );
        //
        //        if($mbox)
        //            echo 'başarılı';
        ?>
    </div>
</div>


