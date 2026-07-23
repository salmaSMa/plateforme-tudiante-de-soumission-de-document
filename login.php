<?php
require_once __DIR__ . '/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = db()->prepare('SELECT * FROM administrateurs WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int) $admin['id'],
            'nom' => $admin['nom'],
            'email' => $admin['email'],
            'role' => 'admin',
        ];
        redirect('admin_dashboard.php');
    }

    $stmt = db()->prepare('SELECT * FROM etudiants WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $student = $stmt->fetch();

    if ($student && !$student['est_active']) {
        $errors[] = 'Compte non active. Veuillez saisir le code recu.';
    } elseif ($student && $student['password_hash'] && password_verify($password, $student['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int) $student['id'],
            'nom' => $student['prenom'] . ' ' . $student['nom'],
            'email' => $student['email'],
            'role' => 'etudiant',
        ];
        redirect('dashboard.php');
    } else {
        $errors[] = 'Email ou mot de passe incorrect.';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="form-page">
    <form class="panel" method="post">
        <h1>Connexion</h1>
        <?php if ($message = flash('success')): ?>
            <p class="alert success"><?= e($message) ?></p>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <p class="alert error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <label>Email <input type="email" name="email" required></label>
        <label>Mot de passe <input type="password" name="password" required></label>
        <button class="btn primary" type="submit">Se connecter</button>
        <a class="muted-link" href="register.php">Creer un compte etudiant</a>
    </form>
</main>
</body>
</html>

