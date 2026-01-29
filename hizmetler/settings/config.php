<?php

/*
 * reCAPTCHA site anahtarı 6LeW0wEhAAAAAKMxHiTyg_HqvTUJQaGgDSOgdTfO
 * reCAPTCHA gizli anahtar 6LeW0wEhAAAAADkfg55qtDO3n5ou4bEnKX7OZKGt
 *
 * */

$url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://').$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
$url = parse_url($url);
define('CURRENT_PATH',$url['path']);

