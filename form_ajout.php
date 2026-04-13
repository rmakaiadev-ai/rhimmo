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
        <form action="add_inter.php" method="post" class="form">
        
            <div class="zone1">

                <input type="text" name="nom" class="in-put1" id=""placeholder="Nom"require >
        
                <input type="text" name="prenom" class="in-put1" id=""placeholder="Prénom"require>
            </div> 
                
            <input type="text" name="matricule" class="in-put2" id=""placeholder="Matricule"require>
            

            <div class="zone2">

                <input type="text" name="telephone" class="in-put3" id=""placeholder="Téléphone"require>

                <input type="text" name="email" class="in-put3" id=""placeholder="E-mail"require>
            </div>

            <div class="zone3">

                <input type="text" name="adresse" class="in-put4" id=""placeholder="Adresse"require>
        
                <input type="text" name="ville" class="in-put4" id=""placeholder="Ville"require>
        
                <input type="text" name="code_postal" class="in-put4" id=""placeholder="Code postal"require>
            </div>
            <dvi class="semaine">
                    Lundi <input type="checkbox" name="Lundi" id="" values="off">|
                    Mardi <input type="checkbox" name="Mardi" id="" values="off">|
                    Mercredi <input type="checkbox" name="Mercredi" id="" values="off">|
                    Jeudi <input type="checkbox" name="Jeudi" id="" values="off">|
                    Vendredi <input type="checkbox" name="Vendredi" id="" values="off">
            </dvi>
            <button type="submit"class="bouton">Ajouter</button>
    
        </form>
</div>
<div class="tab">
    <?php
        include_once "liste_intervenant.php";
    ?>
</div>
</body>
</html>