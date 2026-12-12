<?php
$xml = simplexml_load_file('./personen.xml');
if ($xml === false) {
    http_response_code(500);
    exit('XML could not be loaded');
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col">Voornaam</th>
            <th scope="col">Achternaam</th>
            <th scope="col">Geslacht</th>
            <th scope="col">Geboortedatum</th>
            <th scope="col">Lengte</th>
            <th scope="col">Gewicht</th>
            <th scope="col">Haarkleur</th>
        </tr>
        </thead>
        <tbody>
<?php foreach ($xml as $persoon): ?>
        <tr>
            <td><?= htmlspecialchars((string) $persoon->voornaam) ?></td>
            <td><?= htmlspecialchars((string) $persoon->achternaam) ?></td>
            <td><?= htmlspecialchars((string) $persoon->geslacht) ?></td>
            <td><?= htmlspecialchars((string) $persoon->geboortedatum) ?></td>
            <td><?= htmlspecialchars((string) $persoon->lengte_in_cm) ?></td>
            <td><?= htmlspecialchars((string) $persoon->gewicht_in_kg) ?></td>
            <td><?= htmlspecialchars((string) $persoon->haarkleur) ?></td>
        </tr>
<?php endforeach; ?>
        </tbody>
    </table>
    <a href="personen_view.php">View XML in browser.</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
