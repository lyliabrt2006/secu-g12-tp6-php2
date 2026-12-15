<?php
// On reprend la session pour retrouver le tableau $persons (slides 117 à 125 du cours)
session_start();

// On lit les valeurs envoyées par le formulaire avec $_POST (slides 78, 91 et 92 du cours)
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$points = $_POST['points'];


// condition if : slide 67 du cours
// opérateurs != et && : slide 66 du cours
if ($nom != "" && $prenom != "" && $points != "") {

    // On crée la nouvelle personne (tableau associatif : slide 64 du cours)
    // (int) transforme le texte en nombre entier (casting : slide 62 du cours)
    $nouvelle = array("nom" => $nom, "prenom" => $prenom, "points" => (int)$points);

    // On l'ajoute à la fin du tableau dans la session avec [] (tableaux : slides 63 et 64 du cours)
    $_SESSION['persons'][] = $nouvelle;
}


// Du TP, slide 8 du TP)
header('Location: index.php');
exit;
