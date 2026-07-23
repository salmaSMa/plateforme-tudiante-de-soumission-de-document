<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/SimplePdf.php';

require_admin();

$stmt = db()->query(
    'SELECT e.id, e.nom, e.prenom, e.apogee, e.email, e.date_inscription,
            f.nom_original, f.date_upload
     FROM etudiants e
     LEFT JOIN fichiers f ON f.etudiant_id = e.id
     ORDER BY e.nom, e.prenom, f.date_upload DESC'
);
$rows = $stmt->fetchAll();

$pdf = new SimplePdf();
$pdf->title('PDF recapitulatif global');

if (!$rows) {
    $pdf->line('Aucun etudiant inscrit.');
} else {
    foreach ($rows as $row) {
        $pdf->line(
            '#' . $row['id'] . ' | ' .
            $row['prenom'] . ' ' . $row['nom'] . ' | Apogee: ' . $row['apogee'] .
            ' | Email: ' . $row['email'] .
            ' | Inscription: ' . $row['date_inscription'] .
            ' | Fichier: ' . ($row['nom_original'] ?: 'Aucun')
        );
    }
}

$pdf->output('recap_global.pdf');

