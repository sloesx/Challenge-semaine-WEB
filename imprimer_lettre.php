<?php
session_start();
require_once('config/functions.php');

if (!isset($_SESSION['parent_email'])) {
    header('Location: connexion.php');
    exit;
}

require_once('config/db.php');

$stmt = $pdo->prepare("SELECT lettre.*, enfant.enfant_prenom
    FROM lettre
    JOIN enfant ON enfant.enfant_id = lettre.enfant_id
    JOIN parent ON parent.parent_id = enfant.parent_id
    WHERE lettre.lettre_id = ? AND parent.parent_email = ? AND lettre.lettre_date_envoi IS NOT NULL");
$stmt->execute([(int) ($_GET['lettre'] ?? 0), $_SESSION['parent_email']]);
$lettre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lettre) {
    http_response_code(404);
    exit('Lettre introuvable.');
}

$stmt = $pdo->prepare("SELECT jouet.jouet_nom, jouet.jouet_image
    FROM demande
    JOIN jouet ON jouet.jouet_id = demande.jouet_id
    WHERE demande.lettre_id = ?
    ORDER BY demande.demande_rang");
$stmt->execute([$lettre['lettre_id']]);
$jouets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma lettre au Père Noël</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body {
            margin: 0;
            font-family: Georgia, serif;
            font-size: 12pt;
            color: #2b2b2b;
        }

        .cadre {
            border: 5px solid #b3121f;
            padding: 2mm;
            -webkit-box-decoration-break: clone;
            box-decoration-break: clone;
        }

        .interieur {
            border: 2px solid #1f6b3a;
            padding: 8mm 10mm;
            -webkit-box-decoration-break: clone;
            box-decoration-break: clone;
        }

        .flocons {
            text-align: center;
            color: #1f6b3a;
            font-size: 16pt;
            letter-spacing: 8px;
        }

        h1 {
            text-align: center;
            color: #b3121f;
            font-size: 22pt;
            margin: 4mm 0 2mm;
        }

        .date {
            text-align: right;
            font-style: italic;
            font-size: 10pt;
        }

        .message {
            line-height: 1.5;
            margin: 5mm 0;
            overflow-wrap: anywhere;
        }

        h2 {
            color: #1f6b3a;
            font-size: 14pt;
            border-bottom: 2px dotted #b3121f;
            padding-bottom: 2mm;
            break-after: avoid;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        tr {
            break-inside: avoid;
        }

        td {
            padding: 2mm;
            border-bottom: 1px solid #e3d3b0;
            vertical-align: middle;
        }

        .rang {
            width: 12mm;
            color: #b3121f;
            font-weight: bold;
            font-size: 15pt;
        }

        .photo {
            width: 22mm;
        }

        .photo img {
            width: 18mm;
            height: 18mm;
            object-fit: contain;
        }

        .signature {
            text-align: right;
            margin-top: 8mm;
            font-style: italic;
            font-size: 14pt;
            break-inside: avoid;
        }

        .actions {
            text-align: center;
            margin: 15px;
        }

        .actions button {
            background: #b3121f;
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 12pt;
            cursor: pointer;
        }

        @media screen {
            .cadre {
                max-width: 180mm;
                margin: 0 auto 20px;
            }
        }

        @media print {
            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="actions">
        <button type="button" onclick="window.print()">Imprimer / Enregistrer en PDF</button>
    </div>

    <div class="cadre">
        <div class="interieur">

            <div class="flocons">❄ ★ ❄ ★ ❄</div>
            <h1>Ma lettre au Père Noël</h1>
            <p class="date">Envoyée le <?php echo date('d/m/Y', strtotime($lettre['lettre_date_envoi'])); ?></p>

            <p class="message">
                <?php
                $message = trim((string) $lettre['lettre_message']);
                echo $message !== '' ? nl2br(h($message)) : 'Cher Père Noël,';
                ?>
            </p>

            <h2>Mes souhaits, par ordre de préférence</h2>
            <table>
                <?php foreach ($jouets as $rang => $jouet) { ?>
                    <tr>
                        <td class="rang"><?php echo $rang + 1; ?>.</td>
                        <td class="photo"><img src="<?php echo h($jouet['jouet_image']); ?>" alt=""></td>
                        <td><?php echo h($jouet['jouet_nom']); ?></td>
                    </tr>
                <?php } ?>
            </table>

            <p class="signature">Joyeux Noël !<br><?php echo h($lettre['enfant_prenom']); ?></p>
        </div>
    </div>
</body>

</html>