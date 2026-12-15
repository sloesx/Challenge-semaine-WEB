<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link rel="stylesheet" type="text/css" href="css/header.css" />
    <script src="js/bootstrap.bundle.min.js"></script>
    <title>Connexion parent</title>
</head>

<body class="bg-lime">
    <?php include 'config/header.php'; ?>
    <div class="modal modal-sheet position-static d-block bg-dark p-4 py-md-5" tabindex="-1" role="dialog"
        id="modalSignin">
        <div class="modal-dialog">
            <div class="modal-content rounded-4 shadow">
                <div class="modal-header p-5 pb-4 border-bottom-0">
                    <h1 class="fw-bold mb-0 fs-2">Veuillez vous connecter</h1>
                </div>
                <div class="modal-body p-5 pt-0">
                    <form method="POST" action="connexion.php">
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control rounded-3"
                                id="floatingInput" placeholder="name@example.com">
                            <label for="floatingInput">Adresse e-mail</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="password" name="password" class="form-control rounded-3"
                                id="floatingPassword" placeholder="Password">
                            <label for="floatingPassword">Mot de passe</label>
                        </div>
                        <div class="text-end mb-3">
                            <a href="mdp_oublie.php" class="small">Mot de passe oublié ?</a>
                        </div>
                        <button class="w-100 mb-2 btn btn-lg rounded-3 btn-primary" type="submit">Se connecter</button>
                        <small class="text-body-secondary">Ou alors, créez votre compte ci-dessous</small>
                        <a href="inscription.php" class="w-100 mb-2 btn btn-lg rounded-3 btn-warning">Créer votre compte</a>
                        <small class="text-body-secondary">En cliquant sur se connecter, vous acceptez les termes.</small>
                        <hr class="my-4">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'config/footer.php'; ?>
</body>

</html>