<?php
// On reprend la session (slides 117 à 125 du cours)
session_start();

// On lit l'ID saisi dans le formulaire avec $_POST (slides 78, 91 et 92 du cours)
// (int) : casting en entier (slide 62 du cours)
$id = (int)$_POST['id'];

// Le tableau PHP commence à 0, mais le numéro affiché commence à 1
// Donc la position dans le tableau = id - 1 (opérateur - : slide 66 du cours)
$position = $id - 1;

// On vérifie que cette ligne existe bien
// (isset : slide 130 du cours, condition if : slide 67 du cours)
if (isset($_SESSION['persons'][$position])) {

    // unset supprime l'élément du tableau (fonctions sur les tableaux : slide 65 du cours)
    unset($_SESSION['persons'][$position]);

    // array_values remet les positions dans l'ordre : 0, 1, 2, ...
    // fonctions natives : slides 65 et 130 du cours)
    $_SESSION['persons'] = array_values($_SESSION['persons']);
}

// Retour à la page principale 
header('Location: index.php');
exit;