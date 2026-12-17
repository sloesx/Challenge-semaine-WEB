<?php
session_start();
require_once('config/functions.php');

if (!isset($_SESSION['parent_email'])) {
    $_SESSION['apres_connexion'] = 'enfants.php';
    header('Location: connexion.php');
    exit;
}

require_once('config/db.php');
$stmt = $pdo->prepare("SELECT parent_id, parent_nom FROM parent WHERE parent_email = ?");
$stmt->execute([$_SESSION['parent_email']]);
$parent = $stmt->fetch(PDO::FETCH_ASSOC);

$id = (int) ($_GET['id'] ?? 0);
$prenom = '';
$nom = $parent['parent_nom'];
$naissance = '';
$erreur = '';

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM enfant WHERE enfant_id = ? AND parent_id = ?");
    $stmt->execute([$id, $parent['parent_id']]);
    $enfant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$enfant) {
        header('Location: enfants.php');
        exit;
    }

    $prenom = $enfant['enfant_prenom'];
    $nom = $enfant['enfant_nom'];
    $naissance = $enfant['enfant_date_naissance'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $naissance = $_POST['naissance'] ?? '';
    $date = DateTime::createFromFormat('Y-m-d', $naissance);

    if ($prenom === '' || $nom === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } elseif (!$date || $date->format('Y-m-d') !== $naissance || $naissance > date('Y-m-d')) {
        $erreur = "La date de naissance n'est pas valide.";
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE enfant SET enfant_prenom = ?, enfant_nom = ?, enfant_date_naissance = ? WHERE enfant_id = ? AND parent_id = ?");
            $stmt->execute([$prenom, $nom, $naissance, $id, $parent['parent_id']]);
            $_SESSION['succes'] = "La fiche de " . $prenom . " a été modifiée.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO enfant (enfant_prenom, enfant_nom, enfant_date_naissance, parent_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$prenom, $nom, $naissance, $parent['parent_id']]);
            $_SESSION['succes'] = $prenom . " a été ajouté.";
        }
        header('Location: enfants.php');
        exit;
    }
}

include('config/header.php');
?>
<title><?php echo $id > 0 ? 'Modifier un enfant' : 'Ajouter un enfant'; ?></title>
<main class="footer2 container w-100 my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 mb-4"><?php echo $id > 0 ? 'Modifier un enfant' : 'Ajouter un enfant'; ?></h2>

                    <?php if ($erreur != '') { ?>
                        <div class="alert alert-danger text-center"><?php echo h($erreur); ?></div>
                    <?php } ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input required type="text" maxlength="100" class="form-control" name="prenom" id="prenom"
                                value="<?php echo h($prenom); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input required type="text" maxlength="100" class="form-control" name="nom" id="nom"
                                value="<?php echo h($nom); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="naissance" class="form-label">Date de naissance</label>
                            <input required type="date" max="<?php echo date('Y-m-d'); ?>" class="form-control"
                                name="naissance" id="naissance" value="<?php echo h($naissance); ?>">
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="enfants.php" class="btn btn-outline-secondary">Annuler</a>
                            <button type="submit"
                                class="btn btn-success"><?php echo $id > 0 ? 'Enregistrer' : 'Ajouter'; ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('config/footer.php'); ?>