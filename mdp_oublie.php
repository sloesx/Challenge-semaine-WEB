<?php include('config/header.php'); ?>
<main class="footer2 container w-100 contenu-page my-5">
    <h2 class="titre-section text-center mb-4">Réinitialiser le mot de passe</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card carte-formulaire shadow-sm">
                <div class="card-body corps-carte p-4">
                    <?php if (isset($_SESSION['erreur'])) { ?>
                        <div class="alert alert-danger text-center mb-3">
                            <?php
                            echo $_SESSION['erreur'];
                            unset($_SESSION['erreur']);
                            ?>
                        </div>
                    <?php } ?>
                    <form action="mdp_traitement.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label etiquette-champ">Email :</label>
                            <input required type="email" class="form-control champ-saisie" name="email" id="email"
                                placeholder="nom@exemple.com">
                        </div>
                        <button type="submit" class="btn btn-primary bouton-envoyer w-100">Réinitialiser le mot de
                            passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include('config/footer.php'); ?>