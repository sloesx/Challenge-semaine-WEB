<?php
session_start();
require_once('config/functions.php');

$erreur = '';
$nom = '';
$prenom = '';
$email = '';
$telephone = '';
$adresse_postale = '';
$complement_adresse = '';
$code_postal = '';
$ville = '';
$pays = 'France';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $mdp = $_POST['mdp'];
    $mdp2 = $_POST['verif_mdp'];
    $email = $_POST['inputEmail'];
    $adresse_postale = $_POST['adresse_postale'];
    $complement_adresse = $_POST['complement_adresse'];
    $code_postal = $_POST['code_postal'];
    $ville = $_POST['ville'];
    $pays = $_POST['pays'];
    $telephone = $_POST['telephone'];

    if ($mdp != $mdp2) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } else {
        $mdp_chiffre = hash('sha256', $mdp);
        require_once('config/db.php');
        $sql = "SELECT parent_email FROM parent WHERE parent_email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $result = $stmt->fetch();

        if ($result) {
            $erreur = "Cette adresse email est déjà utilisée.";
        } else {
            $sql = "INSERT INTO parent (parent_nom, parent_prenom, parent_email, parent_mot_de_passe, parent_adresse_livraison, parent_complement_adresse, parent_code_postal, parent_ville, parent_pays, parent_telephone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $email, $mdp_chiffre, $adresse_postale, $complement_adresse, $code_postal, $ville, $pays, $telephone]);
            $pdo = null;
            $to = $email;
            $subject = "Bienvenue sur notre site! Inscription confirmée";
            $headers = "From: noreply@exemple.com\r\nContent-Type: text/plain; charset=UTF-8";
            $message = "Bonjour " . $prenom . ",\n\n";
            mail($to, $subject, $message, $headers);
            $_SESSION['parent_email'] = $email;
            $_SESSION['parent_prenom'] = $prenom;
            $_SESSION['succes'] = "Bienvenue " . htmlspecialchars($prenom) . ". Inscription confirmée !";
            $destination = $_SESSION['apres_connexion'] ?? 'index.php';
            unset($_SESSION['apres_connexion']);
            header('Location: ' . $destination);
            exit;
        }
    }
}

?>
<?php include('config/header.php'); ?>
<main class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h2 class="h4 mb-0 text-center">Créer un compte</h2>
                </div>
                <div class="card-body p-4">
                    <?php if ($erreur != '') { ?>
                        <div class="alert alert-danger text-center mb-3"><?php echo h($erreur); ?></div>
                    <?php } ?>
                    <form action="inscription.php" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input required type="text" class="form-control" name="nom" id="nom"
                                    placeholder="Votre nom" value="<?php echo h($nom); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input required type="text" class="form-control" name="prenom" id="prenom"
                                    placeholder="Votre prénom" value="<?php echo h($prenom); ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="inputEmail" class="form-label">Email</label>
                                <input required type="email" class="form-control" name="inputEmail" id="inputEmail"
                                    placeholder="votre@email.com" value="<?php echo h($email); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input required type="tel" class="form-control" name="telephone" id="telephone"
                                    placeholder="06 XX XX XX XX" value="<?php echo h($telephone); ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mdp" class="form-label">Mot de passe</label>
                                <input required type="password" class="form-control" name="mdp" id="mdp">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="verif_mdp" class="form-label">Confirmation</label>
                                <input required type="password" class="form-control" name="verif_mdp" id="verif_mdp">
                            </div>
                        </div>
                        <hr class="my-4">
                        <h5 class="mb-3">Adresse de livraison</h5>
                        <div class="mb-3">
                            <label for="adresse_postale" class="form-label">Adresse complète</label>
                            <input required type="text" class="form-control" id="adresse_postale" name="adresse_postale"
                                placeholder="N° et nom de rue..." value="<?php echo h($adresse_postale); ?>">
                        </div>
                        <div class="mb-3">
                            <label for="complement_adresse" class="form-label">Complément d'adresse (Facultatif)</label>
                            <input type="text" class="form-control" id="complement_adresse" name="complement_adresse"
                                placeholder="Bâtiment, étage, lieu-dit..."
                                value="<?php echo h($complement_adresse); ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="code_postal" class="form-label">Code Postal</label>
                                <input type="text" name="code_postal" placeholder="Ex: 75000" class="form-control"
                                    id="code_postal" maxlength="5" minlength="5" pattern="[0-9]{5}"
                                    title="Le code postal doit contenir exactement 5 chiffres" required
                                    value="<?php echo h($code_postal); ?>">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="ville" class="form-label">Ville</label>
                                <input required type="text" class="form-control" id="ville" name="ville"
                                    placeholder="Ex: Paris" value="<?php echo h($ville); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="pays" class="form-label">Pays</label>
                                <select required class="form-select" id="pays" name="pays">
                                    <?php foreach (liste_pays() as $p) { ?>
                                        <option value="<?php echo $p; ?>" <?php if ($pays == $p) {
                                               echo 'selected';
                                           } ?>>
                                     <?php echo $p; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 form-check mt-3">
                            <input required type="checkbox" class="form-check-input" id="cgu_check">
                            <label class="form-check-label" for="cgu_check">J'accepte les conditions générales</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Valider l'inscription</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('config/footer.php'); ?>