<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter</title> <link rel="stylesheet" href="CSS/style_form.css">
</head>
<?php

    include "menu.php"
?>

<body>
    <div class="ajouter">
        <form action="add_lieu.php" method="post" class="form">
        
            <div class="zone1">

                <input type="text" name="nom" class="in-put1" id=""placeholder="Nom du Local"require >
        
            </div> 
                
            <div class="zone3">

                <input type="text" name="adresse" class="in-put4" id=""placeholder="Adresse"require>
        
                <input type="text" name="ville" class="in-put4" id=""placeholder="Ville"require>
        
                <input type="text" name="code_postal" class="in-put4" id=""placeholder="Code postal"require>
            </div>

            <div class="zone1">

                <input type="text" name="code" class="in-put2" id=""placeholder="Code d'acces">
            
            </div>

            <button type="submit"class="bouton">Ajouter</button>
            
        </form>
</div>
    <?php
        include_once "liste_lieu.php";
    ?>

</body>
</html>