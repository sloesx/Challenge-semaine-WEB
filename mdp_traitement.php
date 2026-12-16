<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mdp_oublie.php');
    exit;
}

session_start();
$email = $_POST['email'];
if (empty($email)) {
    die("Veuillez remplir l'email.");
}
require_once('config/db.php');
$sql = "SELECT * FROM parent WHERE parent_email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (count($result) == 0) {
    $_SESSION['erreur'] = "Aucun compte n'a été trouvé pour cette adresse e-mail.";
    header('Location: mdp_oublie.php');
    exit;
} else {
    $utilisateur = $result[0];

    $token = bin2hex(random_bytes(32));
    $token_chiffre = hash('sha256', $token);
    $sql = "UPDATE parent SET token_reset = ?, token_expiration = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE parent_email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token_chiffre, $email]);
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        $protocole = 'https';
    } else {
        $protocole = 'http';
    }
    $dossier = rtrim(dirname($_SERVER['PHP_SELF']), '/');
    $lien = $protocole . '://' . $_SERVER['HTTP_HOST'] . $dossier . '/mdp_reinitialisation.php?token=' . $token;

    $to = $email;
    $subject = "Réinitialisation de votre mot de passe";
    $message = "Bonjour " . $utilisateur['client_prenom'] . ",\n\n"
        . "Vous avez demandé à réinitialiser votre mot de passe sur The Pump Room.\n"
        . "Cliquez sur le lien ci-dessous pour choisir un nouveau mot de passe (valable 1 heure) :\n\n"
        . $lien . "\n\n"
        . "Si vous n'avez pas effectué cette demande, veuillez ignorer cet email.\n\n"
        . "À très bientôt sur notre site !\n"
        . "L'équipe The Pump Room";

    $headers = "From: no-reply@thepumproom.fr\r\n" .
        "Reply-To: support@thepumproom.fr\r\n" .
        "MIME-Version: 1.0\r\n" .
        "Content-Type: text/plain; charset=utf-8\r\n" .
        "X-Mailer: PHP/" . phpversion();

    mail($to, $subject, $message, $headers);
    $_SESSION['succes'] = "Un e-mail contenant un lien de réinitialisation (valable 1 heure) vous a été envoyé.";
    header('Location: index.php');
    exit;
}
?>