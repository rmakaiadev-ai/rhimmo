<?php
require_once "config/database.php";

$identifiant="";
$mdp="";

if (isset($_POST["identifiant"])&& !empty($_POST["identifiant"])){
    $identifiant=htmlspecialchars($_POST["identifiant"]);
} else{

}

if(isset($_POST["mdp"])&& !empty($_POST["mdp"])){
    $mdp=htmlspecialchars($_POST["mdp"]);
} else{
}
$SQL_SELECT= "SELECT * FROM admin WHERE identifiant='$identifiant' AND password='$mdp'";
print "$SQL_SELECT";
$res_login = mysqli_query($conn,$SQL_SELECT);
$nbtrouver= mysqli_num_rows($res_login);

if($nbtrouver==1){
$acces= mysqli_fetch_assoc($res_login);
session_start();
$_SESSION["Id_admin"]=$acces["Id_admin"];
$_SESSION["nom"]=$acces["nom"];
$_SESSION["identifiant"]=$acces["identifiant"];



header("location:dashbord.php?OK");
} else {
    header("location:index.php?action=wrong");
}
?>