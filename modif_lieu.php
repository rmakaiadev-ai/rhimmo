<?php
/*error_reporting(E_ALL); // Signale toutes les erreurs
ini_set('display_errors', 1); // Active l'affichage des erreurs
ini_set('display_startup_errors', 1); // Active les erreurs au démarrage*/

 require_once "config/database.php";
 
 $id_fiche=0;

 $SQL_SELECT_STOCK = "SELECT*FROM lieu_intervention";
 $res=mysqli_query($conn,$SQL_SELECT_STOCK);

 if(isset($_GET["idfiche"])){
    $id_fiche=$_GET["idfiche"];
 }

if(isset($_POST["nom"])&& ! empty($_POST["nom"])){
    $nom=htmlspecialchars($_POST["nom"]);
}else{
    header("location:form_modif_lieu.php?error=101");
}

if(isset($_POST["code_acces"])&& ! empty($_POST["code_acces"])){
    $code=htmlspecialchars($_POST["code_acces"]);
}else{
    header("location:form_modif_lieu.php?error=102");
}

if(isset($_POST["adresse"])&& ! empty($_POST["adresse"])){
    $adresse=htmlspecialchars($_POST["adresse"]);
}else{
    header("location:form_modif_lieu.php?error=106");
}

if(isset($_POST["ville"])&& ! empty($_POST["ville"])){
    $ville=htmlspecialchars($_POST["ville"]);
}else{
    header("location:form_modif_lieu.php?error=107");
}

if(isset($_POST["code_postal"])&& ! empty($_POST["code_postal"])){
    $codepostal=htmlspecialchars($_POST["code_postal"]);
}else{
    header("location:form_modif_lieu.php?error=105");
}

if($id_fiche>0){
    $SQL_UPDATE="UPDATE lieu_intervention SET nom_local='$nom',adresse_lieux='$adresse',cp_lieux='$codepostal',ville_lieux='$ville',code_acces='$code' WHERE Id_lieu='$id_fiche'";
    print $SQL_UPDATE;
    $res=mysqli_query($conn,$SQL_UPDATE);
}
if($res){
        header("location:form_lieux.php?idfiche=$id_fiche&sucess");
    }else{
    //    header("location:form_modif_lieu.php?idfiche=$id_fiche&error=106");
    }
    ?>