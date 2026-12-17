<?php
session_start();
require_once('config/functions.php');

if (!isset($_SESSION['parent_email'])) {
    $_SESSION['apres_connexion'] = 'enfants.php';
    header('Location: connexion.php');
    exit;
}

require_once('config/db.php');
$stmt = $pdo->prepare("SELECT enfant.*, lettre.lettre_id, lettre.lettre_date_envoi
    FROM enfant
    JOIN parent ON parent.parent_id = enfant.parent_id
    LEFT JOIN lettre ON lettre.enfant_id = enfant.enfant_id AND lettre.lettre_annee = ?
    WHERE parent.parent_email = ?
    ORDER BY enfant.enfant_date_naissance");
$stmt->execute([date('Y'), $_SESSION['parent_email']]);
$enfants = $stmt->fetchAll(PDO::FETCH_ASSOC);

$succes = $_SESSION['succes'] ?? '';
unset($_SESSION['succes']);

include('config/header.php');
?>
<title>Mes enfants</title>
<main class="footer2 container w-100 my-5">
    <h2 class="mb-4">Mes enfants</h2>

    <?php if ($succes != '') { ?>
        <div class="alert alert-success text-center"><?php echo h($succes); ?></div>
    <?php } ?>

    <a href="enfant.php" class="btn btn-danger mb-4">+ Ajouter un enfant</a>

    <?php if (empty($enfants)) { ?>
        <div class="card p-4 text-center">
            <h5>Aucun enfant pour le moment</h5>
            <p class="mb-0">Ajoutez votre premier enfant pour préparer sa lettre.</p>
        </div>
    <?php } ?>

    <div class="row g-3">
        <?php foreach ($enfants as $enfant) {
            $age = (new DateTime($enfant['enfant_date_naissance']))->diff(new DateTime('today'))->y;
            if ($enfant['lettre_id'] === null) {
                $etat = 'pas commencée';
                $couleur = 'text-bg-secondary';
                $bouton = 'Commencer la lettre';
            } elseif ($enfant['lettre_date_envoi'] === null) {
                $etat = 'brouillon';
                $couleur = 'text-bg-warning';
                $bouton = 'Continuer la lettre';
            } else {
                $etat = 'envoyée';
                $couleur = 'text-bg-success';
                $bouton = 'Suivre la lettre';
            }
            ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column gap-2">
                        <h4 class="mb-0"><?php echo h($enfant['enfant_prenom']); ?></h4>
                        <p class="mb-0"><?php echo $age; ?> ans</p>
                        <span class="badge rounded-pill align-self-start <?php echo $couleur; ?>">Lettre :
                            <?php echo $etat; ?></span>
                        <a href="lettre.php?enfant=<?php echo $enfant['enfant_id']; ?>"
                            class="btn vert-header mt-auto"><?php echo $bouton; ?></a>
                        <a href="enfant.php?id=<?php echo $enfant['enfant_id']; ?>"
                            class="btn btn-outline-secondary">Modifier</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</main>
<?php include('config/footer.php'); ?>