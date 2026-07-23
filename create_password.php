<?php
require_once __DIR__ . '/db.php';

$email = trim(isset($_GET['email']) ? $_GET['email'] : (isset($_POST['email']) ? $_POST['email'] : ''));
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Le mot de passe doit contenir au moins 6 caracteres.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    if (!$errors) {
        $stmt = db()->prepare('UPDATE etudiants SET password_hash = :hash WHERE email = :email AND est_active = 1');
        $stmt->execute([
            'hash' => password_hash($password, PASSWORD_DEFAULT),
            'email' => $email,
        ]);

        if ($stmt->rowCount() > 0) {
            flash('success', 'Mot de passe cree. Vous pouvez vous connecter.');
            redirect('login.php');
        }
        $errors[] = 'Compte non active ou introuvable.';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creation du mot de passe</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="form-page">
    <form class="panel" method="post">
        <h1>Creer un mot de passe</h1>
        <?php foreach ($errors as $error): ?>
            <p class="alert error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <input type="hidden" name="email" value="<?= e($email) ?>">
        <label>Email <input value="<?= e($email) ?>" disabled></label>
        <label>Mot de passe <input type="password" name="password" required></label>
        <label>Confirmation <input type="password" name="confirm" required></label>
        <button class="btn primary" type="submit">Enregistrer</button>
    </form>
</main>
</body>
</html>

