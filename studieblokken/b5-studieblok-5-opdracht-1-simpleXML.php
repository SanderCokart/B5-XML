<?php
$xml = simplexml_load_file('https://www.w3schools.com/xml/cd_catalog.xml');
if ($xml === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
echo '<div style="text-align: center; background-color: navajowhite">';
foreach ($xml as $cd) {
    echo 'TITLE: ' . htmlspecialchars((string) $cd->TITLE) . '<br>';
    echo 'ARTIST: ' . htmlspecialchars((string) $cd->ARTIST) . '<br>';
    echo 'COUNTRY: ' . htmlspecialchars((string) $cd->COUNTRY) . '<br>';
    echo 'COMPANY: ' . htmlspecialchars((string) $cd->COMPANY) . '<br>';
    echo 'PRICE: ' . htmlspecialchars((string) $cd->PRICE) . '<br>';
    echo 'YEAR: ' . htmlspecialchars((string) $cd->YEAR) . '<br>';
    echo '<hr>';
}
echo '</div>';
