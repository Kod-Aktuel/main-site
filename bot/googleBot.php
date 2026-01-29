<?php

$link = 'https://www.googleapis.com/customsearch/v1?q=php+url+alma&cx=6589b9c433edc7133&key=AIzaSyCwj_Xe9Fwi5aKsOoL8HBXlbRzuEgSjZtM&hl=tr&gl=tr&start=1';

$curl = curl_init();
curl_setopt_array($curl,[
    CURLOPT_URL => $link,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER => false,
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CONNECTTIMEOUT => 30
]);

$data = curl_exec($curl);
curl_close($curl);

echo '<pre>';
print_r($data);
echo '</pre>';
