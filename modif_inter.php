<?php
/*error_reporting(E_ALL); // Signale toutes les erreurs
ini_set('display_errors', 1); // Active l'affichage des erreurs
ini_set('display_startup_errors', 1); // Active les erreurs au démarrage*/

 require_once "config/database.php";
 
 $id_fiche=0;
 $Lundi = $Mardi = $Mercredi = $Jeudi = $Vendredi = 0;

 $SQL_SELECT_STOCK = "SELECT*FROM intervenant";
 $res=mysqli_query($conn,$SQL_SELECT_STOCK);

 if(isset($_GET["idfiche"])){
    $id_fiche=$_GET["idfiche"];
 }

if(isset($_POST["nom"])&& ! empty($_POST["nom"])){
    $nom=htmlspecialchars($_POST["nom"]);
}else{
    header("location:form_modif.php?error=101");
}

if(isset($_POST["prenom"])&& ! empty($_POST["prenom"])){
    $prenom=htmlspecialchars($_POST["prenom"]);
}else{
    header("location:form_modif.php?error=102");
}

if(isset($_POST["matricule"])&& ! empty($_POST["matricule"])){
    $matricule=htmlspecialchars($_POST["matricule"]);
}else{
    header("location:form_modif.php?error=103");
}   

if(isset($_POST["telephone"])&& ! empty($_POST["telephone"])){
    $telephone=htmlspecialchars($_POST["telephone"]);
}else{
    header("location:form_modif.php?error=104");
}
if(isset($_POST["email"])&& ! empty($_POST["email"])){
    $email=htmlspecialchars($_POST["email"]);
}else{
    header("location:form_modif.php?error=105");
}
if(isset($_POST["adresse"])&& ! empty($_POST["adresse"])){
    $adresse=htmlspecialchars($_POST["adresse"]);
}else{
    header("location:form_modif.php?error=106");
}
if(isset($_POST["ville"])&& ! empty($_POST["ville"])){
    $ville=htmlspecialchars($_POST["ville"]);
}else{
    header("location:form_modif.php?error=107");
}
if(isset($_POST["code_postal"])&& ! empty($_POST["code_postal"])){
    $codepostal=htmlspecialchars($_POST["code_postal"]);
}else{
    header("location:form_modif.php?error=105");
}

if($id_fiche>0){
    $SQL_UPDATE="UPDATE intervenant 
    SET nom='$nom',prenom='$prenom',matricule='$matricule',telephone='$telephone',email='$email',adresse='$adresse',ville='$ville',code_postal='$codepostal' 
    WHERE id_inter='$id_fiche'";
    //print $SQL_UPDATE;
    $res=mysqli_query($conn,$SQL_UPDATE);
}
if($res){//Opérateur ternaire
    $Lundi = isset($_POST["Lundi"]) ? 1 : 0;
    $Mardi = isset($_POST["Mardi"]) ? 1 : 0;
    $Mercredi = isset($_POST["Mercredi"]) ? 1 : 0;
    $Jeudi = isset($_POST["Jeudi"]) ? 1 : 0;
    $Vendredi = isset($_POST["Vendredi"]) ? 1 : 0;

    $UPDATE_JOUR="UPDATE jour_inter SET lundi='$Lundi',mardi='$Mardi',mercredi='$Mercredi',jeudi='$Jeudi',vendredi='$Vendredi' WHERE fk_Id_inter='$id_fiche'";
    $maj=mysqli_query($conn,$UPDATE_JOUR);
    print $UPDATE_JOUR;
    if($maj){
        header("location:form_ajout.php?idfiche=$id_fiche&sucess");
    }else{
        print "ça marche pas";
    }}
       else{
        header("location:form_modif.php?idfiche=$id_fiche&error=106");
    }
    ?>