<?php
require_once __DIR__ . '/db.php';

require_admin();

$stmt = db()->query(
    'SELECT e.id, e.nom, e.prenom, e.apogee, e.email, e.est_active, e.date_inscription,
            f.nom_original, f.nom_stocke, f.date_upload
     FROM etudiants e
     LEFT JOIN fichiers f ON f.etudiant_id = e.id
     ORDER BY e.date_inscription DESC, f.date_upload DESC'
);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
    <strong>Administration</strong>
    <nav>
        <a href="admin_pdf.php">Exporter PDF global</a>
        <a href="logout.php">Deconnexion</a>
    </nav>
</header>
<main class="layout single">
    <section class="panel wide">
        <h1>Liste des Etudiants et Fichiers</h1>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom complet</th>
                    <th>Apogee</th>
                    <th>Email</th>
                    <th>Active</th>
                    <th>Date inscription</th>
                    <th>Fichier</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= (int) $row['id'] ?></td>
                        <td><?= e($row['prenom'] . ' ' . $row['nom']) ?></td>
                        <td><?= e($row['apogee']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= $row['est_active'] ? 'Oui' : 'Non' ?></td>
                        <td><?= e($row['date_inscription']) ?></td>
                        <td>
                            <?php if ($row['nom_stocke']): ?>
                                <a href="uploads/<?= e($row['nom_stocke']) ?>" download><?= e($row['nom_original']) ?></a>
                            <?php else: ?>
                                Aucun fichier
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <tr><td colspan="7">Aucun etudiant inscrit.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>

