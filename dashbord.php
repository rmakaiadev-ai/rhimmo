<?php 
session_start();
$nom=$_SESSION["nom"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashbord</title> <link rel="stylesheet" href="CSS/style_dash.css">
</head>
<body>
    <?php

    include "menu.php"
?>
    
    <h1>Bienvenue <?=$nom;?></h1>

    <div class="dash">
        <a href="form_ajout.php"class="btna dash">Ajouter un Intervenant</a>
        <a href="form_lieux.php"class="btna dash">Ajouter un Lieu</a>
    </div>
</body>
</html>