<?php
// authenticate.php - FIXED: session started before config to prevent CSRF mismatch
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

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Email and password are required.';
    header('Location: authentication.php'); exit;
}

$stmt = $db->prepare("SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $pid = (int)$pid; $qty = (int)$qty; $uid = (int)$user['id'];
                $chk = $db->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
                $chk->bind_param('ii', $uid, $pid);
                $chk->execute();
                if ($chk->get_result()->num_rows > 0) {
                    $upd = $db->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?");
                    $upd->bind_param('iii', $qty, $uid, $pid);
                    $upd->execute();
                } else {
                    $ins = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                    $ins->bind_param('iii', $uid, $pid, $qty);
                    $ins->execute();
                }
            }
            unset($_SESSION['cart']);
        }

        $redirect = $_SESSION['redirect_after_login'] ?? 'homepage.php';
        unset($_SESSION['redirect_after_login']);
        header("Location: $redirect"); exit;
    }
}

$_SESSION['login_error'] = 'Invalid email or password.';
header('Location: authentication.php'); exit;