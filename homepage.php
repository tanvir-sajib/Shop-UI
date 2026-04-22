<?php
require_once 'config.php';

$banners = $db->query("SELECT * FROM banners WHERE status = 'Active' ORDER BY id ASC");
$banner_list = [];
while ($b = $banners->fetch_assoc()) $banner_list[] = $b;

$featured = $db->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.visibility=1 ORDER BY p.featured DESC, p.id DESC LIMIT 10");
$trending = $db->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.visibility=1 ORDER BY p.id DESC LIMIT 10");

// All categories for slider
$has_icon = $db->query("SHOW COLUMNS FROM categories LIKE 'icon'")->num_rows > 0;
$icon_sel = $has_icon ? "icon," : "";
$all_cats_res = $db->query("SELECT id, name, {$icon_sel} slug FROM categories WHERE status='Active' AND (parent_id IS NULL OR parent_id=0) ORDER BY sort_order, id ASC");
$all_cats = [];
while ($c = $all_cats_res->fetch_assoc()) $all_cats[] = $c;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BanglaBazaar — Bangladesh's #1 Marketplace</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --primary:#ff6b35;--primary-dark:#e55a26;--primary-light:#fff3ee;
  --accent:#ffd700;--accent2:#00c896;--accent3:#7c3aed;
  --bg:#f0f4ff;--white:#fff;--text:#1a1a2e;--text2:#4a5568;--text3:#718096;
  --border:#e2e8f0;--radius:18px;--radius-sm:10px;
  --font:'Baloo 2',cursive;--font2:'Nunito',sans-serif;
  --shadow:0 4px 24px rgba(0,0,0,.08);--shadow-hover:0 12px 40px rgba(255,107,53,.2);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:var(--font2);background:var(--bg);color:var(--text);overflow-x:hidden}

/* ── PAGE WRAPPER with side billboard columns ── */
.bb-page{display:flex;min-height:100vh;align-items:flex-start;gap:0}

/* Billboards */
.bb-billboard{width:140px;flex-shrink:0;position:sticky;top:130px;height:calc(100vh - 140px);display:flex;flex-direction:column;gap:12px;padding:12px 8px;z-index:10}
.bb-billboard.left{left:0}
.bb-billboard.right{right:0}
.billboard-card{
  border-radius:14px;overflow:hidden;cursor:pointer;transition:.3s;
  flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:16px 10px;position:relative;text-decoration:none;
  border:2px solid rgba(255,255,255,.3);
}
.billboard-card:hover{transform:scale(1.03);box-shadow:0 8px 30px rgba(0,0,0,.2)}
.billboard-card .bc-icon{font-size:32px;margin-bottom:8px;display:block}
.billboard-card .bc-tag{font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;opacity:.8;margin-bottom:4px}
.billboard-card .bc-title{font-size:13px;font-weight:800;line-height:1.3;color:#fff}
.billboard-card .bc-sub{font-size:10px;opacity:.8;margin-top:4px;color:#fff}
.billboard-card .bc-btn{margin-top:10px;background:rgba(255,255,255,.25);border:1.5px solid rgba(255,255,255,.4);color:#fff;border-radius:50px;padding:5px 14px;font-size:10px;font-weight:700;cursor:pointer;transition:.2s}
.billboard-card .bc-btn:hover{background:rgba(255,255,255,.45)}

.bc-flash{background:linear-gradient(160deg,#ff416c,#ff4b2b)}
.bc-sale{background:linear-gradient(160deg,#11998e,#38ef7d);color:#fff}
.bc-eid{background:linear-gradient(160deg,#f093fb,#f5576c)}
.bc-new{background:linear-gradient(160deg,#4facfe,#00f2fe)}
.bc-grocery{background:linear-gradient(160deg,#43e97b,#38f9d7)}
.bc-brand{background:linear-gradient(160deg,#fa709a,#fee140)}

/* ── MAIN CONTENT ── */
.bb-main{flex:1;min-width:0;padding:0 6px}

/* Hero */
.hero-wrap{position:relative;border-radius:var(--radius);overflow:hidden;margin:12px 0 20px;box-shadow:0 8px 40px rgba(0,0,0,.15)}
.hero-slides{display:flex;transition:transform .6s cubic-bezier(.25,.46,.45,.94);height:340px}
.hero-slide{min-width:100%;height:340px;background-size:cover;background-position:center;position:relative;display:flex;align-items:flex-end}
.hero-slide-default{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 40%,#0f3460 100%);display:flex;align-items:center;justify-content:center}
.hero-content{background:linear-gradient(90deg,rgba(0,0,0,.75) 0%,rgba(0,0,0,.0) 100%);padding:30px 36px;width:100%}
.hero-content h1{font-family:var(--font);font-size:32px;font-weight:800;color:#fff;line-height:1.2;margin-bottom:8px;text-shadow:0 2px 12px rgba(0,0,0,.4)}
.hero-content p{color:rgba(255,255,255,.85);font-size:15px;margin-bottom:16px}
.hero-cta{display:inline-flex;align-items:center;gap:8px;background:var(--primary);color:#fff;padding:10px 24px;border-radius:50px;font-weight:700;font-size:14px;text-decoration:none;transition:.2s;box-shadow:0 4px 20px rgba(255,107,53,.4)}
.hero-cta:hover{background:var(--primary-dark);transform:translateY(-2px)}
.hero-arrow{position:absolute;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.2);border:none;color:#fff;width:40px;height:40px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s;font-size:16px;backdrop-filter:blur(4px)}
.hero-arrow:hover{background:var(--primary)}
.hero-arrow.prev{left:16px}.hero-arrow.next{right:16px}
.hero-dots{position:absolute;bottom:14px;left:50%;transform:translateX(-50%);display:flex;gap:6px}
.hero-dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.4);cursor:pointer;transition:.3s}
.hero-dot.active{width:24px;border-radius:4px;background:var(--primary)}

/* ── SHOP BY CATEGORY slider ── */
.section-header{display:flex;align-items:center;justify-content:space-between;margin:24px 0 14px}
.section-title{font-family:var(--font);font-size:22px;font-weight:800;color:var(--text);display:flex;align-items:center;gap:10px}
.section-title .st-icon{font-size:24px}
.see-all{font-size:13px;font-weight:700;color:var(--primary);text-decoration:none;display:flex;align-items:center;gap:4px;transition:.2s}
.see-all:hover{gap:8px}

.cat-slider-wrap{position:relative;background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:var(--radius);padding:20px 16px;overflow:hidden;box-shadow:0 8px 32px rgba(15,52,96,.3)}
.cat-slider-wrap::before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");pointer-events:none}
.cat-slider-inner{display:flex;gap:12px;overflow-x:auto;padding:4px 2px 8px;scrollbar-width:none;scroll-behavior:smooth;scroll-snap-type:x mandatory}
.cat-slider-inner::-webkit-scrollbar{display:none}
.cat-card{flex-shrink:0;width:110px;scroll-snap-align:start;display:flex;flex-direction:column;align-items:center;gap:8px;padding:16px 10px;background:rgba(255,255,255,.08);border:1.5px solid rgba(255,255,255,.12);border-radius:14px;cursor:pointer;transition:all .25s cubic-bezier(.34,1.56,.64,1);text-decoration:none}
.cat-card:hover{background:rgba(255,107,53,.3);border-color:var(--primary);transform:translateY(-4px) scale(1.05);box-shadow:0 8px 24px rgba(255,107,53,.3)}
.cat-card .cat-img-wrap{width:62px;height:62px;border-radius:50%;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-size:30px;transition:.25s;border:2px solid rgba(255,255,255,.15)}
.cat-card:hover .cat-img-wrap{background:rgba(255,107,53,.25);border-color:rgba(255,107,53,.5)}
.cat-card .cat-name{font-size:11px;font-weight:700;color:rgba(255,255,255,.9);text-align:center;line-height:1.3}
.cat-nav{position:absolute;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.15);border:none;color:#fff;width:34px;height:34px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s;z-index:2;backdrop-filter:blur(4px)}
.cat-nav:hover{background:var(--primary)}
.cat-nav.left{left:10px}.cat-nav.right{right:10px}

/* ── PRODUCTS ── */
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin:4px 0 24px}
.prod-card{background:var(--white);border-radius:var(--radius);overflow:hidden;border:1.5px solid var(--border);transition:all .25s;cursor:pointer;position:relative;display:flex;flex-direction:column}
.prod-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-hover);border-color:rgba(255,107,53,.3)}
.prod-card .prod-img{height:170px;overflow:hidden;background:#f8fafc;position:relative}
.prod-card .prod-img img{width:100%;height:100%;object-fit:cover;transition:.4s}
.prod-card:hover .prod-img img{transform:scale(1.07)}
.prod-card .prod-badge{position:absolute;top:10px;left:10px;background:var(--primary);color:#fff;font-size:10px;font-weight:800;padding:3px 9px;border-radius:50px}
.prod-card .prod-wish{position:absolute;top:10px;right:10px;width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,.9);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#ccc;font-size:14px;transition:.2s}
.prod-card .prod-wish:hover{color:var(--primary);background:#fff}
.prod-card .prod-body{padding:14px;flex:1;display:flex;flex-direction:column}
.prod-card .prod-cat{font-size:10px;color:var(--primary);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px}
.prod-card .prod-name{font-size:14px;font-weight:700;color:var(--text);line-height:1.4;margin-bottom:8px;flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.prod-card .prod-price{font-family:var(--font);font-size:20px;font-weight:800;color:var(--primary)}
.prod-card .prod-price-old{font-size:12px;color:var(--text3);text-decoration:line-through;margin-left:6px}
.prod-card .prod-footer{display:flex;align-items:center;justify-content:space-between;margin-top:12px}
.prod-card .prod-rating{font-size:11px;color:#f59e0b;display:flex;align-items:center;gap:3px}
.btn-cart{background:var(--primary);color:#fff;border:none;border-radius:50px;padding:7px 16px;font-size:12px;font-weight:700;cursor:pointer;transition:.2s;display:flex;align-items:center;gap:5px}
.btn-cart:hover{background:var(--primary-dark);transform:scale(1.04)}
.empty-state{grid-column:1/-1;text-align:center;padding:50px 20px;color:var(--text3)}
.empty-state .es-icon{font-size:48px;margin-bottom:12px;opacity:.4}
.empty-state p{font-size:15px}

/* ── PROMO STRIP ── */
.promo-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:28px 0}
.promo-tile{border-radius:14px;padding:20px;display:flex;align-items:center;gap:14px;cursor:pointer;transition:.25s;text-decoration:none}
.promo-tile:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(0,0,0,.15)}
.promo-tile .pt-icon{font-size:32px;flex-shrink:0;width:54px;height:54px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.25)}
.promo-tile .pt-label{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:1px;opacity:.8;color:#fff}
.promo-tile .pt-title{font-size:14px;font-weight:800;color:#fff;line-height:1.3}
.pt-free{background:linear-gradient(135deg,#667eea,#764ba2)}
.pt-ret{background:linear-gradient(135deg,#f093fb,#f5576c)}
.pt-sec{background:linear-gradient(135deg,#4facfe,#00f2fe)}
.pt-sup{background:linear-gradient(135deg,#43e97b,#38f9d7)}

/* ── NEWSLETTER ── */
.newsletter{background:linear-gradient(135deg,#1a1a2e,#0f3460);border-radius:var(--radius);padding:40px;text-align:center;margin:32px 0;position:relative;overflow:hidden}
.newsletter::before{content:'';position:absolute;top:-50%;right:-10%;width:300px;height:300px;border-radius:50%;background:rgba(255,107,53,.08);pointer-events:none}
.newsletter h3{font-family:var(--font);font-size:26px;font-weight:800;color:#fff;margin-bottom:8px}
.newsletter p{color:rgba(255,255,255,.7);margin-bottom:24px;font-size:14px}
.nl-form{display:flex;gap:0;max-width:480px;margin:0 auto;border-radius:50px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.3)}
.nl-form input{flex:1;padding:14px 22px;border:none;outline:none;font-family:var(--font2);font-size:14px;background:rgba(255,255,255,.95)}
.nl-form button{background:var(--primary);color:#fff;border:none;padding:14px 26px;font-weight:700;font-size:14px;cursor:pointer;transition:.2s;white-space:nowrap;font-family:var(--font2)}
.nl-form button:hover{background:var(--primary-dark)}

/* Background decoration */
body::before{content:'';position:fixed;top:0;left:0;right:0;bottom:0;background:
  radial-gradient(ellipse at 10% 20%, rgba(124,58,237,.06) 0%, transparent 50%),
  radial-gradient(ellipse at 90% 80%, rgba(255,107,53,.06) 0%, transparent 50%),
  radial-gradient(ellipse at 50% 50%, rgba(0,200,150,.04) 0%, transparent 60%);
  pointer-events:none;z-index:-1}

/* Scrollbar */
::-webkit-scrollbar{width:6px;height:6px}
::-webkit-scrollbar-track{background:#f1f5f9}
::-webkit-scrollbar-thumb{background:#cbd5e0;border-radius:3px}
::-webkit-scrollbar-thumb:hover{background:var(--primary)}

@media(max-width:1200px){.bb-billboard{display:none}}
@media(max-width:768px){.promo-strip{grid-template-columns:repeat(2,1fr)}.hero-content h1{font-size:22px}}
</style>
</head>
<body>
<?php include 'navigation-header.php'; ?>

<div class="bb-page">
  <!-- LEFT BILLBOARD -->
  <div class="bb-billboard left">
    <a href="product-listing.php" class="billboard-card bc-flash">
      <span class="bc-icon">⚡</span>
      <span class="bc-tag">Today Only</span>
      <div class="bc-title">Flash Sale Up to 70% OFF</div>
      <span class="bc-sub">Limited time!</span>
      <span class="bc-btn">Shop Now</span>
    </a>
    <a href="product-listing.php?category=80" class="billboard-card bc-grocery">
      <span class="bc-icon">🥦</span>
      <span class="bc-tag">Fresh Daily</span>
      <div class="bc-title">Fresh Grocery Delivered</div>
      <span class="bc-sub">Vegetables & Fruits</span>
      <span class="bc-btn">Order Now</span>
    </a>
    <a href="product-listing.php?category=1" class="billboard-card bc-new">
      <span class="bc-icon">📱</span>
      <span class="bc-tag">New Arrivals</span>
      <div class="bc-title">Latest Gadgets 2025</div>
      <span class="bc-sub">Electronics</span>
      <span class="bc-btn">Explore</span>
    </a>
  </div>

  <!-- MAIN CONTENT -->
  <div class="bb-main">

    <!-- HERO SLIDER -->
    <div class="hero-wrap">
      <div class="hero-slides" id="heroSlides">
        <?php if (!empty($banner_list)): foreach ($banner_list as $i => $b): ?>
        <div class="hero-slide" style="background-image:url('http://localhost/Admin/uploads/banners/<?= htmlspecialchars($b['image']??'') ?>');">
          <div class="hero-content">
            <h1><?= htmlspecialchars($b['title']) ?></h1>
            <?php if (!empty($b['description'])): ?><p><?= htmlspecialchars($b['description']) ?></p><?php endif; ?>
            <a href="<?= htmlspecialchars($b['link']??'product-listing.php') ?>" class="hero-cta">Shop Now <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
        <?php endforeach; else: ?>
        <div class="hero-slide hero-slide-default">
          <div style="text-align:center;padding:40px">
            <div style="font-size:60px;margin-bottom:16px">🛍️</div>
            <h1 style="font-family:var(--font);font-size:36px;font-weight:800;color:#fff;margin-bottom:12px">Welcome to BanglaBazaar</h1>
            <p style="color:rgba(255,255,255,.75);font-size:16px;margin-bottom:24px">Bangladesh's #1 Online Marketplace</p>
            <a href="product-listing.php" class="hero-cta">Start Shopping <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <button class="hero-arrow prev" onclick="heroSlide(-1)"><i class="fas fa-chevron-left"></i></button>
      <button class="hero-arrow next" onclick="heroSlide(1)"><i class="fas fa-chevron-right"></i></button>
      <div class="hero-dots" id="heroDots">
        <?php $cnt = max(1, count($banner_list)); for($i=0;$i<$cnt;$i++): ?>
        <div class="hero-dot <?= $i===0?'active':'' ?>" onclick="heroGoTo(<?=$i?>)"></div>
        <?php endfor; ?>
      </div>
    </div>

    <!-- PROMO STRIP -->
    <div class="promo-strip">
      <a href="#" class="promo-tile pt-free">
        <div class="pt-icon">🚚</div>
        <div><div class="pt-label">Delivery</div><div class="pt-title">Free Shipping on orders ৳500+</div></div>
      </a>
      <a href="#" class="promo-tile pt-ret">
        <div class="pt-icon">↩️</div>
        <div><div class="pt-label">Returns</div><div class="pt-title">Easy 7-Day Returns</div></div>
      </a>
      <a href="#" class="promo-tile pt-sec">
        <div class="pt-icon">🔒</div>
        <div><div class="pt-label">Secure</div><div class="pt-title">100% Secure Payments</div></div>
      </a>
      <a href="#" class="promo-tile pt-sup">
        <div class="pt-icon">🎧</div>
        <div><div class="pt-label">Support</div><div class="pt-title">24/7 Customer Support</div></div>
      </a>
    </div>

    <!-- SHOP BY CATEGORY SLIDER -->
    <div class="section-header">
      <div class="section-title"><span class="st-icon">🗂️</span> Shop by Category</div>
      <a href="product-listing.php" class="see-all">See All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="cat-slider-wrap">
      <button class="cat-nav left" onclick="catScroll(-1)"><i class="fas fa-chevron-left"></i></button>
      <div class="cat-slider-inner" id="catSliderInner">
        <?php
        // Category images mapping using picsum or emoji art
        $cat_visuals = [
          'Electronics'=>'📱','Mobile Phones'=>'📱','Smartphones'=>'📲','Laptops & Computers'=>'💻',
          'Televisions'=>'📺','Smart Watches'=>'⌚','Cameras'=>'📷','Gaming'=>'🎮',
          'Home Appliances'=>'🏠','Refrigerators'=>'🧊','Air Conditioners'=>'❄️','Washing Machines'=>'🌀',
          'Microwave Ovens'=>'🍽️','Rice Cookers'=>'🍚',
          "Men's Fashion"=>'👔',"Women's Fashion"=>'👗','Kids & Baby'=>'👶',
          "Men's Shirts"=>'👔',"Women's Saree"=>'🥻',"Women's Hijab & Abaya"=>'🧕',
          'Grocery & Food'=>'🛒','Fresh Vegetables'=>'🥦','Fresh Fruits'=>'🍎','Fresh Fish'=>'🐟',
          'Fresh Meat'=>'🥩','Rice & Grains'=>'🌾','Spices & Condiments'=>'🌶️',
          'Health & Medicine'=>'💊','Beauty & Grooming'=>'💄','Perfumes & Fragrances'=>'🌸',
          'Skincare'=>'🧴','Hair Care'=>'💇','Makeup'=>'💄',
          'Home & Living'=>'🏡','Furniture'=>'🛋️','Kitchen & Dining'=>'🍳','Lighting'=>'💡',
          'Sports & Fitness'=>'⚽','Exercise Equipment'=>'🏋️','Cricket'=>'🏏',
          'Books & Stationery'=>'📚','Automotive'=>'🚗','Pet Supplies'=>'🐾',
          'Travel & Luggage'=>'🧳','Musical Instruments'=>'🎸','Gift & Flowers'=>'🎁',
        ];
        foreach ($all_cats as $cat):
          $icon = $has_icon ? ($cat['icon'] ?? '🏷️') : ($cat_visuals[$cat['name']] ?? '🏷️');
        ?>
        <a href="product-listing.php?category=<?= $cat['id'] ?>" class="cat-card">
          <div class="cat-img-wrap"><?= $icon ?></div>
          <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
        </a>
        <?php endforeach; ?>
      </div>
      <button class="cat-nav right" onclick="catScroll(1)"><i class="fas fa-chevron-right"></i></button>
    </div>

    <!-- FEATURED PRODUCTS -->
    <div class="section-header" style="margin-top:32px">
      <div class="section-title"><span class="st-icon">⭐</span> Featured Products</div>
      <a href="product-listing.php" class="see-all">See All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="products-grid">
      <?php
      $featured_arr = [];
      while ($p = $featured->fetch_assoc()) $featured_arr[] = $p;
      if (empty($featured_arr)):
      ?>
      <div class="empty-state">
        <div class="es-icon">📦</div>
        <p>No products added yet.<br>Add products from the <strong>Admin Panel</strong>.</p>
      </div>
      <?php else: foreach ($featured_arr as $p):
        $img = !empty($p['image']) ? "http://localhost/Admin/uploads/products/".htmlspecialchars($p['image']) : '';
        $disc = (int)($p['discount']??0);
        $old_price = $disc > 0 ? round($p['price'] / (1 - $disc/100), 0) : 0;
      ?>
      <div class="prod-card">
        <div class="prod-img">
          <img src="<?= $img ?>" onerror="this.src='https://placehold.co/300x200/f0f4ff/aaa?text=Product'" alt="<?= htmlspecialchars($p['name']) ?>">
          <?php if ($disc > 0): ?><span class="prod-badge">-<?= $disc ?>%</span><?php endif; ?>
          <button class="prod-wish" onclick="wishlist(<?= $p['id'] ?>,this)"><i class="fas fa-heart"></i></button>
        </div>
        <div class="prod-body">
          <?php if (!empty($p['cat_name'])): ?><div class="prod-cat"><?= htmlspecialchars($p['cat_name']) ?></div><?php endif; ?>
          <div class="prod-name"><?= htmlspecialchars($p['name']) ?></div>
          <div style="display:flex;align-items:baseline;gap:4px">
            <div class="prod-price">৳<?= number_format($p['price'],0) ?></div>
            <?php if ($old_price > 0): ?><span class="prod-price-old">৳<?= number_format($old_price,0) ?></span><?php endif; ?>
          </div>
          <div class="prod-footer">
            <div class="prod-rating"><i class="fas fa-star"></i> 4.<?= rand(2,9) ?> (<?= rand(12,200) ?>)</div>
            <button class="btn-cart" onclick="addToCart(<?= $p['id'] ?>,this)"><i class="fas fa-cart-plus"></i> Add</button>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>

    <!-- TRENDING -->
    <div class="section-header">
      <div class="section-title"><span class="st-icon">🔥</span> Trending Now</div>
      <a href="product-listing.php" class="see-all">See All <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="products-grid">
      <?php
      $trend_arr = [];
      while ($p = $trending->fetch_assoc()) $trend_arr[] = $p;
      if (empty($trend_arr)):
      ?>
      <div class="empty-state"><div class="es-icon">🔥</div><p>Trending products will appear here once you add products.</p></div>
      <?php else: foreach (array_slice($trend_arr,0,8) as $p):
        $img = !empty($p['image']) ? "http://localhost/Admin/uploads/products/".htmlspecialchars($p['image']) : '';
        $disc = (int)($p['discount']??0);
      ?>
      <div class="prod-card">
        <div class="prod-img">
          <img src="<?= $img ?>" onerror="this.src='https://placehold.co/300x200/f0f4ff/aaa?text=Product'" alt="<?= htmlspecialchars($p['name']) ?>">
          <?php if ($disc > 0): ?><span class="prod-badge">-<?= $disc ?>%</span><?php endif; ?>
          <button class="prod-wish" onclick="wishlist(<?= $p['id'] ?>,this)"><i class="fas fa-heart"></i></button>
        </div>
        <div class="prod-body">
          <?php if (!empty($p['cat_name'])): ?><div class="prod-cat"><?= htmlspecialchars($p['cat_name']) ?></div><?php endif; ?>
          <div class="prod-name"><?= htmlspecialchars($p['name']) ?></div>
          <div class="prod-price">৳<?= number_format($p['price'],0) ?></div>
          <div class="prod-footer">
            <div class="prod-rating"><i class="fas fa-star"></i> 4.<?= rand(2,9) ?></div>
            <button class="btn-cart" onclick="addToCart(<?= $p['id'] ?>,this)"><i class="fas fa-cart-plus"></i> Add</button>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>

    <!-- NEWSLETTER -->
    <div class="newsletter">
      <h3>🎁 Get Exclusive Deals in Your Inbox</h3>
      <p>Subscribe and get 10% off your first order + daily flash deals</p>
      <form class="nl-form" action="newsletter.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email address..." required>
        <button type="submit">Subscribe <i class="fas fa-paper-plane"></i></button>
      </form>
    </div>

  </div><!-- end bb-main -->

  <!-- RIGHT BILLBOARD -->
  <div class="bb-billboard right">
    <a href="product-listing.php?category=57" class="billboard-card bc-eid">
      <span class="bc-icon">👗</span>
      <span class="bc-tag">Eid Collection</span>
      <div class="bc-title">Women's Fashion Up to 50% OFF</div>
      <span class="bc-sub">Saree, Salwar & more</span>
      <span class="bc-btn">Shop Now</span>
    </a>
    <a href="product-listing.php?category=99" class="billboard-card bc-sale">
      <span class="bc-icon">💊</span>
      <span class="bc-tag">Health First</span>
      <div class="bc-title">Medicines & Vitamins</div>
      <span class="bc-sub">Authentic & Trusted</span>
      <span class="bc-btn">Buy Now</span>
    </a>
    <a href="product-listing.php?category=43" class="billboard-card bc-brand">
      <span class="bc-icon">👔</span>
      <span class="bc-tag">Men's Style</span>
      <div class="bc-title">Panjabi & Formal Wear</div>
      <span class="bc-sub">New Collection</span>
      <span class="bc-btn">Explore</span>
    </a>
  </div>
</div><!-- end bb-page -->

<script>
// ── Hero Slider ──
let hi=0;
const hslides=()=>document.querySelectorAll('#heroSlides .hero-slide');
const hdots=()=>document.querySelectorAll('#heroDots .hero-dot');
function heroGoTo(n){
  const s=hslides();if(!s.length)return;
  hi=(n+s.length)%s.length;
  document.getElementById('heroSlides').style.transform=`translateX(-${hi*100}%)`;
  hdots().forEach((d,i)=>d.classList.toggle('active',i===hi));
}
function heroSlide(d){heroGoTo(hi+d)}
setInterval(()=>heroSlide(1),5000);

// ── Category Slider ──
function catScroll(d){
  const el=document.getElementById('catSliderInner');
  el.scrollBy({left:d*320,behavior:'smooth'});
}

// ── Add to Cart ──
function addToCart(id,btn){
  const orig=btn.innerHTML;
  btn.innerHTML='<i class="fas fa-spinner fa-spin"></i>';
  btn.disabled=true;
  fetch('cart-add.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`product_id=${id}&quantity=1`})
    .then(r=>r.text()).then(()=>{
      btn.innerHTML='<i class="fas fa-check"></i> Added!';
      btn.style.background='#22c55e';
      setTimeout(()=>{btn.innerHTML=orig;btn.style.background='';btn.disabled=false},1800);
    }).catch(()=>{btn.innerHTML=orig;btn.disabled=false});
}

// ── Wishlist ──
function wishlist(id,btn){
  fetch('wishlist-add.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`product_id=${id}`})
    .then(r=>r.text()).then(()=>{
      const ic=btn.querySelector('i');
      ic.style.color='var(--primary)';
    }).catch(()=>{});
}
</script>
</body>
</html>