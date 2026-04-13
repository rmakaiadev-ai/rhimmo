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
    $SQL_SELECT_STOCK="SELECT*FROM intervenant WHERE id_inter = $id_stock";
$res=mysqli_query($conn,$SQL_SELECT_STOCK);

    $liste_inter=mysqli_fetch_assoc($res);
    $Id_inter=$liste_inter["id_inter"];
    $nom=$liste_inter["nom"];
    $prenom=$liste_inter["prenom"];
    $matricule=$liste_inter["matricule"];
    $telephone=$liste_inter["telephone"];
    $email=$liste_inter["email"];
    $adresse=$liste_inter["adresse"];
    $ville=$liste_inter["ville"];
    $codepostal=$liste_inter["code_postal"];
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
        <form action="modif_inter.php?idfiche=<?=$Id_inter;?>" method="post" class="form">
        
            <div class="zone1">

                <input type="text" name="nom" class="in-put1" id=""placeholder="Nom"require value="<?=$nom;?>">
        
                <input type="text" name="prenom" class="in-put1" id=""placeholder="Prénom"require value="<?=$prenom;?>">
            </div> 

            <input type="text" name="matricule" class="in-put2" id=""placeholder="Matricule"require value="<?=$matricule;?>">
            

            <div class="zone2">

                <input type="text" name="telephone" class="in-put3" id=""placeholder="Téléphone"require value="<?=$telephone;?>">

                <input type="text" name="email" class="in-put3" id=""placeholder="E-mail"require value="<?=$email;?>">
            </div>

            <div class="zone3">

                <input type="text" name="adresse" class="in-put4" id=""placeholder="Adresse"require value="<?=$adresse;?>">
        
                <input type="text" name="ville" class="in-put4" id=""placeholder="Ville"require value="<?=$ville;?>">
        
                <input type="text" name="code_postal" class="in-put4" id=""placeholder="Code postal"require value="<?=$codepostal;?>">
            </div>

             <dvi class="semaine">
                    Lundi <input type="checkbox" name="Lundi" id="" values="off">|
                    Mardi <input type="checkbox" name="Mardi" id="" values="off">|
                    Mercredi <input type="checkbox" name="Mercredi" id="" values="off">|
                    Jeudi <input type="checkbox" name="Jeudi" id="" values="off">|
                    Vendredi <input type="checkbox" name="Vendredi" id="" values="off">
            </dvi>

            <div class="Select">
                <button type="submit"class="bouton">Modifier</button>

                
                <a href="supp-inter.php?idfiche=<?= $id_inter ?>" class="bton rouge"
   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet intervenant ?');">Supprimer</a>

            </div>
    
        </form>
        <?php include "planning2.php"?>
</body>
</html>
