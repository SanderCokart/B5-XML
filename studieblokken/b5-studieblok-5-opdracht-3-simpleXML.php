<?php
$xml = simplexml_load_file('./b5-studieblok-3-opdracht-2-gastenboek.xml');
if ($xml === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
echo '<div style="text-align: center; background-color: navajowhite">';
foreach ($xml as $bericht) {
    echo 'Van: ' . htmlspecialchars((string) $bericht->van) . '<br>';
    echo 'Bericht: ' . htmlspecialchars((string) $bericht->bericht) . '<br>';
    echo 'Datum: ' . htmlspecialchars((string) $bericht->datum) . '<br>';
    echo '<hr>';
}
echo '</div>';
