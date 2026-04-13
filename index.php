<?php
//json_encode transforme une variable PHP en un representation JSON pour être lu par JAVASCRIPT
//Prend une valeur PHP (tableau, objet) et la “encode” en JSON, c’est‑à‑dire qu’elle produit une chaîne au format JSON.

if (isset($_GET["action"])){
    switch($_GET["action"]){
        case 'logout':
           $message = "Au revoir et à jamais ✌️";
           break;

        case 'wrong':
            $message= "On se connait???🧐";
            break;

        default:
            $message= "Bienvenu sur la page";
            break;
    }
}else {
    $message="Bienvenue";
}
echo "<script type=\"text/javascript\">
        alert(" . json_encode($message) . ");
      </script>";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RH IMMO</title> <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <div class="main">
<img src="Image/Logo_RH_IMMO.jpg" alt=""class="logo">
    <form action="login.php" method="post"class="form"> 
        
        <span>Connexion</span>

        <input type="text" name="identifiant" id="" class="ident"placeholder="Identifiant">

        <input type="password" name="mdp" id="" class="mdp" placeholder="Mot de passe">

        <button type="submit"class="bouton connect">Se connecter</button>

    </form>
</div>
</body>

</html>