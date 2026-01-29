<?php

function tcDogrula($tc){
    if(strlen($tc) != 11){
        return false;
    }else{
        $arrTC = str_split($tc);
        $arrTC2 = str_split($tc);
        $sum1 = $arrTC[0]+$arrTC[2]+$arrTC[4]+$arrTC[6]+$arrTC[8];
        $sum2 = $arrTC[1]+$arrTC[3]+$arrTC[5]+$arrTC[7];
        $sonuc1 = ($sum1 * 7) + ($sum2 * 9);
        array_pop($arrTC);
        $sonuc2 = array_sum($arrTC);

        if(substr($sonuc1,-1) == $arrTC[9] && substr($sonuc2,-1) == $arrTC2[10]){
            return true;
        }else{
            return false;
        }
    }
}