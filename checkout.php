<?php
// ============================================================
// checkout.php - FIXED
// FIX: Was querying 'user_addresses' table (doesn't exist in DB) → removed
// FIX: Form fields now match what place-order.php expects:
//      address, city, phone, payment_method, coupon_code
// FIX: Shipping cost display uses ৳ instead of $
// FIX: Show any order errors from session
// ============================================================
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: authentication.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];

// Get user info for pre-filling
$us = $db->prepare("SELECT name, phone, address FROM users WHERE id = ? LIMIT 1");
$us->bind_param('i', $user_id);
$us->execute();
$user = $us->get_result()->fetch_assoc();

// Get order errors from session
$order_errors = $_SESSION['order_errors'] ?? [];
unset($_SESSION['order_errors']);

// Fetch cart items
$stmt = $db->prepare(
    "SELECT c.id, c.quantity, p.id as product_id, p.name, p.price, p.image, p.stock
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = ?"
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();
$subtotal = 0; $items = [];
while ($row = $cart_result->fetch_assoc()) {
    $subtotal += $row['price'] * $row['quantity'];
    $items[] = $row;
}

if (empty($items)) {
    header('Location: cart.php'); exit;
}

$shipping = 60.00;
$total    = $subtotal + $shipping;
$csrf     = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — BanglaBazaar</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#f8fafc; font-family:'Nunito',sans-serif; color:#0f172a; }
        .container { max-width:1100px; margin:30px auto; padding:0 20px; }
        .checkout-grid { display:flex; gap:28px; flex-wrap:wrap; }
        .checkout-form { flex:2; min-width:0; }
        .order-summary { flex:1; min-width:280px; }

        .section { background:#fff; border-radius:14px; padding:24px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
        .section h3 { font-size:16px; font-weight:800; margin-bottom:18px; display:flex; align-items:center; gap:8px; color:#0f172a; }
        .section h3 i { color:#6366f1; }

        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-group { margin-bottom:14px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.4px; }
        .form-group input, .form-group select, .form-group textarea {
            width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px;
            font-family:'Nunito',sans-serif; font-size:14px; color:#0f172a; outline:none;
            transition:border-color .15s, box-shadow .15s;
        }
        .form-group input:focus, .form-group select:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); }

        .method-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:10px; }
        .method-option { border:2px solid #e2e8f0; border-radius:10px; padding:14px 10px; cursor:pointer; text-align:center; transition:all .15s; }
        .method-option:hover { border-color:#6366f1; background:#f5f3ff; }
        .method-option.selected { border-color:#6366f1; background:#ede9fe; color:#6366f1; }
        .method-option input[type="radio"] { display:none; }
        .method-option i { font-size:22px; margin-bottom:6px; display:block; }
        .method-option span { font-size:13px; font-weight:700; }

        .confirm-btn { width:100%; padding:14px; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; border:none; border-radius:10px; font-family:'Nunito',sans-serif; font-size:16px; font-weight:800; cursor:pointer; margin-top:8px; transition:transform .15s,box-shadow .15s; }
        .confirm-btn:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(99,102,241,.35); }

        .order-item { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f1f5f9; font-size:14px; }
        .order-item:last-of-type { border-bottom:none; }
        .row { display:flex; justify-content:space-between; margin:10px 0; font-size:14px; color:#475569; }
        .row.total { font-size:18px; font-weight:800; color:#0f172a; border-top:2px solid #f1f5f9; padding-top:12px; margin-top:12px; }

        .coupon-row { display:flex; gap:8px; margin-top:14px; }
        .coupon-row input { flex:1; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-family:'Nunito',sans-serif; font-size:14px; outline:none; }
        .coupon-row input:focus { border-color:#6366f1; }
        .coupon-row button { padding:10px 16px; background:#6366f1; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:700; font-size:13px; white-space:nowrap; }
        #coupon-msg { font-size:13px; margin-top:6px; font-weight:600; }

        .alert-errors { background:#fee2e2; color:#991b1b; padding:14px 18px; border-radius:10px; margin-bottom:18px; font-size:14px; border-left:4px solid #ef4444; }
        .alert-errors li { margin-left:16px; margin-top:4px; }

        @media (max-width:700px) { .checkout-grid { flex-direction:column; } .form-row { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <?php include 'navigation-header.php'; ?>
    <div class="container">
        <h2 style="font-size:22px;font-weight:800;margin-bottom:20px;">🛍️ Checkout</h2>

        <?php if (!empty($order_errors)): ?>
        <div class="alert-errors">
            <strong>Please fix the following:</strong>
            <ul><?php foreach($order_errors as $e): ?><li><?php echo htmlspecialchars($e);?></li><?php endforeach;?></ul>
        </div>
        <?php endif; ?>

        <div class="checkout-grid">
            <div class="checkout-form">
                <form action="place-order.php" method="POST" id="checkoutForm">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                    <input type="hidden" name="coupon_code" id="applied_coupon" value="">

                    <!-- Delivery Address -->
                    <div class="section">
                        <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
                        <div class="form-group">
                            <label>Full Address *</label>
                            <textarea name="address" rows="2" required placeholder="House/Flat No., Street, Area"><?php echo htmlspecialchars($user['address']??''); ?></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" name="city" required placeholder="e.g. Dhaka" value="Dhaka">
                            </div>
                            <div class="form-group">
                                <label>Phone *</label>
                                <input type="tel" name="phone" required placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($user['phone']??''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="section">
                        <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                        <div class="method-grid" id="paymentMethods">
                            <?php
                            $methods = [
                                'cod'    => ['<i class="fas fa-money-bill-wave"></i>',    'Cash on Delivery'],
                                'bkash'  => ['<i class="fas fa-mobile-alt"></i>',          'bKash'],
                                'nagad'  => ['<i class="fas fa-mobile-screen"></i>',       'Nagad'],
                                'rocket' => ['<i class="fas fa-rocket"></i>',              'Rocket'],
                                'card'   => ['<i class="fas fa-credit-card"></i>',         'Card'],
                            ];
                            foreach ($methods as $val => [$icon, $label]): ?>
                            <label class="method-option <?php echo $val==='cod'?'selected':''; ?>" onclick="selectPayment(this)">
                                <input type="radio" name="payment_method" value="<?php echo $val; ?>" <?php echo $val==='cod'?'checked':''; ?>>
                                <?php echo $icon; ?>
                                <span><?php echo $label; ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="section" style="padding:16px 24px;">
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:14px;">
                            <input type="checkbox" name="terms" required style="width:16px;height:16px;accent-color:#6366f1;">
                            I agree to the <a href="#" style="color:#6366f1;font-weight:700;">Terms and Conditions</a>
                        </label>
                    </div>

                    <button type="submit" class="confirm-btn">
                        <i class="fas fa-lock"></i> Place Order — ৳<span id="btn-total"><?php echo number_format($total, 0); ?></span>
                    </button>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="section">
                    <h3><i class="fas fa-shopping-bag"></i> Your Order</h3>
                    <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <span><?php echo htmlspecialchars($item['name']); ?> <span style="color:#94a3b8;">×<?php echo $item['quantity']; ?></span></span>
                        <span style="font-weight:700;">৳<?php echo number_format($item['price'] * $item['quantity'], 0); ?></span>
                    </div>
                    <?php endforeach; ?>

                    <div class="row"><span>Subtotal</span><span>৳<?php echo number_format($subtotal, 0); ?></span></div>
                    <div class="row"><span>Shipping</span><span>৳<?php echo number_format($shipping, 0); ?></span></div>
                    <div class="row" id="discount-row" style="display:none;color:#10b981;"><span>Discount</span><span id="discount-val">-৳0</span></div>
                    <div class="row total"><span>Total</span><span id="summary-total">৳<?php echo number_format($total, 0); ?></span></div>

                    <!-- Coupon -->
                    <div class="coupon-row">
                        <input type="text" id="couponCode" placeholder="Coupon code (e.g. WELCOME10)">
                        <button type="button" onclick="applyCoupon()">Apply</button>
                    </div>
                    <p id="coupon-msg"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const subtotal = <?php echo $subtotal; ?>;
        const shipping = <?php echo $shipping; ?>;
        let discount   = 0;

        function selectPayment(label) {
            document.querySelectorAll('.method-option').forEach(opt => opt.classList.remove('selected'));
            label.classList.add('selected');
            label.querySelector('input[type="radio"]').checked = true;
        }

        function applyCoupon() {
            const code = document.getElementById('couponCode').value.trim();
            const msg  = document.getElementById('coupon-msg');
            if (!code) { msg.style.color='#ef4444'; msg.textContent='Please enter a coupon code.'; return; }

            fetch('apply-coupon.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'code=' + encodeURIComponent(code) + '&subtotal=' + subtotal
            })
            .then(r => r.json())
            .then(data => {
                msg.style.color = data.success ? '#10b981' : '#ef4444';
                msg.textContent = data.message;
                if (data.success) {
                    discount = parseFloat(data.discount) || 0;
                    document.getElementById('applied_coupon').value = code;
                    document.getElementById('discount-row').style.display = 'flex';
                    document.getElementById('discount-val').textContent = '-৳' + discount.toFixed(0);
                    const newTotal = Math.max(0, subtotal + shipping - discount);
                    document.getElementById('summary-total').textContent = '৳' + newTotal.toFixed(0);
                    document.getElementById('btn-total').textContent = newTotal.toFixed(0);
                }
            })
            .catch(() => { msg.style.color='#ef4444'; msg.textContent='Could not apply coupon.'; });
        }
    </script>
</body>
</html>