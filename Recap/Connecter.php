<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start();
    if(isset($_POST["bot"])){
        $nom=$_POST["nom"];
        $pass=$_POST["pass"];
        try{
            $db=new PDO("mysql:host=localhost;dbname=HotelDB","root","2011");
            $stm=$db->prepare("select * from CLIENT where NOM_CLIENT=? and PASSWORD=?");
            $stm->execute([$nom,$pass]);
            $tab = $stm->fetch();
        }catch(PDOException $e){
            echo "Error ".$e->getMessage();
        }
        if(count($tab)>0) {
            $_SESSION["n"]=$nom;
            $_SESSION["p"]=$pass;
            $_SESSION["id"]=$tab[0];
            header("location:GestionReservation.php");
        }
        else echo "error";
        if(isset($_POST["mot"])){
            setcookie("nom",$nom,time()+60*60*24);
            setcookie("password",$pass,time()+60*60*24);
        }
    }
    ?>
    <form action="Connecter.php" method="POST">
        Nom d'utilisateur: <input type="text" name="nom" value='<?=(isset($_COOKIE["nom"]))?$_COOKIE["nom"]:""?>'><br></br>
        Mot de passe: <input type="password" name="pass" value='<?=(isset($_COOKIE["password"]))?$_COOKIE["password"]:""?>'><br></br>
        <input type="checkbox" name="mot">Mémoriser le mot de passe <br></br>
        <input type="submit" value="Se connecte" name="bot">
    </form>
</body>
</html>