<?php
// apply-coupon.php - FIXED: uses $db not $conn, accepts both 'code' and 'coupon_code'
require_once 'config.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to apply coupons.']);
    exit();
}

$code     = sanitize_input($_POST['coupon_code'] ?? $_POST['code'] ?? '');
$subtotal = (float)($_POST['subtotal'] ?? 0);

if (empty($code)) {
    echo json_encode(['success' => false, 'message' => 'Enter a coupon code.']);
    exit();
}

$stmt = $db->prepare(
    "SELECT * FROM coupons WHERE code=? AND is_active=1
     AND (expires_at IS NULL OR expires_at >= CURDATE()) AND used_count < max_uses LIMIT 1"
);
$stmt->bind_param('s', $code);
$stmt->execute();
$coupon = $stmt->get_result()->fetch_assoc();

if (!$coupon) {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired coupon code.']);
    exit();
}

if ($subtotal > 0 && $subtotal < $coupon['min_order_amount']) {
    echo json_encode(['success' => false, 'message' => "Minimum order ৳{$coupon['min_order_amount']} required."]);
    exit();
}

$discount  = $coupon['discount_type']==='percent' ? round($subtotal*$coupon['discount_value']/100,2) : (float)$coupon['discount_value'];
$new_total = number_format(max(0, $subtotal + 60 - $discount), 2);

echo json_encode([
    'success'   => true,
    'message'   => "✅ Coupon applied! You save ৳".number_format($discount,2),
    'discount'  => $discount,
    'new_total' => $new_total,
    'type'      => $coupon['discount_type'],
    'value'     => $coupon['discount_value']
]);