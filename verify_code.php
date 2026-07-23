<?php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $code = trim(isset($_POST['code']) ? $_POST['code'] : '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{8}$/', $code)) {
        echo json_encode(['success' => false, 'message' => 'Email ou code invalide.']);
        exit;
    }

    $stmt = db()->prepare('SELECT id FROM etudiants WHERE email = :email AND code_activation = :code');
    $stmt->execute(['email' => $email, 'code' => $code]);
    $student = $stmt->fetch();

    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Code incorrect.']);
        exit;
    }

    $update = db()->prepare('UPDATE etudiants SET est_active = 1 WHERE id = :id');
    $update->execute(['id' => $student['id']]);

    echo json_encode([
        'success' => true,
        'message' => 'Compte active. Creez maintenant votre mot de passe.',
        'redirect' => 'create_password.php?email=' . urlencode($email),
    ]);
    exit;
}

$email = trim(isset($_GET['email']) ? $_GET['email'] : '');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activation</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="form-page">
    <form class="panel" id="activationForm">
        <h1>Activation du compte</h1>
        <?php if ($message = flash('success')): ?>
            <p class="alert success"><?= e($message) ?></p>
        <?php endif; ?>
        <p id="activationMessage" class="alert hidden"></p>
        <label>Adresse Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Code d'activation <input name="code" maxlength="8" pattern="\d{8}" required></label>
        <button class="btn primary" type="submit">Activer le compte</button>
    </form>
</main>
<script src="js/main.js"></script>
</body>
</html>

