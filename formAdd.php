<?php
// On démarre la session (slide 125 du cours)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-box">

    <!-- Formulaire : action = page qui reçoit les données (slide 83 du cours),
         method="post" = envoi dans le corps de la requête (slides 91 et 92 du cours) -->
    <form action="addPerson.php" method="post">
        <p>Nom: <input type="text" name="nom"></p>
        <p>Prénom: <input type="text" name="prenom"></p>
        <p>Points: <input type="number" name="points"></p>

        <button type="submit" class="btn btn-blue">Ajouter</button>
        <!-- Annuler : simple lien qui retourne à index.php -->
        <a href="index.php" class="btn btn-blue">Annuler</a>
    </form>

</div>
</body>
</html>