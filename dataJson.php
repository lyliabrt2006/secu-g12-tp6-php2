<?php
// On reprend la session (slides 117 à 125 du cours)
session_start();

// On récupère le tableau depuis la session ($_SESSION : slides 76 et 125 du cours)
$persons = $_SESSION['persons'];

// Nombre de lignes (fonction count, slide 65 du cours)
$lignes = count($persons);

// Total des points avec une boucle foreach (slide 69 du cours)
$points = 0;
foreach ($persons as $p) {
    $points = $points + $p['points'];
}

// On met les 3 variables dans un seul tableau associatif (slide 64 du cours),
// puis json_encode le transforme en texte JSON (JSON : slides 131 et 132 du cours)
$resultat = array("data" => $persons, "lignes" => $lignes, "points" => $points);
$json = json_encode($resultat);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-box">

    <p><?php echo $json; ?></p>

    
    <a href="index.php" class="btn btn-blue">Retour</a>

</div>
</body>
</html>