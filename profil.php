<?php
session_start();
require_once('config/functions.php');

if (!isset($_SESSION['parent_email'])) {
    $_SESSION['apres_connexion'] = 'profil.php';
    header('Location: connexion.php');
    exit;
}

require_once('config/db.php');
$stmt = $pdo->prepare("SELECT * FROM parent WHERE parent_email = ?");
$stmt->execute([$_SESSION['parent_email']]);
$parent = $stmt->fetch(PDO::FETCH_ASSOC);

$champs = [
    'parent_prenom' => ['Prénom', 'text', true],
    'parent_nom' => ['Nom', 'text', true],
    'parent_email' => ['Email', 'email', true],
    'parent_telephone' => ['Téléphone', 'tel', true],
    'parent_adresse_livraison' => ['Adresse', 'text', true],
    'parent_complement_adresse' => ["Complément d'adresse", 'text', false],
    'parent_code_postal' => ['Code postal', 'text', true],
    'parent_ville' => ['Ville', 'text', true]
];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($champs as $nom => $champ) {
        $parent[$nom] = trim($_POST[$nom] ?? '');
        if ($champ[2] && $parent[$nom] === '') {
            $erreur = "Veuillez remplir tous les champs obligatoires.";
        }
    }
    $parent['parent_pays'] = $_POST['parent_pays'] ?? 'France';
    $actuel = $_POST['mdp_actuel'] ?? '';
    $nouveau = $_POST['mdp'] ?? '';
    $verif = $_POST['verif_mdp'] ?? '';
    $mot_de_passe = $parent['parent_mot_de_passe'];

    $stmt = $pdo->prepare("SELECT parent_id FROM parent WHERE parent_email = ? AND parent_id <> ?");
    $stmt->execute([$parent['parent_email'], $parent['parent_id']]);

    if ($erreur === '' && !filter_var($parent['parent_email'], FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } elseif ($erreur === '' && $stmt->fetch()) {
        $erreur = "Cette adresse email est déjà utilisée.";
    } elseif ($erreur === '' && ($nouveau !== '' || $parent['parent_email'] !== $_SESSION['parent_email']) && hash('sha256', $actuel) !== $mot_de_passe) {
        $erreur = "Saisissez votre mot de passe actuel pour changer l'email ou le mot de passe.";
    } elseif ($erreur === '' && $nouveau !== $verif) {
        $erreur = "Les nouveaux mots de passe ne correspondent pas.";
    }

    if ($erreur === '') {
        if ($nouveau !== '') {
            $mot_de_passe = hash('sha256', $nouveau);
        }
        $valeurs = [];
        foreach ($champs as $nom => $champ) {
            $valeurs[] = $parent[$nom];
        }
        array_push($valeurs, $parent['parent_pays'], $mot_de_passe, $parent['parent_id']);

        $colonnes = implode(' = ?, ', array_keys($champs));
        $stmt = $pdo->prepare("UPDATE parent SET $colonnes = ?, parent_pays = ?, parent_mot_de_passe = ? WHERE parent_id = ?");
        $stmt->execute($valeurs);

        $_SESSION['parent_email'] = $parent['parent_email'];
        $_SESSION['parent_prenom'] = $parent['parent_prenom'];
        $_SESSION['succes_profil'] = "Vos informations ont été modifiées.";
        header('Location: profil.php');
        exit;
    }
}

$succes = $_SESSION['succes_profil'] ?? '';
unset($_SESSION['succes_profil']);

include('config/header.php');
?>
<title>Mon profil</title>
<main class="footer2 container w-100 my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h2 class="h4 mb-4">Mon profil</h2>

                <?php if ($succes != '') { ?>
                    <div class="alert alert-success"><?php echo h($succes); ?></div>
                <?php } ?>
                <?php if ($erreur != '') { ?>
                    <div class="alert alert-danger"><?php echo h($erreur); ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="row">
                        <?php foreach ($champs as $nom => $champ) { ?>
                            <div class="col-md-6 mb-3">
                                <label for="<?php echo $nom; ?>" class="form-label"><?php echo h($champ[0]); ?></label>
                                <input type="<?php echo $champ[1]; ?>" class="form-control" name="<?php echo $nom; ?>" id="<?php echo $nom; ?>" value="<?php echo h($parent[$nom]); ?>" <?php if ($champ[2]) echo 'required'; ?>>
                            </div>
                        <?php } ?>
                        <div class="col-md-6 mb-3">
                            <label for="parent_pays" class="form-label">Pays</label>
                            <select class="form-select" name="parent_pays" id="parent_pays">
                                <?php foreach (liste_pays() as $p) { ?>
                                    <option value="<?php echo $p; ?>" <?php if ($parent['parent_pays'] == $p) echo 'selected'; ?>><?php echo $p; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <p>Pour changer l'email ou le mot de passe, saisissez le mot de passe actuel.</p>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="mdp_actuel" class="form-label">Mot de passe actuel</label>
                            <input type="password" class="form-control" name="mdp_actuel" id="mdp_actuel">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mdp" class="form-label">Nouveau</label>
                            <input type="password" class="form-control" name="mdp" id="mdp">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="verif_mdp" class="form-label">Confirmation</label>
                            <input type="password" class="form-control" name="verif_mdp" id="verif_mdp">
                        </div>
                    </div>
                    <button type="submit" class="btn vert-header w-100">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include('config/footer.php'); ?>
