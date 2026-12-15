<?php include('config/header.php'); ?>
<?php require_once('config/db.php'); ?>

<!DOCTYPE html>
<html lang="fr">

<body>
    <?php if (isset($_SESSION['succes'])) { ?>
        <div class="alert alert-success text-center mb-4 shadow-sm">
            <?php
            echo $_SESSION['succes'];
            unset($_SESSION['succes']);
            ?>
        </div>
    <?php } ?>
    </div>
    <div class="hero">
        <h1>Ecris ta lettre au Père Noël</h1>
        <p>Choisis jusqu'à 5 jouets dans le catalogue des lutins, envoie ta lettre, puis suis la fabrication de tes cadeaux jusqu'au traîneau.</p>
        <div class="d-grid gap-2 d-md-block ">
            <button class="btn btn-danger boutonsindex" type="button">Ecrire ma lettre</button>
            <button class="btn btn-primary boutonsindex" type="button">Voir le catalogue</button>
        </div>
    </div>

    <p>test</p>

<header class="bg-light p-5 text-center">
    <h1>Bienvenue !<?php if (isset($_SESSION['client_prenom'])) {
        echo ", " . htmlspecialchars($_SESSION['client_prenom']);
    } ?>
    </h1>
    <p></p>
</header>

<<<<<<< HEAD
    <?php include('config/footer.php'); ?>
</body>

</html>
=======
<?php include('config/footer.php'); ?>
>>>>>>> c54d750f4e9ad5680fc8b30a2998285bf96d0cf9
