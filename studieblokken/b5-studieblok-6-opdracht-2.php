<?php
$xml = simplexml_load_file('./b5-studieblok-3-opdracht-2-gastenboek.xml');
if ($xml === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
header('Content-type: text/xml');
echo '<?xml version=\'1.0\' encoding=\'UTF-8\'?>';
echo '<gastenboek>';
foreach ($xml as $bericht) {
    echo '<bericht>';
    echo '<van>' . htmlspecialchars((string) $bericht->van) . '</van>';
    echo '<bericht>' . htmlspecialchars((string) $bericht->bericht) . '</bericht>';
    echo '<datum>' . htmlspecialchars((string) $bericht->datum) . '</datum>';
    echo '</bericht>';
}
echo "</gastenboek>";
