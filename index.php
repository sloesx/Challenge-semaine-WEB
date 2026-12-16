<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="style2.css">
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Accueil</title>
</head>

<body>
    <?php include('config/header.php'); ?>

    <?php if (isset($_SESSION['succes'])) { ?>
        <div class="alert alert-success text-center mb-4 shadow-sm">
            <?php
            echo htmlspecialchars($_SESSION['succes']);
            unset($_SESSION['succes']);
            ?>
        </div>
    <?php } ?>

    <div class="hero">
        <h1>Ecris ta lettre au Père Noël</h1>
        <p>Choisis jusqu'à 5 jouets dans le catalogue des lutins, envoie ta lettre, <br> puis suis la fabrication de tes
            cadeaux jusqu'au traîneau.</p>
        <div class="d-grid gap-2 d-md-block">
            <button class="btn btn-danger boutonsindex" type="button" href="lettre.php">Ecrire ma lettre</button>
            <button class="btn btn-primary boutonsindex" type="button" href="jouets.php">Voir le catalogue</button>
        </div>
    </div>

    <header class="bg-light p-5 text-center">
        <h1>Bienvenue<?php if (isset($_SESSION['parent_prenom'])) {
            echo ", " . htmlspecialchars($_SESSION['parent_prenom']);
        } ?> !</h1>
    </header>
    <div class="hero">
        <h1>Compteur jusqu'à Noël</h1>
        <div class="timebox">
            <div class="time">
                <h2 id="days">00</h2>
                <p>Days</p>
            </div>
            <div class="time">
                <h2 id="hours">00</h2>
                <p>Hours</p>
            </div>
            <div class="time">
                <h2 id="minutes">00</h2>
                <p>Minutes</p>
            </div>
            <div class="time">
                <h2 id="seconds">00</h2>
                <p>Seconds</p>
            </div>
        </div>
    </div>

    <script src="script.js"></script>

    <?php include('config/footer.php'); ?>
</body>

</html>