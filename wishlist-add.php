<?php
// wishlist-add.php - FIXED
// FIX: Was using raw SQL string interpolation (SQL injection risk) → prepared statements
// FIX: Now returns JSON instead of plain text count (matches JS callers)
require_once 'config.php';
header('Content-Type: application/json');

$product_id = (int)($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product.']);
    exit;
}

if (isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];

    // Check product exists
    $chk = $db->prepare("SELECT id FROM products WHERE id = ? LIMIT 1");
    $chk->bind_param('i', $product_id);
    $chk->execute();
    if ($chk->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }

    // Insert ignore duplicate
    $ins = $db->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $ins->bind_param('ii', $user_id, $product_id);
    $ins->execute();

    $r = $db->prepare("SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?");
    $r->bind_param('i', $user_id);
    $r->execute();
    $count = (int)$r->get_result()->fetch_assoc()['total'];

    echo json_encode(['success' => true, 'message' => '❤️ Added to wishlist!', 'count' => $count]);
} else {
    // Guest session wishlist
    if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
    }
    echo json_encode(['success' => true, 'message' => '❤️ Added to wishlist!', 'count' => count($_SESSION['wishlist'])]);
}