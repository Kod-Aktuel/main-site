<?php
//email regex /([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9_-]+)/
//url regex <a\s+(?:[^>]*?\s+)?href="([^"]*)"


$uniAllLinks = array();
function run($uniUrl, $uniName, $shortUrl, $i){
    global $uniAllLinks;
    $website = getWebsiteData($uniUrl);

    //return $website;
    foreach ($website as $item){
        $checkedUrl = urlControl($item,$uniUrl,$shortUrl);
        if($checkedUrl !== 0 && rtrim($checkedUrl,'/') != $uniUrl){
            if(!in_array($checkedUrl, $uniAllLinks)){
                array_push($uniAllLinks, $checkedUrl);

                //run($checkedUrl, $uniUrl, $uniName, $shortUrl);
            }

            /*
            if(insertWebSiteLinkToDB($uniName, $checkedUrl) === true){
                run($checkedUrl, $uniName, $shortUrl, $i);
            }
            */
        }
    }
    return $uniAllLinks;
}

function run2($uniUrl, $uniName, $shortUrl, $i){
    global $uniAllLinks;
    $otherPageLinks = array();
    $website = getWebsiteData($uniUrl);

    //return $website;
    foreach ($website as $item){
        $checkedUrl = urlControl($item,$uniUrl,$shortUrl);
        if($checkedUrl !== 0 && rtrim($checkedUrl,'/') != $uniUrl){
            if(!in_array($checkedUrl, $uniAllLinks)){
                array_push($otherPageLinks, $checkedUrl);

                //run($checkedUrl, $uniUrl, $uniName, $shortUrl);
            }

            /*
            if(insertWebSiteLinkToDB($uniName, $checkedUrl) === true){
                run($checkedUrl, $uniName, $shortUrl, $i);
            }
            */
        }
    }
    return $otherPageLinks;
}

function insertWebSiteLinkToDB($uniName, $link){
    global $db;

    $insertLink = $db->prepare('insert into linklere (uni_adi, link) values (:uni_adi, :link)');
    $insertLink->execute(array(
        'uni_adi' => $uniName,
        'link' => $link,
    ));
    if($insertLink->rowCount())
        return true;
    else
        return false;
}

function insertEmailToDB($mail, $uniId){
    global $db;

    $insertLink = $db->prepare('insert into allEmail (email, uniId) values (:email, :uniId)');
    $insertLink->execute(array(
        'email' => $mail,
        'uniId' => $uniId,
    ));
    if($insertLink->rowCount())
        return true;
    else
        return false;
}

function urlControl ($url,$uniUrl, $shortUrl = null){
    if(strpos($url, 'avesis') > -1 || strpos($url, '#') > -1 || strpos($url, 'javascript') > -1 ||
        strpos($url, '.pdf') > -1 || strpos($url, '.png') > -1 || strpos($url, '.jpeg') > -1 ||
        strpos($url, '.jpg') > -1 || strpos($url, '.doc') > -1 || strpos($url, '.docx') > -1 ||
        strpos($url, '.xls') > -1 || strpos($url, '.xlsx') > -1 || strpos($url, '.mp4') > -1 ||
        strpos($url, 'mailto:') > -1 || strpos($url, 'tel:') > -1
        || strpos($url, 'haber') > -1 || strpos($url, 'duyuru') > -1){
        return 0;
    }else{
        if(!(str_replace(array('facebook', 'twitter', 'instagram', 'youtube', 'linkedin'), '', $url) != $url)){
            if(strpos($url, $shortUrl) > -1)
                return $url;
            else{
                // eğer sitede, o sitenin alan adından farklı bi url varsa burda onu elimine ediyoruz
                if(preg_match('%^((https?://)|(www\.))([a-z0-9-].?)+(:[0-9]+)?(/.*)?$%i', $url))
                    return 0;
                else{
                    $url_info = parse_url($uniUrl);
                    $uniBaseUrl = $url_info['scheme'].'://'.$url_info['host'];//hostname
                    return $uniBaseUrl.$url;

                }
            }
        }else{
            return 0;
        }
    }
}

function getWebsiteData( $url ){
    $curl = curl_init();
    curl_setopt_array($curl,[
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CONNECTTIMEOUT => 30
    ]);

    $data = curl_exec($curl);
    preg_match_all('/<a\s+(?:[^>]*?\s+)?href="([^"]*)"/', $data, $result);
    curl_close($curl);

    return $result[1];
}

function getEmailFromWebsite( $url ){
    $curl = curl_init();
    curl_setopt_array($curl,[
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => false,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $data = curl_exec($curl);
    preg_match_all('/([a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.[a-zA-Z0-9_-]+)/', $data, $result);
    curl_close($curl);

    return $result[1];
}