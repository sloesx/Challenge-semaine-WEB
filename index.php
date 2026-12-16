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
    <section class="hero">
        <div class="hero-contenu">
            <h1>Bienvenue !</h1>
            <h2>Écris ta lettre au Père Noël</h2>
            <p>Choisis jusqu'à 5 jouets dans le catalogue des lutins, envoie ta lettre, puis suis la fabrication de tes
                cadeaux jusqu'au traîneau.</p>
            <a href="lettre.php" class="btn btn-danger boutonsindex">Écrire ma lettre</a>
            <a href="jouets.php" class="btn btn-outline-light boutonsindex">Voir le catalogue</a>
        </div>
        <div>
            <img src="img/fond-vert/eren_christmas.jpeg" class="imghero" alt="Image de noël">
        </div>
    </section>
    <div>
        <section class="py-5 dessousindex">
            <div class="container">
                <h2 class="text-center">Comment ça marche ?</h2>
                <p class="text-center mb-5">Trois étapes, et les lutins s'occupent du reste.</p>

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
                <div class="row row-cols-1 row-cols-md-3 g-4">

                    <div class="col">
                        <div class="card h-100 rounded-4 p-4 text-start etape">
                            <div
                                class="pastille pastille-rouge rounded-circle d-flex align-items-center justify-content-center mb-3">
                                <img src="img/icones/svg/vert/cadeau.svg" alt="" width="28" height="28">
                            </div>
                            <p class="etape-num small fw-bold text-uppercase mb-2">Étape 1</p>
                            <h3 class="card-title">Choisis tes jouets</h3>
                            <p class="card-text">Parcours le catalogue par catégorie ou par âge et garde jusqu'à 5
                                jouets.</p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 rounded-4 p-4 text-start etape">
                            <div
                                class="pastille pastille-vert rounded-circle d-flex align-items-center justify-content-center mb-3">
                                <img src="img/icones/svg/vert/enveloppe.svg" alt="" width="28" height="28">
                            </div>
                            <p class="etape-num small fw-bold text-uppercase mb-2">Étape 2</p>
                            <h3 class="card-title">Envoie ta lettre</h3>
                            <p class="card-text">Classe tes jouets, écris un petit mot au Père Noël et envoie. Ta lettre
                                part tout droit au Pôle Nord.</p>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 rounded-4 p-4 text-start etape">
                            <div
                                class="pastille pastille-or rounded-circle d-flex align-items-center justify-content-center mb-3">
                                <img src="img/icones/svg/vert/etoile.svg" alt="" width="28" height="28">
                            </div>
                            <p class="etape-num small fw-bold text-uppercase mb-2">Étape 3</p>
                            <h3 class="card-title">Suis la fabrication</h3>
                            <p class="card-text">Validé, en fabrication, emballé, dans le traîneau : vois où en est
                                chaque cadeau.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </div>

    <?php include('config/footer.php'); ?>
</body>

</html>