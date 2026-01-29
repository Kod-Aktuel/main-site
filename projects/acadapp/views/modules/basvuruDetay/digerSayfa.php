<?php
$userApplications = $db->from('tUserApplications')
                        ->join('tAcademicStaffs','%s.asId = tUserApplications.uaStaffId')
                        ->where('uaUserId',$_SESSION['uId'])
                        ->first();
if($userApplications['asStaffTitle'] == 'Dr. Öğr. Üyesi')
    $criteriTableName = 'tApplicationCriteria';
else
    $criteriTableName = 'tApplicationCriteriaDocAndProf';

$allData = $db->query("select
         ust4.acCriteriaName as 'ustBaslik',
         ust3.acCriteriaName as 'baslik',
         ust2.acCriteriaName as 'altBaslik',
        if(right(ust1.acCategoryCode,2)='00','--',ust1.acCriteriaName) as 'enAltBaslik',
        ana.*
        from
        
            tUserApplicationItems ana
                inner join ".$criteriTableName." ust1 on  ust1.acId = ana.uaiCriteriaId
                inner join ".$criteriTableName." ust2 on left(ust1.acCategoryCode, 8) = left(ust2.acCategoryCode,8) and right(ust2.acCategoryCode,3) ='.00'
                inner join ".$criteriTableName." ust3 on left(ust2.acCategoryCode, 5) =left(ust3.acCategoryCode,5) and right(ust3.acCategoryCode,5) ='00.00'
                inner join ".$criteriTableName." ust4 on left(ust3.acCategoryCode, 2) =left(ust4.acCategoryCode,2) and right(ust4.acCategoryCode,8) ='00.00.00'
        where ana.uaiApplicationId = ".$userApplications['uaId']."
        order by  ust4.acCategoryCode,ust3.acCategoryCode , ust2.acCategoryCode ,ust1.acCategoryCode")->fetchAll();
?>
<div class="page">
    <div class="page-header no-bg" style="background:none!important">
        <h1 class="page-title">Başvuru Detay</h1>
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
                <?php

//                echo "<pre>";
//                var_dump($allData);
//                echo "</pre>";
                ?>
                <div class="row">

                    <div class="col-lg-12">
                        <div class="example-wrap">
                            <h4 class="example-title">Kriterler</h4>
                            <p>Başvurunuza eklediğiniz kriterler ve bu kriterlerle ilişkilendirdiğiniz içerikleriniz listelenmektedir.</p>
                            <div class="example">
<!--                                <div class="dd" data-plugin="nestable">-->
                                <div class="dd" data-plugin="">
                                    <ol class="dd-list">
                                        <?php
                                        $prevMainTitle = '';
                                        $prevTitle = '';
                                        $prevSubTitle = '';
                                        $kapatma = 0;
                                        foreach ($allData as $key=>$data)
                                        {
                                            $kapatma = 0;
                                            $kapatma1 = 0;

                                            if($prevMainTitle != $data['ustBaslik']){
                                                if($key != 0){
                                                    echo '</li></ol></li></ol></li>';
                                                }
                                                $kapatma = 1;
                                                echo '<li class="dd-item" data-id="6"><div class="dd-handle">'.$data['ustBaslik'].'</div>';
                                                $prevMainTitle = $data['ustBaslik'];
                                            }


                                            if($prevTitle != $data['baslik']) {


                                                if( $kapatma == 0  ){
                                                    echo  $key=! 0  ?  '</li>' :'';
                                                }else
                                                {
                                                    echo '<ol class="dd-list">';
                                                    $kapatma1 = 1;
                                                }

                                                echo '<li class="dd-item" data-id="6"><div class="dd-handle">' . $data['baslik'] . '</div>';
                                                $prevTitle = $data['baslik'];
                                            }


                                            if($prevSubTitle != $data['altBaslik']) {
                                                if( $kapatma1 == 0  ){
                                                    echo  $key=! 0  ?  '</li>' :'';
                                                }else
                                                {
                                                    echo '<ol class="dd-list">';

                                                }
                                                    //echo '</li></ol></li></ol>';
                                                    echo '<li class="dd-item" data-id="6"><div class="dd-handle">' . $data['altBaslik'] . '</div>';
                                                    $prevSubTitle = $data['altBaslik'];

                                            }


                                        }
                                        ?>
    <!--                                    <ol class="dd-list">-->
    <!--                                        <li class="dd-item" data-id="6">-->
    <!--                                            <div class="dd-handle">baslik</div>-->
    <!--                                    <button class="btn btn-xs btn-round btn-danger float-right" onclick="deleteUserApplicationItem()" data-toggle="tooltip" data-placement="top" title="Sil"><i class="fa fa-times"></i></button>-->
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
