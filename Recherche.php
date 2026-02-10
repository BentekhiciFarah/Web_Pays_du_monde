<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de recherche</title>
</head>
<body>
    <!-- Créer un formulaire de recherche -->
    <form action="Tableau.php" method="GET">
        <input type="text" name="search"/><br>
        <input type="submit" value="Valider"/><br>
        <input type="checkbox" name="Debut">Début<br>
        <input type="checkbox" name="Fin">Fin<br>
        <input type="checkbox" name="Capitale">Capitale<br>
        <input type="checkbox" name="Nom">Nom<br>
    </form>
</body>
</html>