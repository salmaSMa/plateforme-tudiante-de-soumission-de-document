<?php
require_once __DIR__ . '/db.php';

$user = require_student();
$stmt = db()->prepare('SELECT * FROM fichiers WHERE etudiant_id = :id ORDER BY date_upload DESC');
$stmt->execute(['id' => $user['id']]);
$files = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace Etudiant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <strong>Espace Etudiant</strong>
    <nav>
        <a href="generate_pdf.php">PDF recapitulatif</a>
        <a href="logout.php">Deconnexion</a>
    </nav>
</header>
<main class="layout">
    <section class="panel">
        <h1>Bonjour <?= e($user['nom']) ?></h1>
        <?php if ($message = flash('success')): ?><p class="alert success"><?= e($message) ?></p><?php endif; ?>
        <?php if ($message = flash('error')): ?><p class="alert error"><?= e($message) ?></p><?php endif; ?>
        <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-box">
            <label>Fichiers <input type="file" name="documents[]" multiple required></label>
            <button class="btn primary" type="submit">Televerser</button>
        </form>
    </section>

    <section class="panel wide">
        <h2>Mes fichiers</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nom</th><th>Type</th><th>Taille</th><th>Date</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($files as $file): ?>
                    <tr>
                        <td><?= e($file['nom_original']) ?></td>
                        <td><?= e($file['type_mime']) ?></td>
                        <td><?= number_format((int) $file['taille'] / 1024, 1) ?> Ko</td>
                        <td><?= e($file['date_upload']) ?></td>
                        <td><a href="uploads/<?= e($file['nom_stocke']) ?>" download>Telecharger</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$files): ?>
                    <tr><td colspan="5">Aucun fichier envoye.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>

