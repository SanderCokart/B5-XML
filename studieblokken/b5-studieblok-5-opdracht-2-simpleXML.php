<?php
$xml = simplexml_load_file('https://www.w3schools.com/xml/plant_catalog.xml');
if ($xml === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
echo '<div style="text-align: center; background-color: lightcyan">';
foreach ($xml as $plant) {
    echo 'COMMON: ' . htmlspecialchars((string) $plant->COMMON) . '<br>';
    echo 'BOTANICAL: ' . htmlspecialchars((string) $plant->BOTANICAL) . '<br>';
    echo 'ZONE: ' . htmlspecialchars((string) $plant->ZONE) . '<br>';
    echo 'LIGHT: ' . htmlspecialchars((string) $plant->LIGHT) . '<br>';
    echo 'PRICE: ' . htmlspecialchars((string) $plant->PRICE) . '<br>';
    echo 'AVAILABILITY: ' . htmlspecialchars((string) $plant->AVAILABILITY) . '<br>';
    echo '<hr>';
}
echo '</div>';
