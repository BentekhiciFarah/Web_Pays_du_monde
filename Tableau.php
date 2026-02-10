<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau des pays</title>
</head>
<body>
    <?php
        $file = 'country-capitals.json';

        // Ouverture du fichier Json en lecture
        $f = fopen($file, 'r');
        if (!$f)
            die("Erreur ouverture fichier");
    

        // Lecture du contenu du fichier Json
        $jsonString = stream_get_contents($f);
        // Fermeture du fichier 
        flock($f, LOCK_UN);
        fclose($f);

        // Création du tableau associatif 
        $data = json_decode($jsonString, true);
        if ($data === null)
            die("JSON invalide");
    ?>

    <!-- Affichage du tableau complet des pays -->
    <h3>Tableau complet des pays</h3>
    <table border="2">
        <tr><th>Nom</th><th>Capitale</th><th>Code</th><th>Code</th></tr>
        <?php foreach ($data as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c["CountryName"]) ?></td>
                <td><?= htmlspecialchars($c["CapitalName"]) ?></td>
                <td><?= htmlspecialchars($c["CountryCode"]) ?></td>
                <td>
                    <img 
                        src="https://flagsapi.com/<?= htmlspecialchars($c['CountryCode']) ?>/flat/32.png"
                        alt="Drapeau <?= htmlspecialchars($c['CountryName']) ?>">
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <?php       
        // Vérifier si le formulaire a été validé
        if (isset($_GET['search'])) { 
            // Si c'est le cas, récupérer la valeur de l'input de recherche
            $search = htmlspecialchars($_GET['search']);
            $search = strtoupper($search);

            // Vérifier les cases cochées
            if (array_key_exists('Debut', $_GET))
                $debut = 'on'; 

            if (array_key_exists('Fin', $_GET))
                $fin = 'on';
            else 
                $fin = 'off';

            if (array_key_exists('Capitale', $_GET))
                $capitale = 'on';
            else 
                $capitale = 'off';

            if (array_key_exists('Nom', $_GET))
                $nom = 'on';
            else 
                $nom = 'off';
        }
        // Si le formulaire n'a pas été validé, on ne cherche pas
        else {
            $search = '';
            $debut = 'off';
            $fin = 'off';       
            $capitale = 'off';
            $nom = 'off';
        }
        // Si aucune case n'est cochée, on affiche tout
        $filtrer = ($debut == 'on'|| $fin == 'on' || $capitale == 'on' || $nom == 'on'); 
    ?>
    <br>
    <br>

    <!-- Affichage du tableau filtré -->
    <h3>Résultats de la recherche</h3>
    <table border="2">
        <tr>
            <th>Nom</th>
            <th>Capitale</th>
            <th>Code</th>
        </tr>

        <?php foreach ($data as $c): ?>
            <?php
                // par défaut on affiche tout 
                $ok = false; 
                $nomPays = strtoupper($c["CountryName"]); // Récupérer le nom du pays de a ligne
                $nomCap = strtoupper($c["CapitalName"]);  // Récupérer le nom de la capitale de la ligne
                
                $n = strlen($search); // Récupérer la longueur de la chaîne de recherche
                
                // Si le search est vide, on affiche tout
                if ($n == 0) {
                    $ok = true;
                } else {
                    // On teste début 
                    if($debut == 'on') {
                        // Regarder si nom est coché et si les n premiers caractères du nom du pays sont égaux à la chaîne de recherche
                        if ($nom == 'on' && substr($nomPays, 0, $n) == $search)
                            $ok = true;
                        if ($capitale == 'on' && substr($nomCap, 0, $n) == $search)
                            $ok = true;
                    }

                    // On teste fin
                    if($fin == 'on') {
                        if ($nom == 'on' && substr($nomPays, -$n) == $search)
                            $ok = true;
                        if ($capitale == 'on' && substr($nomCap, -$n) == $search)
                            $ok = true;
                    }
                }
                // Si ni Début ni Fin, on cherche "contient"
                if ($debut == 'off' && $fin == 'off') {
                    if ($nom == 'on' && strpos($nomPays, $search) !== false)
                        $ok = true;
                    if ($capitale == 'on' && strpos($nomCap, $search) !== false)
                        $ok = true;
                }
            ?>

            <?php if ($ok && (isset($_GET['search']))): ?>
                <tr> 
                    <td><?= $c["CountryName"] ?></td>
                    <td><?= $c["CapitalName"] ?></td>
                    <td><?= $c["CountryCode"] ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>