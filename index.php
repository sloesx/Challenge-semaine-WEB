<?php include('config/header.php'); ?>

<header class="bg-light p-5 text-center">
    <h1>Bienvenue !<?php if (isset($_SESSION['client_prenom'])) {
        echo ", " . htmlspecialchars($_SESSION['client_prenom']);
    } ?>
    </h1>
    <p></p>
</header>

<?php include('config/footer.php'); ?>