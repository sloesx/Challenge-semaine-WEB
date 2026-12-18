<?php
include('config/header.php');

$panier = array_slice($_SESSION['panier'] ?? [], 0, 5, true);
$_SESSION['panier'] = $panier;
?>
<title>Liste de Noël</title>
<div class="footer2 container w-100 my-5">
    <h2 class="mb-4">Votre liste de Noël</h2>

    <?php if (empty($panier)): ?>
        <div class="alert alert-info">
            Votre liste de Noël est vide. <a href="jouets.php">Retourner au catalogue de jouets</a>.
        </div>
    <?php else: ?>
        <?php
        require_once('config/db.php');

        $refs = implode(',', array_map('intval', array_keys($panier)));
        $sql = "SELECT * FROM jouet WHERE jouet_id IN ($refs)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Jouet</th>
                    <th>Nom</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($result as $article):
                    $ref = $article['jouet_id'];
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo $article['jouet_image']; ?>" class="card-img-top image-produit"
                                alt="<?php echo $article['jouet_nom']; ?>"
                                style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td><?php echo $article['jouet_nom']; ?></td>
                        <td>
                            <a href="panier_traitement.php?action=supprimer&jouet_id=<?php echo $ref; ?>"
                                class="btn btn-sm btn-danger">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-4">
            <a href="jouets.php" class="btn btn-secondary">Continuer à remplir le panier</a>
            <a href="lettre.php" class="btn btn-success">Panier fini</a>
        </div>
        <?php $pdo = null; ?>
    <?php endif; ?>
</div>

<?php include('config/footer.php'); ?>