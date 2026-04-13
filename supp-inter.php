<?php
require_once "config/database.php";

if(isset($_GET["idfiche"])){
    $id_fiche=$_GET["idfiche"];
}

if($id_fiche>0){
    $SQL_DELETE= "DELETE FROM intervenant WHERE id_inter=$id_fiche";
    print $SQL_DELETE;
    $delete=mysqli_query($conn,$SQL_DELETE);
}
if($delete){
    header("location:form_ajout.php?delete=succes");  
}else{
    print "Probleme";
}