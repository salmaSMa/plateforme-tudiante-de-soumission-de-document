<?php
$checks = [
    'PHP >= 8.2' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'PDO' => extension_loaded('pdo'),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'OpenSSL' => extension_loaded('openssl'),
    'Composer autoload' => file_exists(__DIR__ . '/vendor/autoload.php'),
];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verification environnement</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="form-page">
    <section class="panel">
        <h1>Environnement PHP</h1>
        <p>Version PHP utilisee : <strong><?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php foreach ($checks as $label => $ok): ?>
            <p class="alert <?= $ok ? 'success' : 'error' ?>">
                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?> :
                <?= $ok ? 'OK' : 'Manquant' ?>
            </p>
        <?php endforeach; ?>
        <a class="btn primary" href="register.php">Aller a l'inscription</a>
    </section>
</main>
</body>
</html>
