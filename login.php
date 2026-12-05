<?php
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$appSettings = getAppSettings($pdo);

// 1. CEK LOGIN
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] == 'kasir') {
        header("Location: set_shift.php"); 
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = false;

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 2. CEK DATABASE
    $q = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $q->execute([$username]);
    $user = $q->fetch();

    // 3. VERIFIKASI PASSWORD
    if ($user && $user['password'] === md5($password)) {
        
        // SIMPAN SESSION
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
            'email'    => $user['email'],
            'shift'    => null 
        ];

        setFlash('success', 'Login Berhasil', 'Selamat datang, ' . $user['username'] . '!');

        // 4. REDIRECT SESUAI ROLE
        if ($user['role'] == 'kasir') {
            header("Location: set_shift.php");
        } else {
            header("Location: index.php");
        }
        exit;

    } else {
        $error = true;
        setFlash('error', 'Login Gagal', 'Username atau Password salah!');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | <?= htmlspecialchars($appSettings['login_store_name']) ?></title>

<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 16%22><path fill=%22%230f172a%22 d=%22M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h1a.5.5 0 0 1-1 1H2a.5.5 0 0 1-1-1V9a.5.5 0 0 1 .5-.5z%22/></svg>">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body { 
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        min-height: 100vh; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-family: 'Nunito', sans-serif;
        padding: 16px;
    }
    
    .login-box { 
        width: 100%; 
        max-width: 400px; 
        background: #fff; 
        border-radius: 16px; 
        padding: 40px 30px; 
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        animation: loginBoxIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Logo Container Style */
    .logo-container {
        display: flex;
        justify-content: center;
        margin-bottom: 22px;
    }
    
    .logo-circle {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.06), rgba(37, 99, 235, 0.12));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        font-size: 2.5rem;
        overflow: hidden;
        animation: logoFloat 3.4s ease-in-out infinite;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    }
    .logo-circle:hover,
    .logo-circle.is-touched {
        transform: scale(1.08) rotate(-4deg);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.18);
    }

    /* Animasi Tulisan Nama Toko (Mengetik dari Awal) */
    .store-title {
        font-weight: 800;
        letter-spacing: 0.6px;
        min-height: 1.4em;
        background: linear-gradient(110deg, #0f172a 20%, #2563eb 45%, #38bdf8 50%, #2563eb 55%, #0f172a 80%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: storeShimmer 4.2s linear infinite;
        display: inline-block;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: default;
    }
    .store-title:hover,
    .store-title.is-touched {
        transform: scale(1.05) translateY(-2px);
    }
    .typing-cursor {
        display: inline-block;
        margin-left: 2px;
        color: #2563eb;
        font-weight: 700;
        animation: cursorBlink 0.75s step-end infinite;
    }
    @keyframes cursorBlink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    /* Animasi Kolom Input saat Disentuh / Hover / Fokus */
    .input-group-animated {
        border-radius: 10px;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    }
    .input-group-animated:hover,
    .input-group-animated:focus-within,
    .input-group-animated.is-touched {
        transform: translateY(-3px) scale(1.015);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    }

    .form-control { 
        height: 45px; 
        border-radius: 0 10px 10px 0 !important;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: none;
        background-color: #fff;
    }

    .input-group-text {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-right: none;
        border-radius: 10px 0 0 10px !important;
        transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }
    .input-group-text i {
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.2s ease;
    }
    .input-group-animated:hover .input-group-text,
    .input-group-animated:focus-within .input-group-text,
    .input-group-animated.is-touched .input-group-text {
        border-color: #2563eb;
        background-color: #fff;
    }
    .input-group-animated:hover .form-control,
    .input-group-animated:focus-within .form-control,
    .input-group-animated.is-touched .form-control {
        border-color: #2563eb;
    }
    .input-group-animated:hover .input-group-text i,
    .input-group-animated:focus-within .input-group-text i,
    .input-group-animated.is-touched .input-group-text i {
        color: #2563eb !important;
        transform: scale(1.18);
    }

    /* Animasi Tombol Login */
    .btn-login { 
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-color: #0f172a;
        color: #fff; 
        height: 46px; 
        font-weight: 700; 
        border-radius: 10px;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease, background 0.25s ease;
        letter-spacing: 0.5px;
    }
    .btn-login::after {
        content: "";
        position: absolute;
        top: 0;
        left: -75%;
        width: 50%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        transform: skewX(-20deg);
        transition: left 0.55s ease;
    }
    .btn-login:hover,
    .btn-login.is-touched { 
        background: linear-gradient(135deg, #1e293b 0%, #2563eb 100%);
        border-color: #1e293b;
        box-shadow: 0 10px 22px rgba(15, 23, 42, 0.25);
        color: #fff;
        transform: translateY(-3px) scale(1.02);
    }
    .btn-login:hover::after,
    .btn-login.is-touched::after {
        left: 130%;
    }
    .btn-login:active {
        transform: translateY(0) scale(0.98);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }
    .btn-login i {
        display: inline-block;
        transition: transform 0.25s ease;
    }
    .btn-login:hover i,
    .btn-login.is-touched i {
        transform: translateX(4px);
    }

    @keyframes loginBoxIn {
        from { opacity: 0; transform: translateY(18px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes logoFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    @keyframes storeShimmer {
        0% { background-position: 0% center; }
        100% { background-position: 220% center; }
    }
    @keyframes storePulse {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-2px); }
    }
</style>
</head>

<body>

<div class="login-box">
    
    <div class="logo-container">
        <div class="logo-circle">
            <?= renderStoreLogoHtml($appSettings) ?>
        </div>
    </div>

    <div class="text-center mb-4">
        <h4 class="store-title mb-1"><span id="storeTypingText" data-text="<?= htmlspecialchars($appSettings['login_store_name'], ENT_QUOTES) ?>"><?= htmlspecialchars($appSettings['login_store_name']) ?></span><span class="typing-cursor" aria-hidden="true">|</span></h4>
        <small class="text-muted d-block"><?= htmlspecialchars($appSettings['app_name']) ?></small>
        <?php if (!empty($appSettings['store_address'])): ?>
            <small class="text-secondary d-block mt-1" style="font-size: 0.78rem;">
                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($appSettings['store_address']) ?>
            </small>
        <?php endif; ?>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger d-flex align-items-center p-2 small mb-4 rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div>Username atau Password salah!</div>
        </div>
    <?php endif; ?>

    <form method="post" data-loading-text="Memverifikasi login...">
        <div class="mb-3">
            <label class="form-label text-secondary small fw-bold ms-1">Username</label>
            <div class="input-group input-group-animated">
                <span class="input-group-text rounded-start-2"><i class="bi bi-person text-muted"></i></span>
                <input id="loginUsername" class="form-control border-start-0 ps-2" name="username" required autofocus placeholder="Masukkan username" data-placeholder-text="Masukkan username">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary small fw-bold ms-1">Password</label>
            <div class="input-group input-group-animated">
                <span class="input-group-text rounded-start-2"><i class="bi bi-lock text-muted"></i></span>
                <input id="loginPassword" type="password" class="form-control border-start-0 ps-2" name="password" required placeholder="Masukkan password" data-placeholder-text="Masukkan password">
            </div>
        </div>

        <button class="btn btn-login w-100" name="login">
            MASUK <i class="bi bi-box-arrow-in-right ms-1"></i>
        </button>

        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted fw-semibold" style="font-size: 0.75rem;">
                &copy; <?= date('Y') ?> <?= htmlspecialchars($appSettings['app_name']) ?> <br> 
                <span class="opacity-75 fw-normal">Dev: rezkybangga@gmail.com</span>
            </small>
        </div>
    </form>

</div>

<?php include 'partials/ui_feedback.php'; ?>
<script>
  document.querySelectorAll('.input-group-animated, .btn-login, .store-title, .logo-circle').forEach(function (el) {
    el.addEventListener('touchstart', function () {
      el.classList.add('is-touched');
    }, { passive: true });
    el.addEventListener('touchend', function () {
      setTimeout(function () { el.classList.remove('is-touched'); }, 350);
    }, { passive: true });
  });

  // Animasi mengetik dari awal pada nama toko
  (function () {
    var titleEl = document.getElementById('storeTypingText');
    if (!titleEl) return;
    var fullText = titleEl.getAttribute('data-text') || titleEl.textContent || '';
    var idx = 0;

    function runTitleTypewriter() {
      titleEl.textContent = fullText.slice(0, idx);
      if (idx < fullText.length) {
        idx++;
        setTimeout(runTitleTypewriter, 70);
      } else {
        setTimeout(function () {
          idx = 0;
          runTitleTypewriter();
        }, 2800);
      }
    }

    titleEl.textContent = '';
    setTimeout(runTitleTypewriter, 200);
  })();

  // Animasi mengetik dari awal pada placeholder kolom username & password
  (function () {
    function startPlaceholderTypewriter(inputId, initialDelay, speedMs) {
      var input = document.getElementById(inputId);
      if (!input) return;
      var fullText = input.getAttribute('data-placeholder-text') || input.placeholder || '';
      var idx = 0;

      function tick() {
        if (input.value.length > 0) {
          setTimeout(tick, 400);
          return;
        }
        input.setAttribute('placeholder', fullText.slice(0, idx));
        if (idx < fullText.length) {
          idx++;
          setTimeout(tick, speedMs);
        } else {
          setTimeout(function () {
            idx = 0;
            tick();
          }, 2600);
        }
      }

      input.setAttribute('placeholder', '');
      setTimeout(tick, initialDelay);
    }

    startPlaceholderTypewriter('loginUsername', 250, 75);
    startPlaceholderTypewriter('loginPassword', 550, 75);
  })();
</script>
</body>
</html>