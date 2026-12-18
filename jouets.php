<?php
include('config/header.php');
require_once('config/db.php');
$recherche = trim($_GET['recherche'] ?? '');
$categorie = (int) ($_GET['categorie'] ?? 0);
$tranche = (int) ($_GET['tranche'] ?? 0);

$categories = $pdo->query("SELECT * FROM categorie ORDER BY categorie_libelle")->fetchAll(PDO::FETCH_ASSOC);
$tranches = $pdo->query("SELECT * FROM tranche_age ORDER BY age_min, age_max")->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM jouet
        JOIN categorie ON jouet.categorie_id = categorie.categorie_id
        JOIN tranche_age ON jouet.tranche_id = tranche_age.tranche_id
        WHERE 1 = 1";
$params = [];
if ($recherche !== '') {
    $sql .= " AND jouet_nom LIKE ?";
    $params[] = "%$recherche%";
}
if ($categorie > 0) {
    $sql .= " AND jouet.categorie_id = ?";
    $params[] = $categorie;
}
if ($tranche > 0) {
    $sql .= " AND jouet.tranche_id = ?";
    $params[] = $tranche;
}
$result = $pdo->prepare($sql);
$result->execute($params);
?>
<header class="entete-page p-5 text-center">
    <h1 class="titre-principal">Notre Catalogue</h1>
    <p class="sous-titre">Retrouvez tous nos jouets dans ce catalogue !</p>
    <title>Catalogue</title>
</header>
<main class="footer2 container w-100 contenu-page my-5">
    <form method="GET" action="jouets.php" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="search" name="recherche" class="form-control" placeholder="Nom du jouet"
                value="<?php echo htmlspecialchars($recherche); ?>">
        </div>
        <div class="col-md-3">
            <select name="categorie" class="form-select">
                <option value="0">Toutes les catégories</option>
                <?php foreach ($categories as $c) { ?>
                    <option value="<?php echo $c['categorie_id']; ?>" <?php if ($categorie == $c['categorie_id'])
                                                                            echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['categorie_libelle']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="tranche" class="form-select">
                <option value="0">Tous les âges</option>
                <?php foreach ($tranches as $t) { ?>
                    <option value="<?php echo $t['tranche_id']; ?>" <?php if ($tranche == $t['tranche_id'])
                                                                        echo 'selected'; ?>>
                        <?php echo htmlspecialchars($t['tranche_libelle']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn vert-header">Filtrer</button>
            <a href="jouets.php" class="btn btn-outline-secondary">Effacer</a>
        </div>
    </form>

    <?php if ($result->rowCount() === 0) { ?>
        <div class="alert alert-info">Aucun jouet ne correspond à ta recherche.</div>
    <?php } ?>

    <div class="row liste-produits">
        <?php
        while ($produit = $result->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <div class="col-md-4 mb-4 card-jouet">
                <div class="card carte-produit h-100 shadow-sm"><a href="jouet.php?id=<?php echo $produit['jouet_id']; ?>">
                        <img src="<?php echo $produit['jouet_image']; ?>" class="card-img-top image-produit"
                            alt="<?php echo $produit['jouet_nom']; ?>"
                            style="height: 250px; object-fit: contain; padding: 10px;">
                    </a>
                    <div class="card-body corps-carte d-flex flex-column">
                        <h5 class="card-title nom-produit">
                            <a href="jouet.php?id=<?php echo $produit['jouet_id']; ?>"
                                class="text-dark text-decoration-none">
                                <?php echo $produit['jouet_nom']; ?>
                            </a>
                        </h5>
                        <p class="small text-muted mb-2">
                            <?php echo htmlspecialchars($produit['categorie_libelle'] . ' · ' . $produit['tranche_libelle']); ?>
                        </p>
                        <p class="card-text description-produit flex-grow-1"><?php echo $produit['jouet_description']; ?>
                        </p>
                        <div class="mt-auto">
                            <a href="jouet.php?id=<?php echo $produit['jouet_id']; ?>"
                                class="btn btn-outline-secondary detailcss btn-sm w-50 mb-2">Voir les détails</a>
                            <form action="panier_traitement.php" method="POST">
                                <input type="hidden" name="action" value="ajouter">
                                <input type="hidden" name="jouet_id" value="<?php echo $produit['jouet_id']; ?>">
                                <div class="input-group">
                                    <button type="submit" class="btnajt btn btn-primary col-6">Ajouter</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</main>
<?php
$pdo = null;
?>
<?php include('config/footer.php'); ?>