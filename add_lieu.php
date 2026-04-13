<?php
require_once "config/database.php";


if(isset($_POST["nom"])&& ! empty($_POST["nom"])){
    $nom=htmlspecialchars($_POST["nom"]);
}else{
    header("location:form_lieu.php?error=101");
}

if(isset($_POST["adresse"])&& ! empty($_POST["adresse"])){
    $adresse=htmlspecialchars($_POST["adresse"]);
}else{
    header("location:form_lieu.php?error=102");
}
if(isset($_POST["ville"])&& ! empty($_POST["ville"])){
    $ville=htmlspecialchars($_POST["ville"]);
}else{
    header("location:form_lieu.php?error=103");
}
if(isset($_POST["code_postal"])&& ! empty($_POST["code_postal"])){
    $codepostal=htmlspecialchars($_POST["code_postal"]);
}else{
    header("location:form_lieu.php?error=104");
}
if(isset($_POST["code"])&& ! empty($_POST["code"])){
    $code=htmlspecialchars($_POST["code"]);
}else{
    header("location:form_lieu.php?error=105");
}



    $SQL_INSERT="INSERT INTO lieu_intervention (nom_local,adresse_lieux,cp_lieux,ville_lieux,code_acces)
    VALUES ('$nom','$adresse','$codepostal','$ville','$code')";

    $res=mysqli_query($conn,$SQL_INSERT);
        if($res){
            header("location:form_lieux.php");
        }
