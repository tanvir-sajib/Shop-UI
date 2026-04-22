<?php
// wishlist-remove.php - FIXED
// FIX: Raw SQL string interpolation → prepared statements
// FIX: Returns JSON for consistency
require_once 'config.php';
header('Content-Type: application/json');

$product_id = (int)($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    echo json_encode(['success' => false]);
    exit;
}

if (isset($_SESSION['user_id'])) {
    $user_id = (int)$_SESSION['user_id'];
    $stmt = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param('ii', $user_id, $product_id);
    $stmt->execute();

    $r = $db->prepare("SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?");
    $r->bind_param('i', $user_id);
    $r->execute();
    $count = (int)$r->get_result()->fetch_assoc()['total'];
    echo json_encode(['success' => true, 'count' => $count]);
} else {
    if (isset($_SESSION['wishlist'])) {
        $key = array_search($product_id, $_SESSION['wishlist']);
        if ($key !== false) unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    }
    echo json_encode(['success' => true, 'count' => count($_SESSION['wishlist'] ?? [])]);
}