<?php
require_once __DIR__ . '/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(isset($_POST['nom']) ? $_POST['nom'] : '');
    $prenom = trim(isset($_POST['prenom']) ? $_POST['prenom'] : '');
    $apogee = trim(isset($_POST['apogee']) ? $_POST['apogee'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');

    if ($nom === '' || $prenom === '' || $apogee === '' || $email === '') {
        $errors[] = 'Tous les champs sont obligatoires.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Adresse Gmail invalide.';
    } elseif ($email !== '' && !preg_match('/@gmail\.com$/i', $email)) {
        $errors[] = 'Veuillez saisir une adresse Gmail.';
    }

    if (!$errors) {
        try {
            $code = generate_activation_code();
            $stmt = db()->prepare(
                'INSERT INTO etudiants (nom, prenom, apogee, email, code_activation)
                 VALUES (:nom, :prenom, :apogee, :email, :code)'
            );
            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'apogee' => $apogee,
                'email' => $email,
                'code' => $code,
            ]);

            $sent = send_activation_email($email, $code);
            if (!$sent) {
                $cleanup = db()->prepare('DELETE FROM etudiants WHERE email = :email AND est_active = 0');
                $cleanup->execute(['email' => $email]);
                $errors[] = 'Compte cree, mais le code n a pas pu etre envoye. Verifiez la configuration Gmail dans mail_config.php.';
            } else {
                flash('success', 'Compte cree. Consultez votre Gmail pour le code d activation.');
                redirect('verify_code.php?email=' . urlencode($email));
            }
        } catch (PDOException $e) {
            $errors[] = 'Email ou numero Apogee deja utilise.';
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="form-page">
    <form class="panel" method="post">
        <h1>Inscription Etudiant</h1>
        <?php foreach ($errors as $error): ?>
            <p class="alert error"><?= e($error) ?></p>
        <?php endforeach; ?>
        <label>Nom <input name="nom" value="<?= e(isset($_POST['nom']) ? $_POST['nom'] : '') ?>" required></label>
        <label>Prenom <input name="prenom" value="<?= e(isset($_POST['prenom']) ? $_POST['prenom'] : '') ?>" required></label>
        <label>Numero Apogee <input name="apogee" value="<?= e(isset($_POST['apogee']) ? $_POST['apogee'] : '') ?>" required></label>
        <label>Adresse Gmail <input type="email" name="email" value="<?= e(isset($_POST['email']) ? $_POST['email'] : '') ?>" required></label>
        <button class="btn primary" type="submit">S'inscrire</button>
        <a class="muted-link" href="login.php">Deja inscrit ? Connectez-vous</a>
    </form>
</main>
</body>
</html>

