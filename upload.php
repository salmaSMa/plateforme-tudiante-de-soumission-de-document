<?php
require_once __DIR__ . '/db.php';

$user = require_student();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$allowed = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];
$maxSize = 5 * 1024 * 1024;
$uploadDir = __DIR__ . '/uploads';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0775, true);
}

$count = 0;
$errors = [];
$files = isset($_FILES['documents']) ? $_FILES['documents'] : null;

if (!$files || !is_array($files['name'])) {
    flash('error', 'Aucun fichier recu.');
    redirect('dashboard.php');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);

foreach ($files['name'] as $index => $name) {
    if ($files['error'][$index] !== UPLOAD_ERR_OK) {
        $errors[] = $name . ' : erreur upload.';
        continue;
    }

    $tmp = $files['tmp_name'][$index];
    $size = (int) $files['size'][$index];
    $mime = $finfo->file($tmp) ?: 'application/octet-stream';

    if ($size > $maxSize) {
        $errors[] = $name . ' : taille superieure a 5 Mo.';
        continue;
    }
    if (!in_array($mime, $allowed, true)) {
        $errors[] = $name . ' : type non autorise.';
        continue;
    }

    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $stored = $user['id'] . '_' . random_token(12) . ($extension ? '.' . $extension : '');
    $destination = $uploadDir . '/' . $stored;

    if (!move_uploaded_file($tmp, $destination)) {
        $errors[] = $name . ' : impossible de sauvegarder.';
        continue;
    }

    $stmt = db()->prepare(
        'INSERT INTO fichiers (etudiant_id, nom_original, nom_stocke, type_mime, taille)
         VALUES (:etudiant_id, :nom_original, :nom_stocke, :type_mime, :taille)'
    );
    $stmt->execute([
        'etudiant_id' => $user['id'],
        'nom_original' => $name,
        'nom_stocke' => $stored,
        'type_mime' => $mime,
        'taille' => $size,
    ]);
    $count++;
}

if ($count > 0) {
    flash('success', $count . ' fichier(s) televerse(s) avec succes.');
}
if ($errors) {
    flash('error', implode(' ', $errors));
}

redirect('dashboard.php');

