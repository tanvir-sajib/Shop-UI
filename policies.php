<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rules & Policies – BanglaBazaar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Nunito', sans-serif; background: #f8fafc; color: #1e293b; }

        /* ── Top Nav ── */
        .back-bar {
            background: #1e293b;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .back-bar a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color .2s;
        }
        .back-bar a:hover { color: #fff; }
        .back-bar .sep { color: #475569; }
        .back-bar .current { color: #fff; font-weight: 600; font-size: 14px; }

        /* ── Hero ── */
        .hero {
            background: linear-gradient(135deg, #7c3aed 0%, #2563eb 50%, #0891b2 100%);
            padding: 60px 20px 50px;
            text-align: center;
            color: #fff;
        }
        .hero h1 { font-size: 36px; font-weight: 800; margin-bottom: 10px; }
        .hero p  { font-size: 16px; opacity: .85; max-width: 500px; margin: 0 auto; }

        /* ── Quick Jump Tabs ── */
        .tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 24px 20px;
            flex-wrap: wrap;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .tab-btn {
            padding: 10px 22px;
            border-radius: 50px;
            border: 2px solid transparent;
            font-family: inherit;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all .2s;
        }
        .tab-btn.delivery { background: #f5f0ff; color: #7c3aed; border-color: #7c3aed; }
        .tab-btn.returns  { background: #fff0f6; color: #db2777; border-color: #db2777; }
        .tab-btn.secure   { background: #f0faff; color: #0284c7; border-color: #0284c7; }
        .tab-btn.support  { background: #f0fdf4; color: #059669; border-color: #059669; }
        .tab-btn:hover { opacity: .8; transform: translateY(-2px); }

        /* ── Layout ── */
        .container { max-width: 900px; margin: 0 auto; padding: 40px 20px 80px; }

        /* ── Policy Cards ── */
        .policy-section {
            margin-bottom: 48px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            background: #fff;
        }
        .policy-header {
            padding: 28px 32px;
            display: flex;
            align-items: center;
            gap: 16px;
            color: #fff;
        }
        .policy-header.delivery { background: linear-gradient(135deg, #7c3aed, #a855f7); }
        .policy-header.returns  { background: linear-gradient(135deg, #ec4899, #f43f5e); }
        .policy-header.secure   { background: linear-gradient(135deg, #06b6d4, #0284c7); }
        .policy-header.support  { background: linear-gradient(135deg, #10b981, #059669); }
        .policy-header .icon { font-size: 40px; }
        .policy-header h2 { font-size: 24px; font-weight: 800; }
        .policy-header p  { font-size: 14px; opacity: .88; margin-top: 4px; }
        .policy-body { padding: 32px; }

        /* ── Rule Items ── */
        .rule {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #f1f5f9;
            align-items: flex-start;
        }
        .rule:last-child { border-bottom: none; }
        .rule-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .rule-icon.green  { background: #dcfce7; }
        .rule-icon.blue   { background: #dbeafe; }
        .rule-icon.purple { background: #ede9fe; }
        .rule-icon.pink   { background: #fce7f3; }
        .rule-icon.orange { background: #ffedd5; }
        .rule-icon.red    { background: #fee2e2; }
        .rule-icon.cyan   { background: #cffafe; }
        .rule-icon.teal   { background: #d1fae5; }
        .rule-text h4 { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
        .rule-text p  { font-size: 14px; color: #64748b; line-height: 1.6; }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            margin-left: 8px;
            vertical-align: middle;
        }
        .badge.free   { background: #dcfce7; color: #16a34a; }
        .badge.fast   { background: #dbeafe; color: #1d4ed8; }
        .badge.safe   { background: #ede9fe; color: #7c3aed; }

        /* ── Note Box ── */
        .note {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 0 10px 10px 0;
            padding: 14px 18px;
            font-size: 14px;
            color: #78350f;
            margin-top: 20px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        /* ── Summary Banner ── */
        .summary {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #fff;
            border-radius: 20px;
            padding: 36px;
            text-align: center;
            margin-top: 48px;
        }
        .summary h3 { font-size: 22px; font-weight: 800; margin-bottom: 12px; }
        .summary p  { color: #94a3b8; font-size: 15px; max-width: 500px; margin: 0 auto 24px; }
        .summary a  {
            display: inline-flex; align-items: center; gap: 8px;
            background: #6366f1; color: #fff; padding: 12px 30px;
            border-radius: 50px; text-decoration: none; font-weight: 700;
            transition: background .2s;
        }
        .summary a:hover { background: #4f46e5; }
    </style>
</head>
<body>

<?php include 'navigation-header.php'; ?>

<!-- Back breadcrumb -->
<div class="back-bar">
    <a href="homepage.php"><i class="fas fa-home"></i> Home</a>
    <span class="sep">›</span>
    <span class="current">Rules & Policies</span>
</div>

<!-- Hero -->
<div class="hero">
    <h1>📋 Our Rules & Policies</h1>
    <p>Everything you need to know — written in plain, simple language.</p>
</div>

<!-- Quick Jump Tabs -->
<div class="tabs">
    <a href="#delivery" class="tab-btn delivery">🚚 Delivery</a>
    <a href="#returns"  class="tab-btn returns">🔄 Returns</a>
    <a href="#secure"   class="tab-btn secure">🔒 Payments</a>
    <a href="#support"  class="tab-btn support">🎧 Support</a>
</div>

<div class="container">

    <!-- ═══ DELIVERY ═══ -->
    <div class="policy-section" id="delivery">
        <div class="policy-header delivery">
            <div class="icon">🚚</div>
            <div>
                <h2>Delivery Policy</h2>
                <p>How we get your order to your door</p>
            </div>
        </div>
        <div class="policy-body">

            <div class="rule">
                <div class="rule-icon green">🎁</div>
                <div class="rule-text">
                    <h4>Free Shipping <span class="badge free">FREE</span></h4>
                    <p>Orders worth <strong>৳500 or more</strong> get free home delivery anywhere in Bangladesh. No coupon needed — it's automatic at checkout.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon blue">💸</div>
                <div class="rule-text">
                    <h4>Small Order Charge</h4>
                    <p>If your order total is below ৳500, a small delivery fee of <strong>৳50–৳80</strong> applies depending on your area.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon purple">⚡</div>
                <div class="rule-text">
                    <h4>Delivery Time <span class="badge fast">FAST</span></h4>
                    <p><strong>Dhaka city:</strong> 1–2 business days. <strong>Outside Dhaka:</strong> 3–5 business days. Orders placed before 2 PM are processed the same day.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon orange">📦</div>
                <div class="rule-text">
                    <h4>Order Tracking</h4>
                    <p>Once your order is shipped, you'll get an SMS with a tracking link. You can also track it from your <strong>My Orders</strong> page.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon cyan">🌐</div>
                <div class="rule-text">
                    <h4>We Deliver Everywhere in Bangladesh</h4>
                    <p>From Dhaka to Chittagong, Sylhet to Rajshahi — we deliver to all 64 districts. Remote areas may take 1–2 extra days.</p>
                </div>
            </div>

            <div class="note">
                ⚠️ <span>Public holidays and natural disasters may cause short delays. We'll always send you an update via SMS or email if this happens.</span>
            </div>
        </div>
    </div>

    <!-- ═══ RETURNS ═══ -->
    <div class="policy-section" id="returns">
        <div class="policy-header returns">
            <div class="icon">🔄</div>
            <div>
                <h2>Return & Refund Policy</h2>
                <p>Not happy? We make it easy to return</p>
            </div>
        </div>
        <div class="policy-body">

            <div class="rule">
                <div class="rule-icon pink">📅</div>
                <div class="rule-text">
                    <h4>7-Day Return Window</h4>
                    <p>You have <strong>7 days</strong> from delivery to request a return. After 7 days, we can't accept returns — so check your items quickly!</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon green">✅</div>
                <div class="rule-text">
                    <h4>What Can Be Returned</h4>
                    <p>Items that are <strong>unused, undamaged, and in original packaging</strong>. This includes electronics, clothing, and accessories — as long as tags are still on.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon red">❌</div>
                <div class="rule-text">
                    <h4>What Cannot Be Returned</h4>
                    <p>Perishable goods (food, medicines), underwear, swimwear, digital downloads, and items that were clearly used or damaged by the customer.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon blue">💳</div>
                <div class="rule-text">
                    <h4>How to Get Your Refund</h4>
                    <p>Once we receive and inspect the returned item, your refund is processed within <strong>3–5 business days</strong>. Money goes back to your original payment method or as store credit.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon purple">🔁</div>
                <div class="rule-text">
                    <h4>Exchange Instead of Refund</h4>
                    <p>Prefer a different size or color? We offer free exchanges! Just request an exchange instead of a refund when you contact support.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon orange">🚚</div>
                <div class="rule-text">
                    <h4>Who Pays for Return Shipping?</h4>
                    <p>If the item is <strong>defective or wrong</strong>, we pay for pickup. If you simply changed your mind, you cover the return shipping cost (around ৳60–৳100).</p>
                </div>
            </div>

            <div class="note">
                ⚠️ <span>Please take a photo or video of the item before returning it. This helps us process your refund faster and protects you in case of any disputes.</span>
            </div>
        </div>
    </div>

    <!-- ═══ SECURE PAYMENTS ═══ -->
    <div class="policy-section" id="secure">
        <div class="policy-header secure">
            <div class="icon">🔒</div>
            <div>
                <h2>Payment Security Policy</h2>
                <p>Your money is always safe with us</p>
            </div>
        </div>
        <div class="policy-body">

            <div class="rule">
                <div class="rule-icon blue">🛡️</div>
                <div class="rule-text">
                    <h4>SSL Encrypted Checkout <span class="badge safe">SAFE</span></h4>
                    <p>Every payment on BanglaBazaar uses <strong>SSL encryption</strong>. This means your card details are scrambled and cannot be read by anyone — not even us.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon green">💳</div>
                <div class="rule-text">
                    <h4>Ways You Can Pay</h4>
                    <p>We accept <strong>bKash, Nagad, Rocket</strong> (mobile banking), all major <strong>debit/credit cards</strong> (Visa, Mastercard), and <strong>Cash on Delivery</strong> (COD).</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon purple">🔐</div>
                <div class="rule-text">
                    <h4>We Never Store Your Card Info</h4>
                    <p>BanglaBazaar does <strong>not</strong> save your card number on our servers. Payments are handled by certified payment gateways that meet international security standards.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon cyan">🏦</div>
                <div class="rule-text">
                    <h4>Cash on Delivery (COD)</h4>
                    <p>Don't want to pay online? That's fine! Choose COD at checkout and pay when the delivery person arrives at your door. No extra charges.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon orange">⚡</div>
                <div class="rule-text">
                    <h4>Instant Payment Confirmation</h4>
                    <p>After a successful payment, you'll receive an SMS and email confirmation within a few seconds. If you don't get it, check spam — or contact support.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon red">🚫</div>
                <div class="rule-text">
                    <h4>We Will NEVER Ask for Your PIN or OTP</h4>
                    <p>Our team will <strong>never</strong> call or message you asking for your bKash PIN, card number, or OTP. If someone claims to be from BanglaBazaar and asks this — it's a scam. Report it immediately.</p>
                </div>
            </div>

            <div class="note">
                ⚠️ <span>If you notice any unauthorized charge from BanglaBazaar, contact us within 24 hours. We'll investigate and refund if confirmed as an error.</span>
            </div>
        </div>
    </div>

    <!-- ═══ CUSTOMER SUPPORT ═══ -->
    <div class="policy-section" id="support">
        <div class="policy-header support">
            <div class="icon">🎧</div>
            <div>
                <h2>Customer Support Policy</h2>
                <p>We're here for you — always</p>
            </div>
        </div>
        <div class="policy-body">

            <div class="rule">
                <div class="rule-icon teal">🕐</div>
                <div class="rule-text">
                    <h4>24/7 Support — Always On</h4>
                    <p>Our support team is available <strong>24 hours a day, 7 days a week</strong> — including weekends and public holidays. We never close.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon blue">📞</div>
                <div class="rule-text">
                    <h4>How to Reach Us</h4>
                    <p>
                        📲 <strong>Phone/WhatsApp:</strong> 01XXXXXXXXX<br>
                        📧 <strong>Email:</strong> support@banglabazaar.com<br>
                        💬 <strong>Live Chat:</strong> Click the chat bubble at the bottom right of any page
                    </p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon green">⏱️</div>
                <div class="rule-text">
                    <h4>How Fast We Reply</h4>
                    <p>
                        <strong>Live Chat:</strong> Under 2 minutes<br>
                        <strong>Phone:</strong> Answered immediately<br>
                        <strong>Email:</strong> Within 6 hours (usually much faster)
                    </p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon purple">🎯</div>
                <div class="rule-text">
                    <h4>What We Can Help With</h4>
                    <p>Order tracking, returns and refunds, payment issues, product questions, account problems, complaints, and general shopping help. If we can't solve it instantly, we'll escalate it to a senior agent.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon orange">🤝</div>
                <div class="rule-text">
                    <h4>Our Promise to You</h4>
                    <p>Every complaint is taken seriously. We aim to <strong>fully resolve</strong> all issues within <strong>48 hours</strong>. If your issue takes longer, we'll keep you updated every step of the way.</p>
                </div>
            </div>

            <div class="rule">
                <div class="rule-icon pink">⭐</div>
                <div class="rule-text">
                    <h4>Feedback & Reviews</h4>
                    <p>After your issue is resolved, we may ask for a quick rating. Your honest feedback helps us improve. We read every single response.</p>
                </div>
            </div>

            <div class="note">
                ⚠️ <span>Please be respectful when contacting support. Our agents are here to help and deserve kindness. Abusive behaviour may result in account restrictions.</span>
            </div>
        </div>
    </div>

    <!-- ── Summary ── -->
    <div class="summary">
        <h3>🛍️ Shop with Full Confidence</h3>
        <p>These policies exist to protect you. If anything ever feels unclear, just ask — we're here 24/7.</p>
        <a href="homepage.php"><i class="fas fa-arrow-left"></i> Back to Shopping</a>
    </div>

</div>

<script>
// Smooth scroll for tab buttons
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            const offset = 80; // account for sticky tabs
            const top = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top, behavior: 'smooth' });
        }
    });
});

// Highlight section on scroll
const sections = document.querySelectorAll('.policy-section');
const tabs = document.querySelectorAll('.tab-btn');
window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => {
        if (window.scrollY >= s.offsetTop - 120) current = s.id;
    });
    tabs.forEach(t => {
        t.style.opacity = t.getAttribute('href') === '#' + current ? '1' : '0.6';
    });
});
</script>

</body>
</html>