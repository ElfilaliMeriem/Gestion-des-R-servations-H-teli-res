<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once("index.php");
    session_start();
    if($_SESSION["n"]==="Admin" && $_SESSION["p"]==="admin"){
        $gr=new GestionReservationDAO();
        $c=$_GET["num"];
        $_SESSION["numchomber"]=$c;
        $chambre=$gr->Trouve($c);
    }else{
        header("location:Connecter.php");
    }
    ?>
    <ul>
        <li><?= $chambre->numéro ?></li>
        <li><?= $chambre->type ?></li>
        <li><?= $chambre->prix ?></li>
    </ul>
    <?php if($gr->EstDisponible($c)) :?>
    <form action="" method="POST">
        NOMBRE JOUR : <input type="number" name="numjour"><br></br>
        <input type="submit" value="Reserver" name="res">
    </form>
    <?php else:?>
        <p>Chambre occupée</p>
    <?php endif;?>
        <a href="GestionReservation.php">Reteurnir</a>
    <?php 
    if(isset($_POST["res"])){
        $idClient=$_SESSION["id"];
        $numchomber=$_SESSION["numchomber"];
        $numjour=$_POST["numjour"];
        $gr->Reserver($numchomber,$idClient,$numjour);
    }
    ?>
</body>
</html>