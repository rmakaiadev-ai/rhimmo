<?php 
error_reporting(E_ALL); // Signale toutes les erreurs
ini_set('display_errors', 1); // Active l'affichage des erreurs
ini_set('display_startup_errors', 1); // Active les erreurs au démarrage

require_once "config/database.php";
$id_stock=0;


if(isset($_GET["idfiche"])){
    $id_stock=$_GET["idfiche"];
}else{
    header("location:form_ajout.php");
}
if($id_stock>0){
    $SQL_SELECT_STOCK="SELECT*FROM lieu_intervention WHERE id_lieu = $id_stock";
$res=mysqli_query($conn,$SQL_SELECT_STOCK);

    $liste_inter=mysqli_fetch_assoc($res);
    $Id_inter=$liste_inter["Id_lieu"];
    $nom=$liste_inter["nom_local"];
    $adresse=$liste_inter["adresse_lieux"];
    $ville=$liste_inter["ville_lieux"];
    $codepostal=$liste_inter["cp_lieux"];
    $code=$liste_inter["code_acces"];
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Produit</title> <link rel="stylesheet" href="CSS/style_form.css">
</head>
<?php
    include "menu.php";
?>

<body>
   <div class="ajouter">
        <form action="modif_lieu.php?idfiche=<?=$Id_inter;?>" method="post" class="form">
        
            <div class="zone1">

                <input type="text" name="nom" class="in-put1" id=""require value="<?=$nom;?>">

                <input type="text" name="code_acces" id="" value="<?=$code;?>">
            

            <div class="zone3">

                <input type="text" name="adresse" class="in-put4" id=""require value="<?=$adresse;?>">
        
                <input type="text" name="ville" class="in-put4" id=""require value="<?=$ville;?>">
        
                <input type="text" name="code_postal" class="in-put4" id=""require value="<?=$codepostal;?>">
            </div>

            <div class="Select">
                <button type="submit"class="bouton">Modifier</button>

                
                <a href="supp-lieu.php?idfiche=<?=$Id_inter?>" class="bton rouge"
                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce Lieu ?');">Supprimer</a>

            </div>
    
        </form>
        
</body>
</html>
