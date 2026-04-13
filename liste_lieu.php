<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> <link rel="stylesheet" href="CSS/style_tab.css">
</head>
<body>
     <table>
        <tr>
            <th>ID</th>
            <th>Nom du local</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>Code Postal</th>
            <th>Code d'acces</th>

        </tr>

<?php
// require_once "config/Mes_fonctions.php";
 require_once "config/database.php";
//Utiliser ma fonction de connexion
//$conn = connectMySQLi();
//1.Préparer ma requete
$SQL_SELECT_STOCK = "SELECT * FROM lieu_intervention";
//2.Executer ma requete
$res=mysqli_query($conn,$SQL_SELECT_STOCK);
?>

    <?php


//3.Construire un tableau
while ($monTab= mysqli_fetch_assoc($res)){
    $Id_lieu=$monTab["Id_lieu"];
    $nom=$monTab["nom_local"];
    $adresse=$monTab["adresse_lieux"];
    $codepostal=$monTab["cp_lieux"];
    $ville=$monTab["ville_lieux"];
    $code=$monTab["code_acces"];
//  $Qte=0;
    include "ligne-lieu.php";
}
?>
    </table>
    <br>
    <a href="dashbord.php" class="bton">Dashbord</a>
</body>
</html>