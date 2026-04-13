<?php
require_once "config/database.php";

$Lundi = $Mardi = $Mercredi = $Jeudi = $Vendredi = 0;
if(isset($_POST["nom"])&& ! empty($_POST["nom"])){
    $nom=htmlspecialchars($_POST["nom"]);
}else{
    header("location:form_ajout.php?error=101");
}

if(isset($_POST["prenom"])&& ! empty($_POST["prenom"])){
    $prenom=htmlspecialchars($_POST["prenom"]);
}else{
    header("location:form_ajout.php?error=102");
}

if(isset($_POST["matricule"])&& ! empty($_POST["matricule"])){
    $matricule=htmlspecialchars($_POST["matricule"]);
}else{
    header("location:form_ajout.php?error=103");
}   

if(isset($_POST["telephone"])&& ! empty($_POST["telephone"])){
    $telephone=htmlspecialchars($_POST["telephone"]);
}else{
    header("location:form_ajout.php?error=104");
}
if(isset($_POST["email"])&& ! empty($_POST["email"])){
    $email=htmlspecialchars($_POST["email"]);
}else{
    header("location:form_ajout.php?error=105");
}
if(isset($_POST["adresse"])&& ! empty($_POST["adresse"])){
    $adresse=htmlspecialchars($_POST["adresse"]);
}else{
    header("location:form_ajout.php?error=106");
}
if(isset($_POST["ville"])&& ! empty($_POST["ville"])){
    $ville=htmlspecialchars($_POST["ville"]);
}else{
    header("location:form_ajout.php?error=107");
}
if(isset($_POST["code_postal"])&& ! empty($_POST["code_postal"])){
    $codepostal=htmlspecialchars($_POST["code_postal"]);
}else{
    header("location:form_ajout.php?error=105");
}



    $SQL_INSERT="INSERT INTO intervenant(nom,prenom,matricule,telephone,email,adresse,ville,code_postal)
    VALUES ('$nom','$prenom','$matricule','$telephone','$email','$adresse','$ville','$codepostal' )";

    $res=mysqli_query($conn,$SQL_INSERT);
        if ($res) {
    $id_inter = mysqli_insert_id($conn);
    if ($id_inter <= 0) {
        die("Erreur : id_employer invalide après insertion.");
    }
           
//Opérateur ternaire
$Lundi = isset($_POST["Lundi"]) ? 1 : 0;
$Mardi = isset($_POST["Mardi"]) ? 1 : 0;
$Mercredi = isset($_POST["Mercredi"]) ? 1 : 0;
$Jeudi = isset($_POST["Jeudi"]) ? 1 : 0;
$Vendredi = isset($_POST["Vendredi"]) ? 1 : 0;

    $INSERT="INSERT INTO jour_inter (fk_id_inter,lundi,mardi,mercredi,jeudi,vendredi)
    VALUES ('$id_inter','$Lundi','$Mardi','$Mercredi','$Jeudi','$Vendredi')";

    $jour=mysqli_query($conn,$INSERT);
        if($jour){
             header("location:form_ajout.php");
             //print "OK";
        }else{
            print "PAS BON";
        }
}
else {
    die("Erreur lors de l'insertion employé : " . mysqli_error($conn));
}


?>  