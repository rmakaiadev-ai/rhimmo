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
            <th>Nom</th>
            <th>Prénom</th>
            <th>Matricule</th>
            <th>Téléphone</th>
            <th>E-mail</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>Code Postal</th>

        </tr>

<?php
// require_once "config/Mes_fonctions.php";
 require_once "config/database.php";
//Utiliser ma fonction de connexion
//$conn = connectMySQLi();
//1.Préparer ma requete
$SQL_SELECT_STOCK = "SELECT * FROM intervenant";
//2.Executer ma requete
$res=mysqli_query($conn,$SQL_SELECT_STOCK);
?>

    <?php


//3.Construire un tableau
while ($monTab= mysqli_fetch_assoc($res)){
    $Id_inter=$monTab["id_inter"];
    $nom=$monTab["nom"];
    $prenom=$monTab["prenom"];
    $matricule=$monTab["matricule"];
    $telephone=$monTab["telephone"];
    $email=$monTab["email"];
    $adresse=$monTab["adresse"];
    $ville=$monTab["ville"];
    $codepostal=$monTab["code_postal"];
//  $Qte=0;
    include "ligne-inter.php";
}
?>
    </table>
    
    <br>

    <a href="dashbord.php" class="bton">Dashbord</a>
    
</body>
</html>