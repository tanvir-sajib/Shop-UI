<?php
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

if (isset($_SESSION['user_id'])) {
    header('Location: homepage.php'); exit;
}

$login_error   = $_SESSION['login_error'] ?? '';
$reg_errors    = $_SESSION['register_errors'] ?? [];
$reg_old       = $_SESSION['register_old'] ?? [];
$reg_success   = isset($_GET['registered']) ? 'Account created! Please login.' : '';
$show_register = (!empty($reg_errors) || !empty($reg_old)) ? 'true' : 'false';

unset($_SESSION['login_error'], $_SESSION['register_errors'], $_SESSION['register_old']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BanglaBazaar — Login / Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --primary:   #6366f1;
            --primary-d: #4f46e5;
            --accent:    #f43f5e;
            --green:     #10b981;
            --bg:        #0f0f1a;
            --surface:   #1a1a2e;
            --surface2:  #16213e;
            --border:    rgba(255,255,255,0.08);
            --text:      #f1f5f9;
            --muted:     #94a3b8;
            --radius:    16px;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Animated background ── */
        .bg-orbs {
            position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none;
        }
        .orb {
            position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.25;
            animation: drift 12s ease-in-out infinite alternate;
        }
        .orb1 { width:500px; height:500px; background:#6366f1; top:-100px; left:-100px; animation-delay:0s; }
        .orb2 { width:400px; height:400px; background:#f43f5e; bottom:-80px; right:-80px; animation-delay:-4s; }
        .orb3 { width:300px; height:300px; background:#0ea5e9; top:40%; left:40%; animation-delay:-8s; }
        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(40px,30px) scale(1.08); }
        }

        /* ── Top bar ── */
        .topbar {
            position: relative; z-index: 10;
            padding: 18px 32px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: rgba(15,15,26,0.8);
            backdrop-filter: blur(12px);
        }
        .topbar .logo {
            font-family: 'Sora', sans-serif;
            font-weight: 800; font-size: 22px;
            background: linear-gradient(135deg, #6366f1, #f43f5e);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        .topbar a.back {
            color: var(--muted); font-size: 14px; text-decoration: none;
            display: flex; align-items: center; gap: 6px;
            transition: color .2s;
        }
        .topbar a.back:hover { color: var(--text); }

        /* ── Main layout ── */
        .auth-wrap {
            position: relative; z-index: 5;
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 20px;
        }

        .auth-card {
            width: 100%; max-width: 460px;
            background: rgba(26,26,46,0.85);
            backdrop-filter: blur(24px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 44px 40px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.5);
        }

        /* ── Tab switcher ── */
        .tab-bar {
            display: flex;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 32px;
        }
        .tab-btn {
            flex: 1; padding: 10px;
            border: none; background: none;
            color: var(--muted);
            font-family: 'Sora', sans-serif;
            font-weight: 600; font-size: 14px;
            border-radius: 9px; cursor: pointer;
            transition: all .25s;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            box-shadow: 0 4px 14px rgba(99,102,241,0.4);
        }

        /* ── Form ── */
        .form-panel { display: none; }
        .form-panel.active { display: block; }

        .form-title {
            font-family: 'Sora', sans-serif;
            font-size: 26px; font-weight: 800;
            margin-bottom: 6px;
        }
        .form-sub {
            color: var(--muted); font-size: 14px;
            margin-bottom: 28px;
        }

        .field {
            position: relative;
            margin-bottom: 18px;
        }
        .field label {
            display: block;
            font-size: 12px; font-weight: 700;
            letter-spacing: .8px; text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }
        .field .icon {
            position: absolute; left: 16px; bottom: 15px;
            color: var(--muted); font-size: 15px;
            pointer-events: none;
        }
        .field input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-family: 'Nunito', sans-serif;
            font-size: 15px;
            transition: border-color .2s, background .2s;
            outline: none;
        }
        .field input:focus {
            border-color: var(--primary);
            background: rgba(99,102,241,0.08);
        }
        .field input::placeholder { color: #475569; }

        /* eye toggle */
        .eye-btn {
            position: absolute; right: 14px; bottom: 14px;
            background: none; border: none;
            color: var(--muted); cursor: pointer; font-size: 16px;
            transition: color .2s;
        }
        .eye-btn:hover { color: var(--text); }

        /* strength bar */
        .strength-wrap { margin-top: 8px; }
        .strength-track {
            height: 4px; background: rgba(255,255,255,0.08);
            border-radius: 4px; overflow: hidden;
        }
        .strength-fill {
            height: 4px; width: 0; border-radius: 4px;
            transition: width .3s, background .3s;
        }
        .strength-label {
            font-size: 11px; color: var(--muted); margin-top: 4px;
        }

        /* forgot link */
        .forgot {
            text-align: right; margin-top: -10px; margin-bottom: 18px;
        }
        .forgot a {
            font-size: 13px; color: var(--primary); text-decoration: none;
        }
        .forgot a:hover { text-decoration: underline; }

        /* submit btn */
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            border: none; border-radius: 12px;
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s, opacity .2s;
            box-shadow: 0 6px 20px rgba(99,102,241,0.4);
            margin-bottom: 20px;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(99,102,241,0.55);
        }
        .submit-btn:active { transform: translateY(0); }

        /* divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            color: var(--muted); font-size: 12px; margin-bottom: 16px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: var(--border);
        }

        /* social */
        .social-row { display: flex; gap: 10px; margin-bottom: 24px; }
        .social-btn {
            flex: 1; padding: 12px;
            border-radius: 12px; border: 1px solid var(--border);
            background: rgba(255,255,255,0.04);
            color: var(--text); font-family: 'Nunito', sans-serif;
            font-weight: 700; font-size: 14px;
            cursor: pointer; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background .2s, border-color .2s;
        }
        .social-btn:hover { background: rgba(255,255,255,0.09); border-color: rgba(255,255,255,0.2); color: #fff; }
        .social-btn.fb i { color: #4267B2; }
        .social-btn.gg i { color: #DB4437; }

        /* alerts */
        .alert {
            padding: 12px 16px; border-radius: 10px;
            font-size: 14px; margin-bottom: 18px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .alert.error { background: rgba(244,63,94,0.12); border: 1px solid rgba(244,63,94,0.3); color: #fda4af; }
        .alert.success { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); color: #6ee7b7; }
        .alert ul { margin: 4px 0 0 16px; }

        /* checkbox */
        .check-row {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px;
        }
        .check-row input[type=checkbox] {
            width: 18px; height: 18px; accent-color: var(--primary);
            cursor: pointer;
        }
        .check-row label { font-size: 13px; color: var(--muted); cursor: pointer; }
        .check-row label a { color: var(--primary); text-decoration: none; }

        /* ── Forgot modal ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0; z-index: 1000;
            background: rgba(0,0,0,0.7); backdrop-filter: blur(4px);
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px;
            width: 90%; max-width: 400px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5);
            animation: slideUp .3s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }
        .modal-box h3 {
            font-family: 'Sora', sans-serif;
            font-size: 20px; font-weight: 800; margin-bottom: 8px;
        }
        .modal-box p { color: var(--muted); font-size: 14px; margin-bottom: 22px; }
        .modal-close {
            position: absolute; top: 16px; right: 20px;
            background: none; border: none; color: var(--muted);
            font-size: 20px; cursor: pointer;
        }
        .modal-close:hover { color: var(--text); }
        .modal-box .submit-btn { margin-bottom: 10px; }
        .cancel-btn {
            width: 100%; padding: 12px;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 12px; color: var(--muted);
            font-family: 'Nunito', sans-serif;
            font-size: 14px; cursor: pointer;
            transition: background .2s;
        }
        .cancel-btn:hover { background: rgba(255,255,255,0.09); }

        /* responsive */
        @media(max-width:480px) {
            .auth-card { padding: 32px 24px; }
            .social-row { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="bg-orbs">
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>
</div>

<div class="topbar">
    <a href="homepage.php" class="logo">🛍️ BanglaBazaar</a>
    <a href="homepage.php" class="back"><i class="fas fa-arrow-left"></i> Back to Shop</a>
</div>

<div class="auth-wrap">
    <div class="auth-card">

        <!-- Tab switcher -->
        <div class="tab-bar">
            <button class="tab-btn <?php echo $show_register==='false'?'active':''; ?>" onclick="switchTab('login')">Sign In</button>
            <button class="tab-btn <?php echo $show_register==='true'?'active':''; ?>" onclick="switchTab('register')">Create Account</button>
        </div>

        <!-- ═══ LOGIN ═══ -->
        <div class="form-panel <?php echo $show_register==='false'?'active':''; ?>" id="panel-login">
            <div class="form-title">Welcome back 👋</div>
            <div class="form-sub">Sign in to your BanglaBazaar account</div>

            <?php if ($login_error): ?>
            <div class="alert error"><i class="fas fa-circle-exclamation"></i> <?php echo htmlspecialchars($login_error); ?></div>
            <?php endif; ?>
            <?php if ($reg_success): ?>
            <div class="alert success"><i class="fas fa-circle-check"></i> <?php echo htmlspecialchars($reg_success); ?></div>
            <?php endif; ?>

            <form action="authenticate.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">

                <div class="field">
                    <label>Email Address</label>
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" placeholder="you@example.com" required autocomplete="email">
                </div>

                <div class="field">
                    <label>Password</label>
                    <i class="fas fa-lock icon"></i>
                    <input type="password" name="password" id="login-pass" placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="eye-btn" onclick="toggleEye('login-pass',this)"><i class="fas fa-eye"></i></button>
                </div>

                <div class="forgot">
                    <a href="#" onclick="openForgot(event)">Forgot Password?</a>
                </div>

                <button type="submit" class="submit-btn">Sign In <i class="fas fa-arrow-right"></i></button>
            </form>

            <div class="divider">or continue with</div>
            <div class="social-row">
                <a href="#" class="social-btn fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                <a href="#" class="social-btn gg"><i class="fab fa-google"></i> Google</a>
            </div>
        </div>

        <!-- ═══ REGISTER ═══ -->
        <div class="form-panel <?php echo $show_register==='true'?'active':''; ?>" id="panel-register">
            <div class="form-title">Join us today 🚀</div>
            <div class="form-sub">Create your free BanglaBazaar account</div>

            <?php if (!empty($reg_errors)): ?>
            <div class="alert error">
                <i class="fas fa-circle-exclamation"></i>
                <ul><?php foreach($reg_errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
            </div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">

                <div class="field">
                    <label>Full Name</label>
                    <i class="fas fa-user icon"></i>
                    <input type="text" name="name" placeholder="Your full name" required
                           value="<?php echo htmlspecialchars($reg_old['name'] ?? ''); ?>" autocomplete="name">
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" name="email" placeholder="you@example.com" required
                           value="<?php echo htmlspecialchars($reg_old['email'] ?? ''); ?>" autocomplete="email">
                </div>

                <div class="field">
                    <label>Password</label>
                    <i class="fas fa-lock icon"></i>
                    <input type="password" name="password" id="reg-pass" placeholder="Min 8 chars, 1 uppercase, 1 number"
                           required autocomplete="new-password" oninput="checkStrength(this.value)">
                    <button type="button" class="eye-btn" onclick="toggleEye('reg-pass',this)"><i class="fas fa-eye"></i></button>
                    <div class="strength-wrap">
                        <div class="strength-track"><div class="strength-fill" id="strength-fill"></div></div>
                        <div class="strength-label" id="strength-label"></div>
                    </div>
                </div>

                <div class="field">
                    <label>Confirm Password</label>
                    <i class="fas fa-shield-halved icon"></i>
                    <input type="password" name="confirm_password" id="conf-pass" placeholder="Repeat your password"
                           required autocomplete="new-password">
                    <button type="button" class="eye-btn" onclick="toggleEye('conf-pass',this)"><i class="fas fa-eye"></i></button>
                </div>

                <div class="check-row">
                    <input type="checkbox" id="agree" required>
                    <label for="agree">I agree to the <a href="policies.php">Terms & Policies</a></label>
                </div>

                <button type="submit" class="submit-btn">Create Account <i class="fas fa-arrow-right"></i></button>
            </form>

            <div class="divider">or continue with</div>
            <div class="social-row">
                <a href="#" class="social-btn fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                <a href="#" class="social-btn gg"><i class="fab fa-google"></i> Google</a>
            </div>
        </div>

    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal-overlay" id="forgotModal">
    <div class="modal-box" style="position:relative;">
        <button class="modal-close" onclick="closeForgot()"><i class="fas fa-xmark"></i></button>
        <h3>🔑 Reset Password</h3>
        <p>Enter your registered email and we'll send you a reset link.</p>
        <form action="forgot-password.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
            <div class="field">
                <label>Email Address</label>
                <i class="fas fa-envelope icon"></i>
                <input type="email" name="email" placeholder="you@example.com" required>
            </div>
            <button type="submit" class="submit-btn">Send Reset Link</button>
            <button type="button" class="cancel-btn" onclick="closeForgot()">Cancel</button>
        </form>
    </div>
</div>

<script>
    // Tab switch
    function switchTab(tab) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.form-panel').forEach(p => p.classList.remove('active'));
        document.getElementById('panel-' + tab).classList.add('active');
        event.currentTarget.classList.add('active');
    }

    // Show register tab via JS (for tab buttons)
    document.querySelectorAll('.tab-btn').forEach((btn, i) => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.form-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            const panels = ['panel-login', 'panel-register'];
            document.getElementById(panels[i]).classList.add('active');
        });
    });

    // Eye toggle
    function toggleEye(id, btn) {
        const inp = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            inp.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    // Password strength
    function checkStrength(val) {
        let score = 0;
        if (val.length >= 8) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const fill  = document.getElementById('strength-fill');
        const label = document.getElementById('strength-label');
        const levels = [
            { w:'15%', bg:'#ef4444', txt:'Very weak' },
            { w:'35%', bg:'#f97316', txt:'Weak' },
            { w:'60%', bg:'#eab308', txt:'Fair' },
            { w:'80%', bg:'#3b82f6', txt:'Good' },
            { w:'100%', bg:'#10b981', txt:'Strong 💪' },
        ];
        const lvl = levels[Math.min(score, 4)];
        fill.style.width = val.length ? lvl.w : '0';
        fill.style.background = lvl.bg;
        label.textContent = val.length ? lvl.txt : '';
        label.style.color = lvl.bg;
    }

    // Forgot modal
    function openForgot(e) { e.preventDefault(); document.getElementById('forgotModal').classList.add('open'); }
    function closeForgot() { document.getElementById('forgotModal').classList.remove('open'); }
    document.getElementById('forgotModal').addEventListener('click', function(e) {
        if (e.target === this) closeForgot();
    });
</script>
</body>
</html>