<?php
session_start();
require_once('config/functions.php');

$erreur = '';
$succes = '';
$email = '';
if (isset($_SESSION['erreur'])) {
    $erreur = $_SESSION['erreur'];
    unset($_SESSION['erreur']);
}
if (isset($_SESSION['succes'])) {
    $succes = $_SESSION['succes'];
    unset($_SESSION['succes']);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pw_saisi = $_POST['password'];

    if (empty($email) || empty($pw_saisi)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        $mdp_chiffre = hash('sha256', $pw_saisi);
        require_once('config/db.php');
        $sql = "SELECT * FROM parent WHERE parent_email = ? AND parent_mot_de_passe = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $mdp_chiffre]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($result) == 0) {
            $erreur = "Adresse email ou mot de passe incorrect.";
        } else {
            $utilisateur = $result[0];
            $_SESSION['parent_email'] = $utilisateur['parent_email'];
            $_SESSION['parent_prenom'] = $utilisateur['parent_prenom'];
            $destination = $_SESSION['apres_connexion'] ?? 'index.php';
            unset($_SESSION['apres_connexion']);
            header('Location: ' . $destination);
            exit;
        }
    }
}

include('config/header.php');
?>
<main class="container contenu-page my-5">
    <h2 class="titre-section text-center mb-4">Se connecter</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card carte-formulaire shadow-sm">
                <div class="card-body corps-carte p-4">
                    <?php if ($succes != '') { ?>
                        <div class="alert alert-success text-center mb-3"><?php echo h($succes); ?></div>
                    <?php } ?>
                    <?php if ($erreur != '') { ?>
                        <div class="alert alert-danger text-center mb-3"><?php echo h($erreur); ?></div>
                    <?php } ?>
                    <form action="connexion.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label etiquette-champ">Email :</label>
                            <input required type="email" class="form-control champ-saisie" name="email" id="email"
                                placeholder="nom@exemple.com" value="<?php echo h($email); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label etiquette-champ">Mot de Passe :</label>
                            <input required type="password" class="form-control champ-saisie" name="password"
                                id="password" placeholder="Entrez votre mot de passe">
                        </div>
                        <button type="submit" class="btn btn-primary bouton-envoyer w-100">Se connecter</button>
                        <a class="btn btn-link bouton-lien" href="mdp_oublie.php">Mot de passe oublié</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('config/footer.php'); ?>