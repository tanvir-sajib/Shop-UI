<?php
// register.php - FIXED: proper session start before config
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: authentication.php'); exit;
}

verify_csrf($_POST['csrf_token'] ?? '');

$name     = sanitize_input($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$errors   = [];

if (empty($name) || strlen($name) < 2)
    $errors[] = 'Full name must be at least 2 characters.';
if (strlen($name) > 100)
    $errors[] = 'Name is too long.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors[] = 'A valid email address is required.';
if (strlen($password) < 8)
    $errors[] = 'Password must be at least 8 characters.';
if (!preg_match('/[A-Z]/', $password))
    $errors[] = 'Password must contain at least one uppercase letter.';
if (!preg_match('/[0-9]/', $password))
    $errors[] = 'Password must contain at least one number.';
if ($password !== $confirm)
    $errors[] = 'Passwords do not match.';

if (empty($errors)) {
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors[] = 'This email is already registered. Please login.';
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $ins = $db->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $ins->bind_param('sss', $name, $email, $hashed);
        if ($ins->execute()) {
            header('Location: authentication.php?registered=1'); exit;
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}

$_SESSION['register_errors'] = $errors;
$_SESSION['register_old']    = ['name' => $name, 'email' => $email];
header('Location: authentication.php'); exit;