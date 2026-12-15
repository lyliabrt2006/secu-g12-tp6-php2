<?php
// On démarre la session : elle sert à garder les données entre les pages
// (sessions : slides 117 à 125 du cours, session_start() slide 125)
session_start();


// - isset() : fonction native, slide 130 du cours
// - $_SESSION : slides 76 et 125 du cours
// - tableau associatif (nom, prenom, points) : slide 64 du cours
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = array(
        array("nom" => "nom1", "prenom" => "prenom1", "points" => 5),
        array("nom" => "nom2", "prenom" => "prenom2", "points" => 10),
        array("nom" => "nom3", "prenom" => "prenom3", "points" => 15)
    );
}

// On récupère le tableau dans la variable $persons (variables : slide 60 du cours)
$persons = $_SESSION['persons'];

// Nombre de lignes = nombre de personnes (fonction count, slide 65 du cours)
$lignes = count($persons);

// Total des points : on additionne les points de chaque personne
// boucle foreach : slide 69 du cours
// opérateurs + et = : slide 66 du cours
$points = 0;
foreach ($persons as $p) {
    $points = $points + $p['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP 6 - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <table>
        <tr>
            <th>N°</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
            <th>Select</th>
        </tr>

        <?php
        
        // (slides 27 et 28 du cours)
        // $numero compte les lignes : 1, 2, 3, ... (variable : slide 60, boucle : slide 69)
        $numero = 1;
        foreach ($persons as $p) {
            // echo affiche du texte/HTML dans la page (slides 25 et 61 du cours)
            echo '<tr class="row">';
            echo '<td class="col_number">' . $numero . '</td>';
            echo '<td class="col_text">' . $p['nom'] . '</td>';
            echo '<td class="col_text">' . $p['prenom'] . '</td>';
            echo '<td class="col_number">' . $p['points'] . '</td>';
            echo '<td class="col_chkbox"><input type="checkbox"></td>';
            echo '</tr>';
            $numero = $numero + 1;
        }
        ?>
    </table>

     les id p1 et p3 sont demandés dans l'énoncé du TP (slide 6 du TP)
    <div class="summary">
        <span id="p1"><?php echo $lignes; ?> ligne(s)</span>
        <span id="p3">Total point(s)= <?php echo $points; ?></span>
    </div>

    
         (formulaires : slides 5 à 7 et 82 à 84 du cours, méthode GET : slide 80) -->
    <div class="controls">
        <form action="dataJson.php" method="get">
            <button class="btn btn-console">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button class="btn btn-delete">Supprimer</button>
        </form>
        <form action="formAdd.php" method="get">
            <button class="btn btn-add">Ajouter</button>
        </form>
    </div>

</div>
</body>
</html>
