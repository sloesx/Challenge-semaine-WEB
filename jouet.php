<?php include('config/header.php'); ?>
<style>
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
</style>
<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: jouets.php');
    exit;
}
$id_jouet = intval($_GET['id']);
require_once('config/db.php');
$sql = "SELECT * FROM jouet
        JOIN categorie ON jouet.categorie_id = categorie.categorie_id
        JOIN tranche_age ON jouet.tranche_id = tranche_age.tranche_id
        WHERE jouet_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_jouet]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (count($result) === 0) {
    echo "<main class='container my-5 text-center'>";
    echo "<h2>Jouet introuvable</h2>";
    echo "<a href='jouets.php' class='btn btn-primary mt-3'>Retour au catalogue</a>";
    echo "</main>";
    include('config/footer.php');
    exit;
}
$produit = $result[0];
?>
<title>Détail jouet</title>
</main>
<main class="container my-5">
    <div class="row">
        <div class="col-md-6 mb-4 text-center">
            <div class="card shadow-sm p-3">
                <img src="<?php echo $produit['jouet_image']; ?>" class="card-img-top image-produit"
                    alt="<?php echo $produit['jouet_nom']; ?>" class="img-fluid"
                    alt="<?php echo $produit['jouet_nom']; ?>" style="max-height: 400px; object-fit: contain;">
            </div>
        </div>
        <div class="col-md-6 d-flex flex-column justify-content-center">
            <h1 class="mb-3"><?php echo $produit['jouet_nom']; ?></h1>
            <p class="fw-bold">
                <?php echo htmlspecialchars($produit['categorie_libelle'] . ' · ' . $produit['tranche_libelle']); ?>
            </p>
            <p class="text-muted fs-5 mb-4"><?php echo $produit['jouet_description']; ?></p>
            <div class="d-inline-flex flex-column align-self-start gap-4">
                <form action="panier_traitement.php" method="POST">
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="jouet_id" value="<?php echo $produit['jouet_id']; ?>">
                    <button type="submit" class="btn btnajt btn-primary w-100">Ajouter</button>
                </form>
                <a href="jouets.php" class="btn btn-outline-secondary">&larr; Retour au catalogue</a>
            </div>
        </div>
    </div>
</main>
<?php
$pdo = null;
?>
<?php include('config/footer.php'); ?>