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
            <th>Nom de l'Intervenant</th>
            <th>Lundi</th>
            <th>Mardi</th>
            <th>Mercredi</th>
            <th>Jeudi</th>
            <th>Vendredi</th>

        </tr>   

<?php

 require_once "config/database.php";

 $id = isset($_GET['idfiche']) ? intval($_GET['idfiche']) : 0;

// Requête pour un seul intervenant
$SQL_SELECT_STOCK = "SELECT j.*, i.nom 
                     FROM jour_inter j
                     JOIN intervenant i ON j.fk_Id_inter = $id
                     LIMIT 1";

//1.Préparer ma requete
/*$SQL_SELECT_STOCK ="SELECT j.*, i.nom 
                    FROM jour_inter j
                    JOIN intervenant i ON j.fk_Id_inter = i.id_inter";*/    
//2.Executer ma requete
$res=mysqli_query($conn,$SQL_SELECT_STOCK);
if (!$res) {
    die("Erreur SQL : " . mysqli_error($conn));
}

?>

    <?php


//3.Construire un tableau
while ($monTab= mysqli_fetch_assoc($res)){
    $Id_lieu=$monTab["Id_jour"];
    $lundi=$monTab["lundi"];
    $mardi=$monTab["mardi"];
    $mercredi=$monTab["mercredi"];
    $jeudi=$monTab["jeudi"];
    $vendredi=$monTab["vendredi"];
//  $Qte=0;
    include "ligne-jour2.php";
}
?>
    </table>
    
</body>
</html>