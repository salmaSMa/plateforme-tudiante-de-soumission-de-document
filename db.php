<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'etudiants_app');
define('DB_USER', 'root');
define('DB_PASS', '');

if (file_exists(__DIR__ . '/mail_config.php')) {
    require_once __DIR__ . '/mail_config.php';
}

function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function current_user()
{
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_student()
{
    $user = current_user();
    if (!$user || $user['role'] !== 'etudiant') {
        redirect('login.php');
    }

    return $user;
}

function require_admin()
{
    $user = current_user();
    if (!$user || $user['role'] !== 'admin') {
        redirect('login.php');
    }

    return $user;
}

function generate_activation_code()
{
    return (string) mt_rand(10000000, 99999999);
}

function random_token($length)
{
    if (function_exists('openssl_random_pseudo_bytes')) {
        return bin2hex(openssl_random_pseudo_bytes($length));
    }

    return str_replace('.', '', uniqid('', true));
}

function send_activation_email($email, $code)
{
    if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
        return false;
    }

    require_once __DIR__ . '/vendor/autoload.php';

    if (
        !defined('SMTP_USERNAME') ||
        !defined('SMTP_PASSWORD') ||
        SMTP_USERNAME === 'votre_email@gmail.com' ||
        SMTP_PASSWORD === 'votre_mot_de_passe_application'
    ) {
        return false;
    }

    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';

        $fromEmail = (defined('SMTP_FROM_EMAIL') && SMTP_FROM_EMAIL !== 'votre_email@gmail.com')
            ? SMTP_FROM_EMAIL
            : SMTP_USERNAME;

        $mail->setFrom($fromEmail, SMTP_FROM_NAME);
        $mail->addAddress($email);
        $mail->isHTML(false);
        $mail->Subject = 'Code d activation de votre compte';
        $mail->Body = "Bonjour,\n\nVotre code d activation est : {$code}\n\nMerci.";

        return $mail->send();
    } catch (Exception $e) {
        error_log('Erreur envoi email activation: ' . $e->getMessage());
        return false;
    }
}

function flash($key = null, $message = null)
{
    if ($key !== null && $message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    if ($key === null) {
        return null;
    }

    $value = isset($_SESSION['flash'][$key]) ? $_SESSION['flash'][$key] : null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

