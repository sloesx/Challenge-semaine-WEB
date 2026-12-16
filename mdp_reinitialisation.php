<?php
session_start();
require_once('config/db.php');
require_once('config/functions.php');
$token = $_POST['token'] ?? $_GET['token'] ?? '';
$token_chiffre = hash('sha256', $token);
$sql = "SELECT parent_id FROM parent WHERE token_reset = ? AND token_expiration > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token_chiffre]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$client) {
    $_SESSION['erreur'] = "Ce lien est invalide ou a expiré. Veuillez recommencer la procédure de mot de passe oublié.";
    header('Location: connexion.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp = $_POST['mdp'];
    $mdp2 = $_POST['verif_mdp'];

    if ($mdp == '') {
        $erreur = "Veuillez saisir un mot de passe.";
    } else if ($mdp != $mdp2) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $mdp_chiffre = hash('sha256', $mdp);
        $sql = "UPDATE parent SET parent_mot_de_passe = ?, token_reset = NULL, token_expiration = NULL WHERE parent_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$mdp_chiffre, $client['parent_id']]);

        $_SESSION['succes'] = "Votre mot de passe a bien été modifié. Vous pouvez vous connecter.";
        header('Location: connexion.php');
        exit;
    }
}
include('config/header.php');
?>
<main class="container my-5">
    <h2 class="text-center mb-4">Choisir un nouveau mot de passe</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <?php if ($erreur != '') { ?>
                        <div class="alert alert-danger text-center"><?php echo h($erreur); ?></div>
                    <?php } ?>
                    <form action="mdp_reinitialisation.php" method="post">
                        <input type="hidden" name="token" value="<?php echo h($token); ?>">
                        <div class="mb-3">
                            <label for="mdp" class="form-label">Nouveau mot de passe</label>
                            <input required type="password" class="form-control" name="mdp" id="mdp">
                        </div>
                        <div class="mb-3">
                            <label for="verif_mdp" class="form-label">Confirmation</label>
                            <input required type="password" class="form-control" name="verif_mdp" id="verif_mdp">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Modifier mon mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('config/footer.php'); ?>