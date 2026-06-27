<?php
defined('_JEXEC') or die('Restricted access');

if ($this->error->getCode() == 404) {
    header("HTTP/1.1 404 Not Found");



    $url = 'https://xn--d1acsmafifm.xn--p1ai/error-404';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $content = curl_exec($ch);
    $err     = curl_error($ch);
    curl_close($ch);

    if ($content) {
        echo $content;
    } else {
        echo "<h1>Ошибка 404</h1><p>Страница не найдена</p>";
    }

    exit;
}
