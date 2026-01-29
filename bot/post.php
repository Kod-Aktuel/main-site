<?php
include 'config.php';
include 'function.php';

$return = array();
global $db;
$fonksiyon_ismi = $_SERVER["HTTP_FONKSIYON"];

switch ($fonksiyon_ismi) {

    case 'getWebsiteLinks':
        $mainPageLinks = run($_POST['uniUrl'], $_POST['uniName'], $_POST['shortUrl'], 1);

        foreach ($mainPageLinks as $link):
            insertWebSiteLinkToDB($_POST['uniName'], $link);
        endforeach;

        $return = array(
            'type' => 'success',
            'data' => $mainPageLinks
        );
        break;

    case 'getLinkFromOtherPage':
        $mainPageLinks = run2($_POST['url'], $_POST['uniName'], $_POST['shortUrl'], 1);

        foreach ($mainPageLinks as $link):
            insertWebSiteLinkToDB($_POST['uniName'], $link);
        endforeach;

        $return = array(
            'type' => 'success',
            'data' => $mainPageLinks
        );
        break;

    default:
        # code...
        break;
}

echo json_encode($return);