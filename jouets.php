<?php
include('config/header.php');
require_once('config/db.php');
$sql = "SELECT * FROM jouet";
$result = $pdo->query($sql);
?>
<header class="entete-page bg-light p-5 text-center">
    <h1 class="titre-principal">Notre Catalogue</h1>
    <p class="sous-titre">Retrouvez tous nos jouets dans ce catalogue !</p>
</header>
<main class="container contenu-page my-5">
    <div class="row liste-produits">
        <?php
        while ($produit = $result->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <div class="col-md-4 mb-4">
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