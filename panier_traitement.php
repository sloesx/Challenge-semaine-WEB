<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$_SESSION['panier'] = array_slice($_SESSION['panier'], 0, 5, true);

$action = $_POST['action'] ?? $_GET['action'] ?? null;
$ref = $_POST['jouet_id'] ?? $_GET['jouet_id'] ?? null;

if ($ref !== null) {
    $ref = (int) $ref;

    switch ($action) {
        case 'ajouter':
            // 1 exemplaire par jouet, 5 jouets maximum
            if (isset($_SESSION['panier'][$ref])) {
                $_SESSION['erreur_panier'] = "Ce jouet est déjà dans ta liste.";
            } elseif (count($_SESSION['panier']) >= 5) {
                $_SESSION['erreur_panier'] = "Tu ne peux pas choisir plus de 5 jouets.";
            } else {
                $_SESSION['panier'][$ref] = 1;
            }

            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['total' => array_sum($_SESSION['panier'])]);
                exit();
            }

            $retour = $_SERVER['HTTP_REFERER'] ?? 'jouets.php';
            header("Location: $retour");
            exit();

        case 'supprimer':
            if (isset($_SESSION['panier'][$ref])) {
                unset($_SESSION['panier'][$ref]);
            }
            header('Location: panier.php');
            exit();
    }
}

header('Location: jouets.php');
exit();