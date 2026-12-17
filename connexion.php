<?php
session_start();
require_once('config/functions.php');

$erreur = '';
$succes = $_SESSION['succes'] ?? '';
$email = '';
if (isset($_SESSION['erreur'])) {
    $erreur = $_SESSION['erreur'];
}
unset($_SESSION['erreur'], $_SESSION['succes']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pw_saisi = $_POST['password'] ?? '';

    if (empty($email) || empty($pw_saisi)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        require_once('config/db.php');
        $stmt = $pdo->prepare("SELECT * FROM parent WHERE parent_email = ? AND parent_mot_de_passe = ?");
        $stmt->execute([$email, hash('sha256', $pw_saisi)]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$utilisateur) {
            $erreur = "Adresse email ou mot de passe incorrect.";
        } else {
            $_SESSION['parent_email'] = $utilisateur['parent_email'];
            $_SESSION['parent_prenom'] = $utilisateur['parent_prenom'];
            $destination = $_SESSION['apres_connexion'] ?? 'index.php';
            unset($_SESSION['apres_connexion']);
            header('Location: ' . $destination);
            exit;
        }
    }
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
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Connexion parent</title>
</head>

<body class="footer2 bg-lime">
    <?php include('config/header.php'); ?>

    <div class="modal modal-sheet position-static d-block bg-dark p-4 py-md-5 z-0" tabindex="-1" role="dialog"
        id="modalSignin">
        <div class="modal-dialog">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header p-5 pb-4 border-bottom-0">
                    <h1 class="fw-bold mb-0 fs-2">Veuillez vous connecter</h1>
                </div>
                <div class="modal-body p-5 pt-0">
                    <?php if ($succes != '') { ?>
                        <div class="alert alert-success text-center"><?php echo h($succes); ?></div>
                    <?php } ?>
                    <?php if ($erreur != '') { ?>
                        <div class="alert alert-danger text-center"><?php echo h($erreur); ?></div>
                    <?php } ?>

                    <form method="POST" action="connexion.php">
                        <div class="form-floating mb-3">
                            <input required type="email" name="email" class="form-control rounded-3" id="floatingInput"
                                placeholder="name@example.com" value="<?php echo h($email); ?>">
                            <label for="floatingInput">Adresse e-mail</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input required type="password" name="password" class="form-control rounded-3" id="password"
                                placeholder="Mot de passe">
                            <label for="password">Mot de passe</label>
                        </div>
                        <button type="submit" class="btn btn-primary bouton-envoyer w-100">Se connecter</button>
                        <a class="btn btn-link bouton-lien" href="mdp_oublie.php">Mot de passe oublié</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include('config/footer.php'); ?>
</body>

</html>