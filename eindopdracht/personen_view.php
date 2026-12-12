<?php
$personen = simplexml_load_file('./personen.xml');
if ($personen === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
header('Content-type: text/xml');
echo '<?xml version=\'1.0\' encoding=\'UTF-8\'?>';
echo '<personen>';
foreach ($personen as $persoon) {
    echo '<persoon>';
    echo '<voornaam>' . htmlspecialchars((string) $persoon->voornaam) . '</voornaam>';
    echo '<achternaam>' . htmlspecialchars((string) $persoon->achternaam) . '</achternaam>';
    echo '<geslacht>' . htmlspecialchars((string) $persoon->geslacht) . '</geslacht>';
    echo '<geboortedatum>' . htmlspecialchars((string) $persoon->geboortedatum) . '</geboortedatum>';
    echo '<lengte_in_cm>' . htmlspecialchars((string) $persoon->lengte_in_cm) . '</lengte_in_cm>';
    echo '<gewicht_in_kg>' . htmlspecialchars((string) $persoon->gewicht_in_kg) . '</gewicht_in_kg>';
    echo '<haarkleur>' . htmlspecialchars((string) $persoon->haarkleur) . '</haarkleur>';
    echo '</persoon>';
}
echo "</personen>";
