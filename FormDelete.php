<?php
// On démarre la session (slide 125 du cours)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-box">

    <!-- Formulaire en POST vers deletePerson.php (action : slide 83, méthode POST : slides 91 et 92) -->
    <form action="deletePerson.php" method="post">
        <p>ID: <input type="number" name="id"></p>

        <button type="submit" class="btn btn-blue">Supprimer</button>
        <a href="index.php" class="btn btn-blue">Annuler</a>
    </form>

</div>
</body>
</html>