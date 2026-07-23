<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib/SimplePdf.php';

$user = require_student();

$stmt = db()->prepare('SELECT nom, prenom, apogee, email, date_inscription FROM etudiants WHERE id = :id');
$stmt->execute(['id' => $user['id']]);
$student = $stmt->fetch();

$stmt = db()->prepare('SELECT nom_original, type_mime, taille, date_upload FROM fichiers WHERE etudiant_id = :id ORDER BY date_upload DESC');
$stmt->execute(['id' => $user['id']]);
$files = $stmt->fetchAll();

$pdf = new SimplePdf();
$pdf->title('PDF recapitulatif etudiant');
$pdf->line('Nom complet : ' . $student['prenom'] . ' ' . $student['nom']);
$pdf->line('Numero Apogee : ' . $student['apogee']);
$pdf->line('Email : ' . $student['email']);
$pdf->line('Date inscription : ' . $student['date_inscription']);
$pdf->line('');
$pdf->line('Fichiers envoyes :');

if (!$files) {
    $pdf->line('- Aucun fichier.');
} else {
    foreach ($files as $file) {
        $pdf->line('- ' . $file['nom_original'] . ' | ' . $file['type_mime'] . ' | ' . number_format((int) $file['taille'] / 1024, 1) . ' Ko | ' . $file['date_upload']);
    }
}

$pdf->output('recap_etudiant_' . $user['id'] . '.pdf');

