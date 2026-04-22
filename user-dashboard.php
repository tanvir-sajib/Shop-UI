<?php
// user-dashboard.php - FIXED
// FIX: Was querying 'user_addresses' table (doesn't exist) → removed, show message instead
// FIX: Orders used 'total_amount' column (schema fix)
// FIX: Orders status comparison now case-insensitive
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: authentication.php'); exit;
}

$user_id = (int)$_SESSION['user_id'];

$us = $db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$us->bind_param("i", $user_id); $us->execute();
$user = $us->get_result()->fetch_assoc();

$os = $db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$os->bind_param("i", $user_id); $os->execute();
$orders = $os->get_result();

$ws = $db->prepare("SELECT p.* FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
$ws->bind_param("i", $user_id); $ws->execute();
$wishlist = $ws->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard — BanglaBazaar</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#f8fafc; font-family:'Nunito',sans-serif; color:#0f172a; }
        .dashboard-container { display:flex; max-width:1100px; margin:30px auto; gap:24px; padding:0 20px; flex-wrap:wrap; }
        .sidebar { width:230px; flex-shrink:0; }
        .sidebar-card { background:#fff; border-radius:14px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.06); }
        .sidebar-avatar { width:60px; height:60px; border-radius:50%; background:linear-gradient(135deg,#6366f1,#8b5cf6); display:flex; align-items:center; justify-content:center; color:white; font-size:24px; font-weight:800; margin:0 auto 12px; }
        .sidebar-name { text-align:center; font-weight:800; font-size:15px; margin-bottom:4px; }
        .sidebar-email { text-align:center; font-size:12px; color:#94a3b8; margin-bottom:20px; }
        .nav-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; text-decoration:none; color:#475569; font-size:14px; font-weight:600; margin-bottom:4px; cursor:pointer; transition:all .15s; border:none; background:none; width:100%; text-align:left; }
        .nav-item:hover, .nav-item.active { background:#ede9fe; color:#6366f1; }
        .nav-item i { width:18px; text-align:center; }
        .main-content { flex:1; min-width:0; }
        .section { display:none; }
        .section.active { display:block; }
        .panel { background:#fff; border-radius:14px; padding:24px; box-shadow:0 2px 8px rgba(0,0,0,0.06); margin-bottom:16px; }
        .panel h2 { font-size:18px; font-weight:800; margin-bottom:20px; }
        .form-group { margin-bottom:14px; }
        .form-group label { display:block; font-size:12px; font-weight:700; color:#475569; margin-bottom:5px; text-transform:uppercase; letter-spacing:.4px; }
        .form-group input { width:100%; padding:10px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-family:'Nunito',sans-serif; font-size:14px; outline:none; }
        .form-group input:focus { border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); }
        .btn { padding:10px 20px; border:none; border-radius:8px; cursor:pointer; font-family:'Nunito',sans-serif; font-size:13px; font-weight:700; text-decoration:none; display:inline-block; }
        .btn-primary { background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; }
        .btn-danger { background:#fee2e2; color:#ef4444; }
        .btn-primary:hover { opacity:.88; }
        .order-card { border:1.5px solid #e2e8f0; border-radius:12px; padding:18px; margin-bottom:14px; }
        .order-header { display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
        .order-id { font-weight:800; font-size:15px; }
        .order-status { padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; }
        .status-delivered { background:#d1fae5; color:#065f46; }
        .status-processing { background:#dbeafe; color:#1e40af; }
        .status-pending { background:#fef3c7; color:#92400e; }
        .status-cancelled { background:#fee2e2; color:#991b1b; }
        .tracking-bar { display:flex; gap:0; margin-top:14px; }
        .track-step { flex:1; text-align:center; position:relative; }
        .track-step::before { content:''; position:absolute; top:9px; left:-50%; right:50%; height:2px; background:#e2e8f0; z-index:0; }
        .track-step:first-child::before { display:none; }
        .track-step .dot { width:20px; height:20px; border-radius:50%; background:#e2e8f0; margin:0 auto 5px; position:relative; z-index:1; display:flex; align-items:center; justify-content:center; font-size:10px; color:white; }
        .track-step.done .dot { background:#10b981; }
        .track-step.done::before { background:#10b981; }
        .track-step span { font-size:11px; color:#94a3b8; font-weight:600; }
        .track-step.done span { color:#10b981; }
        .wishlist-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:14px; }
        .wish-card { border:1.5px solid #e2e8f0; border-radius:12px; overflow:hidden; text-align:center; }
        .wish-card img { width:100%; height:120px; object-fit:cover; }
        .wish-card .img-ph { width:100%; height:120px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:32px; }
        .wish-card .info { padding:12px; }
        .wish-card h4 { font-size:13px; font-weight:700; margin-bottom:6px; }
        .wish-card .price { color:#6366f1; font-weight:800; font-size:15px; margin-bottom:8px; }
        .wish-card .actions { display:flex; gap:6px; }
        .wish-card .actions .btn { flex:1; padding:7px; font-size:12px; }
        .empty-msg { text-align:center; padding:40px 20px; color:#94a3b8; }
        .empty-msg i { font-size:40px; margin-bottom:12px; display:block; }
    </style>
</head>
<body>
    <?php include 'navigation-header.php'; ?>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-card">
                <div class="sidebar-avatar"><?php echo strtoupper(substr($user['name'],0,1)); ?></div>
                <div class="sidebar-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="sidebar-email"><?php echo htmlspecialchars($user['email']); ?></div>
                <button class="nav-item active" onclick="showSection('profile',this)"><i class="fas fa-user"></i> Profile</button>
                <button class="nav-item" onclick="showSection('orders',this)"><i class="fas fa-shopping-bag"></i> Orders</button>
                <button class="nav-item" onclick="showSection('wishlist',this)"><i class="fas fa-heart"></i> Wishlist</button>
                <button class="nav-item" onclick="showSection('settings',this)"><i class="fas fa-cog"></i> Settings</button>
                <a href="logout.php" class="nav-item" style="color:#ef4444;" onclick="return confirm('Logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">

            <!-- Profile -->
            <div id="profile" class="section active">
                <div class="panel">
                    <h2>Profile Information</h2>
                    <form action="update-profile.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group"><label>Full Name</label><input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required></div>
                        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required></div>
                        <div class="form-group"><label>Phone</label><input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']??''); ?>"></div>
                        <div class="form-group"><label>Address</label><input type="text" name="address" value="<?php echo htmlspecialchars($user['address']??''); ?>"></div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
                    </form>
                </div>
            </div>

            <!-- Orders -->
            <div id="orders" class="section">
                <div class="panel">
                    <h2>Order History</h2>
                    <?php if ($orders->num_rows > 0): while($order = $orders->fetch_assoc()):
                        $status = strtolower($order['status'] ?? 'pending');
                        $steps  = ['pending'=>0,'processing'=>1,'shipped'=>2,'delivered'=>3];
                        $cur    = $steps[$status] ?? 0;
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">Order #<?php echo $order['id']; ?></div>
                                <div style="font-size:12px;color:#94a3b8;margin-top:2px;"><?php echo date('d M Y, g:i A', strtotime($order['created_at'])); ?></div>
                            </div>
                            <div>
                                <span class="order-status status-<?php echo $status; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                                <div style="text-align:right;font-weight:800;color:#6366f1;margin-top:4px;">৳<?php echo number_format($order['total_amount']??0, 2); ?></div>
                            </div>
                        </div>
                        <div class="tracking-bar">
                            <?php foreach(['Ordered','Processing','Shipped','Delivered'] as $i=>$label): ?>
                            <div class="track-step <?php echo $cur>=$i?'done':''; ?>">
                                <div class="dot"><?php echo $cur>=$i?'✓':''; ?></div>
                                <span><?php echo $label; ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endwhile; else: ?>
                    <div class="empty-msg"><i class="fas fa-shopping-bag"></i><p>No orders placed yet.</p><a href="product-listing.php" class="btn btn-primary" style="margin-top:14px;">Start Shopping</a></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Wishlist -->
            <div id="wishlist" class="section">
                <div class="panel">
                    <h2>My Wishlist</h2>
                    <?php if ($wishlist->num_rows > 0): ?>
                    <div class="wishlist-grid">
                        <?php while($item = $wishlist->fetch_assoc()): ?>
                        <div class="wish-card">
                            <?php if (!empty($item['image'])): ?>
                            <img src="http://localhost/Admin/uploads/products/<?php echo htmlspecialchars($item['image']); ?>"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';" alt="">
                            <div class="img-ph" style="display:none;">🛍️</div>
                            <?php else: ?><div class="img-ph">🛍️</div><?php endif; ?>
                            <div class="info">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <div class="price">৳<?php echo number_format($item['price'],2); ?></div>
                                <div class="actions">
                                    <button class="btn btn-primary" onclick="addToCart(<?php echo $item['id']; ?>, this)"><i class="fas fa-cart-plus"></i></button>
                                    <button class="btn btn-danger" onclick="removeFromWishlist(<?php echo $item['id']; ?>)"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="empty-msg"><i class="fas fa-heart"></i><p>Your wishlist is empty.</p><a href="product-listing.php" class="btn btn-primary" style="margin-top:14px;">Browse Products</a></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Settings -->
            <div id="settings" class="section">
                <div class="panel">
                    <h2>Change Password</h2>
                    <form action="change-password.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-group"><label>Current Password</label><input type="password" name="current_password" required></div>
                        <div class="form-group"><label>New Password</label><input type="password" name="new_password" required></div>
                        <div class="form-group"><label>Confirm New Password</label><input type="password" name="confirm_password" required></div>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </form>
                </div>
            </div>

        </div><!-- end main-content -->
    </div>

    <script>
        function showSection(id, btn) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-item').forEach(a => a.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            btn.classList.add('active');
        }
        function addToCart(productId, btn) {
            const orig = btn.innerHTML;
            btn.disabled = true;
            fetch('cart-add.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'product_id=' + productId + '&quantity=1'
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="fas fa-check"></i>';
                    btn.style.background = '#10b981';
                    const cc = document.querySelector('.bb-badge');
                    if (cc) cc.textContent = data.count;
                    setTimeout(() => { btn.innerHTML = orig; btn.style.background = ''; btn.disabled = false; }, 1500);
                } else {
                    btn.disabled = false;
                    alert(data.message || 'Could not add to cart.');
                }
            });
        }
        function removeFromWishlist(productId) {
            if (!confirm('Remove from wishlist?')) return;
            fetch('wishlist-remove.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'product_id=' + productId
            }).then(() => location.reload());
        }
    </script>
</body>
</html>