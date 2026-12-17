<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_en_cours = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
</head>

<body>
    <header class="p-3 mb-3 header-noel">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                    <li><a href="index.php" class="nav-link px-2 text-secondary <?php if ($page_en_cours == 'index.php') {
                        echo 'active';
                    } ?>">Accueil</a>
                    </li>
                    <li><a href="jouets.php" class="nav-link px-2 text-white <?php if ($page_en_cours == 'jouets.php') {
                        echo 'active';
                    } ?>">Jouets</a></li>
                    <li><a href=" lettre.php" class="nav-link px-2 text-white <?php if ($page_en_cours == 'lettre.php') {
                        echo 'active';
                    } ?>">Lettre</a>
                    </li>
                </ul>
                <div class="text-end">
                    <a href="panier.php" class="btn btn-outline-light me-2 position-relative">
                        <img src="./img/icones/png/rouge/64/stocks.png" alt="Panier" width="24" height="24">
                        <?php
                        $total_articles = isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0;
                        if ($total_articles > 0) {
                            echo '<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">'
                                . $total_articles . '</span>';
                        }
                        ?>
                    </a>
                </div>
                <div class="dropdown text-end">
                    <a href="#" class="d-block text-decoration-none dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <?php if (isset($_SESSION['parent_email'])) { ?>
                            <img src="./img/icones/png/xmas_pfp.png" alt="Profil" width="32" height="32"
                                class="rounded-circle">
                        <?php } else { ?>
                            <img src="./img/icones/png/default_pfp.png" alt="Profil" width="32" height="32"
                                class="rounded-circle">
                        <?php } ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (isset($_SESSION['parent_email'])) { ?>
                            <li><a class="dropdown-item" href="#">Profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <a class="dropdown-item <?php if ($page_en_cours == 'deconnexion.php') {
                                echo 'active';
                            } ?>" href="deconnexion.php">Se déconnecter</a>
                        <?php } else { ?>
                            <li><a class="dropdown-item <?php if ($page_en_cours == 'inscription.php') {
                                echo 'active';
                            } ?>" href="inscription.php">S'inscrire</a></li>
                            <li><a class="dropdown-item <?php if ($page_en_cours == 'connexion.php') {
                                echo 'active';
                            } ?>" href="connexion.php">Se connecter</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </header>
    <?php if (isset($_SESSION['erreur_panier'])) { ?>
        <div class="alert alert-warning text-center container">
                <?php
                echo htmlspecialchars($_SESSION['erreur_panier']);
                unset($_SESSION['erreur_panier']);
                ?>
        </div>
    <?php } ?>