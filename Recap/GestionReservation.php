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
    require_once("index.php");
    if(isset($_SESSION["id"])){
        $gr=new GestionReservationDAO();
    }else{
        header("location:Connecter.php");
    }
    if(isset($_POST["dec"])){
        session_destroy();
        header("location:Connecter.php");
    }?>
    
    <h2>GestionReservation</h2>
    <form action="" method="POST">
        Prix <input type="number" name="prix">
        <input type="submit" value="Chercher" name="btn">
    </form>
    <?php if(isset($_POST["btn"])):
        $prix=$_POST["prix"];
        $tab = $gr->Rechercher($prix);
    ?>
    <table border="1">
        <tr>
            <th>Numero Chambre</th>
            <th>Type Chambre</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
        <?php foreach($tab as $t):?>
        <tr>
            <td><?= $t[0] ?></td>
            <td><?= $t[1] ?></td>
            <td><?= $t[2] ?></td>
            <td><a href="InfoChambre.php?num=<?= $t[0] ?>">Select</a></td>
        </tr>
        <?php endforeach;?>
    </table><br>
    <?php else:?>
    <table border="1">
        <tr>
            <th>Numero Chambre</th>
            <th>Type Chambre</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
        <?php foreach($gr->ListChambre() as $c):?>
        <tr>
            <td><?= $c->numéro ?></td>
            <td><?= $c->type ?></td>
            <td><?= $c->prix ?></td>
            <td><a href="InfoChambre.php?num=<?= $c->numéro ?>">Select</a></td>
        </tr>
        <?php endforeach;?>
    </table><br>
    <?php endif; ?>
    <form action="" method="POST">
    <input type="submit" value="Déconnecté" name="dec">
    </form>
</body>
</html>