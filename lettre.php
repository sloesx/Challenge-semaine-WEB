<?php
session_start();
require_once('config/functions.php');

if (!isset($_SESSION['parent_email'])) {
    $_SESSION['apres_connexion'] = 'lettre.php';
    header('Location: connexion.php');
    exit;
}

require_once('config/db.php');
$stmt = $pdo->prepare("SELECT enfant.* FROM enfant JOIN parent ON parent.parent_id = enfant.parent_id WHERE parent.parent_email = ? ORDER BY enfant.enfant_date_naissance");
$stmt->execute([$_SESSION['parent_email']]);
$enfants = [];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $e) {
    $enfants[$e['enfant_id']] = $e;
}

$id = (int) ($_POST['enfant'] ?? $_GET['enfant'] ?? $_SESSION['enfant_id'] ?? 0);
if (!isset($enfants[$id])) {
    $id = (int) array_key_first($enfants);
}

$lettre = false;
$envoyee = false;
$message = '';

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM lettre WHERE enfant_id = ? AND lettre_annee = ?");
    $stmt->execute([$id, date('Y')]);
    $lettre = $stmt->fetch(PDO::FETCH_ASSOC);
    $envoyee = $lettre && $lettre['lettre_date_envoi'] !== null;
}

if ($id > 0 && !$envoyee) {
    $ancien = $_SESSION['enfant_id'] ?? null;

    if ($ancien !== $id) {
        if ($ancien !== null) {
            $_SESSION['paniers'][$ancien] = $_SESSION['panier'] ?? [];
        }

        if (isset($_SESSION['paniers'][$id])) {
            $_SESSION['panier'] = $_SESSION['paniers'][$id];
        } else {
            $sauvegarde = [];
            if ($lettre) {
                $stmt = $pdo->prepare("SELECT jouet_id FROM demande WHERE lettre_id = ? ORDER BY demande_rang");
                $stmt->execute([$lettre['lettre_id']]);
                foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $jouet) {
                    $sauvegarde[$jouet] = 1;
                }
            }
            if (!empty($sauvegarde)) {
                $_SESSION['panier'] = $sauvegarde;
            } elseif ($ancien !== null) {
                $_SESSION['panier'] = [];
            }
        }
        $_SESSION['enfant_id'] = $id;
    }

    $message = $_SESSION['messages'][$id] ?? ($lettre['lettre_message'] ?? '');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $message = trim($_POST['message'] ?? '');
        $_SESSION['messages'][$id] = $message;
        $jouets = array_keys($_SESSION['panier'] ?? []);

        foreach (['monter' => -1, 'descendre' => 1] as $bouton => $sens) {
            if (isset($_POST[$bouton])) {
                $position = array_search((int) $_POST[$bouton], $jouets);
                if ($position !== false && isset($jouets[$position + $sens])) {
                    $temp = $jouets[$position];
                    $jouets[$position] = $jouets[$position + $sens];
                    $jouets[$position + $sens] = $temp;
                }
            }
        }

        if (isset($_POST['retirer'])) {
            $jouets = array_values(array_diff($jouets, [(int) $_POST['retirer']]));
        }

        $_SESSION['panier'] = array_fill_keys(array_slice($jouets, 0, 5), 1);
        $action = $_POST['action'] ?? '';

        if ($action === 'envoyer' && empty($jouets)) {
            $_SESSION['erreur_lettre'] = "Ajoutez au moins un jouet avant d'envoyer la lettre.";
        } elseif ($action === 'brouillon' || $action === 'envoyer') {
            $pdo->beginTransaction();

            if ($lettre) {
                $lettre_id = $lettre['lettre_id'];
                $stmt = $pdo->prepare("UPDATE lettre SET lettre_message = ? WHERE lettre_id = ?");
                $stmt->execute([$message, $lettre_id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO lettre (lettre_annee, lettre_message, enfant_id) VALUES (?, ?, ?)");
                $stmt->execute([date('Y'), $message, $id]);
                $lettre_id = $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare("DELETE FROM demande WHERE lettre_id = ?");
            $stmt->execute([$lettre_id]);

            $stmt = $pdo->prepare("INSERT INTO demande (demande_rang, lettre_id, jouet_id) VALUES (?, ?, ?)");
            foreach (array_keys($_SESSION['panier']) as $i => $jouet) {
                $stmt->execute([$i + 1, $lettre_id, $jouet]);
            }

            if ($action === 'envoyer') {
                $stmt = $pdo->prepare("UPDATE lettre SET lettre_date_envoi = NOW() WHERE lettre_id = ?");
                $stmt->execute([$lettre_id]);
                $_SESSION['panier'] = [];
                unset($_SESSION['enfant_id'], $_SESSION['paniers'][$id], $_SESSION['messages'][$id]);
                $_SESSION['succes_lettre'] = "La lettre a bien été envoyée au Père Noël.";
            } else {
                $_SESSION['succes_lettre'] = "Brouillon enregistré.";
            }

            $pdo->commit();
        }

        header('Location: lettre.php?enfant=' . $id);
        exit;
    }
}

$liste = [];

if ($envoyee) {
    $stmt = $pdo->prepare("SELECT jouet.jouet_nom, jouet.jouet_image, etat.etat_libelle, etat.etat_ordre
        FROM demande
        JOIN jouet ON jouet.jouet_id = demande.jouet_id
        JOIN etat ON etat.etat_id = demande.etat_id
        WHERE demande.lettre_id = ?
        ORDER BY demande.demande_rang");
    $stmt->execute([$lettre['lettre_id']]);
    $liste = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $etapes = $pdo->query("SELECT * FROM etat WHERE etat_libelle NOT LIKE 'Refus%' ORDER BY etat_ordre")->fetchAll(PDO::FETCH_ASSOC);
} elseif ($id > 0 && !empty($_SESSION['panier'])) {
    $refs = implode(',', array_map('intval', array_keys($_SESSION['panier'])));
    $noms = [];
    foreach ($pdo->query("SELECT * FROM jouet WHERE jouet_id IN ($refs)")->fetchAll(PDO::FETCH_ASSOC) as $j) {
        $noms[$j['jouet_id']] = $j;
    }
    foreach (array_keys($_SESSION['panier']) as $ref) {
        if (isset($noms[$ref])) {
            $liste[] = $noms[$ref];
        }
    }
}

$succes = $_SESSION['succes_lettre'] ?? '';
$erreur = $_SESSION['erreur_lettre'] ?? '';
unset($_SESSION['succes_lettre'], $_SESSION['erreur_lettre']);

include('config/header.php');
?>
<title>Ma lettre au Père Noël</title>
<main class="footer2 container w-100 my-5">
    <h2 class="mb-4">Ma lettre au Père Noël</h2>

    <?php if ($succes != '') { ?>
        <div class="alert alert-success"><?php echo h($succes); ?></div>
    <?php } ?>
    <?php if ($erreur != '') { ?>
        <div class="alert alert-danger"><?php echo h($erreur); ?></div>
    <?php } ?>

    <?php if (empty($enfants)) { ?>
        <div class="alert alert-info">Ajoutez d'abord un enfant. <a href="enfant.php">Ajouter un enfant</a></div>
    <?php } else { ?>
        <form method="GET" class="row g-2 align-items-end mb-4">
            <div class="col-md-4">
                <label for="enfant" class="form-label">Lettre de</label>
                <select name="enfant" id="enfant" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($enfants as $e) { ?>
                        <option value="<?php echo $e['enfant_id']; ?>" <?php if ($e['enfant_id'] == $id)
                               echo 'selected'; ?>>
                            <?php echo h($e['enfant_prenom']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </form>

        <?php if ($envoyee) { ?>
            <div class="card p-3 mb-3">
                <strong>Envoyée le <?php echo date('d/m/Y', strtotime($lettre['lettre_date_envoi'])); ?></strong>
                <p class="mb-0"><?php echo nl2br(h($lettre['lettre_message'])); ?></p>
                <a href="imprimer_lettre.php?lettre=<?php echo (int) $lettre['lettre_id']; ?>"
                    class="btn btn-danger align-self-start mt-3" target="_blank">
                    Version imprimable (PDF)
                </a>
            </div>

            <?php foreach ($liste as $rang => $jouet) {
                $refuse = strpos($jouet['etat_libelle'], 'Refus') === 0;
                ?>
                <div class="card p-3 mb-3">
                    <h5><?php echo ($rang + 1) . '. ' . h($jouet['jouet_nom']); ?></h5>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($refuse) { ?>
                            <span class="badge text-bg-danger p-2">✕ <?php echo h($jouet['etat_libelle']); ?></span>
                        <?php } else { ?>
                            <?php foreach ($etapes as $etape) {
                                $faite = $etape['etat_ordre'] <= $jouet['etat_ordre'];
                                ?>
                                <span class="badge p-2 <?php echo $faite ? 'text-bg-success' : 'text-bg-light border'; ?>">
                                    <?php echo ($faite ? '✓ ' : '○ ') . h($etape['etat_libelle']); ?>
                                </span>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <form method="POST" action="lettre.php">
                <input type="hidden" name="enfant" value="<?php echo $id; ?>">

                <div class="card p-3 mb-3">
                    <label for="message" class="form-label">Message au Père Noël</label>
                    <textarea name="message" id="message" rows="4" maxlength="2000" class="form-control"
                        placeholder="Cher Père Noël..."><?php echo h($message); ?></textarea>
                </div>

                <div class="card p-3 mb-3">
                    <h5>Mes jouets par préférence (<?php echo count($liste); ?>/5)</h5>

                    <?php if (empty($liste)) { ?>
                        <p class="mb-0">Aucun jouet choisi pour le moment.</p>
                    <?php } ?>

                    <?php foreach ($liste as $rang => $jouet) { ?>
                        <div class="d-flex flex-wrap align-items-center gap-2 border-top py-2">
                            <strong><?php echo $rang + 1; ?>.</strong>
                            <img src="<?php echo h($jouet['jouet_image']); ?>" alt="" width="50" height="50"
                                style="object-fit: contain;">
                            <span class="flex-grow-1"><?php echo h($jouet['jouet_nom']); ?></span>
                            <button type="submit" name="monter" value="<?php echo $jouet['jouet_id']; ?>"
                                class="btn btn-outline-secondary" aria-label="Monter" <?php if ($rang == 0)
                                    echo 'disabled'; ?>>↑</button>
                            <button type="submit" name="descendre" value="<?php echo $jouet['jouet_id']; ?>"
                                class="btn btn-outline-secondary" aria-label="Descendre" <?php if ($rang == count($liste) - 1)
                                    echo 'disabled'; ?>>↓</button>
                            <button type="submit" name="retirer" value="<?php echo $jouet['jouet_id']; ?>"
                                class="btn btn-danger">Retirer</button>
                        </div>
                    <?php } ?>

                    <?php if (count($liste) < 5) { ?>
                        <a href="jouets.php" class="btn vert-header align-self-start mt-2">Ajouter des jouets</a>
                    <?php } ?>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="action" value="brouillon" class="btn btn-outline-secondary">Enregistrer le
                        brouillon</button>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#confirmation" <?php if (empty($liste))
                        echo 'disabled'; ?>>Envoyer</button>
                </div>

                <div class="modal fade" id="confirmation" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Envoyer la lettre ?</h5>
                            </div>
                            <div class="modal-body">Après l'envoi, la lettre ne sera plus modifiable.</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" name="action" value="envoyer" class="btn btn-success">Oui,
                                    envoyer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        <?php } ?>
    <?php } ?>
</main>
<?php include('config/footer.php'); ?>