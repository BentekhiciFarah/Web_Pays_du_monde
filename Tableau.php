<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $file = 'country-capitals.json';

        // Ouverture
        $f = fopen($file, 'r');
        if (!$f) {
            die("Erreur ouverture fichier");
        }

        // Lecture
        $jsonString = stream_get_contents($f);
        // Fermeture 
        flock($f, LOCK_UN);
        fclose($f);

        // Tableau associatif 
        $data = json_decode($jsonString, true);
        if ($data === null) {
            die("JSON invalide");
        }

    ?>

    <table border = "1">
        <tr>
            <th>Nom</th>
            <th>Capitale</th>
            <th>Code</th>
        </tr>
        <?php foreach ($data as $c): ?>
            <tr>
                <td><?= $c["CountryName"] ?></td>
                <td><?= $c["CapitalName"] ?></td>
                <td><?= $c["CountryCode"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>