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
        background-color: #f3f4f6; 
        min-height: 100vh; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-family: 'Nunito', sans-serif; 
    }
    
    .login-box { 
        width: 100%; 
        max-width: 400px; 
        background: #fff; 
        border-radius: 16px; 
        padding: 40px 30px; 
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Logo Container Style */
    .logo-container {
        display: flex;
        justify-content: center;
        margin-bottom: 25px;
    }
    
    .logo-circle {
        width: 80px;
        height: 80px;
        background-color: rgba(15, 23, 42, 0.05); /* Navy transparan */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a; /* Warna Navy */
        font-size: 2.5rem;
    }

    .form-control { 
        height: 45px; 
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
    }
    
    .form-control:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.1);
        background-color: #fff;
    }

    .btn-login { 
        background-color: #0f172a; /* Navy Color */
        border-color: #0f172a;
        color: #fff; 
        height: 45px; 
        font-weight: 700; 
        border-radius: 8px;
        transition: all 0.2s;
        letter-spacing: 0.5px;
    }
    
    .btn-login:hover { 
        background-color: #1e293b; 
        border-color: #1e293b;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        color: #fff;
    }

    .input-group-text {
        background-color: #f9fafb;
        border: 1px solid #e5e7eb;
        border-right: none;
    }
</style>
</head>

<body>

<div class="login-box">
    
    <div class="logo-container">
        <div class="logo-circle">
            <i class="bi bi-shop-window"></i>
        </div>
    </div>

    <div class="text-center mb-4">
        <h4 class="fw-bolder text-dark mb-1"><?= htmlspecialchars($appSettings['login_store_name']) ?></h4>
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
            <div class="input-group">
                <span class="input-group-text rounded-start-2"><i class="bi bi-person text-muted"></i></span>
                <input class="form-control border-start-0 ps-2" name="username" required autofocus placeholder="Masukkan username">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary small fw-bold ms-1">Password</label>
            <div class="input-group">
                <span class="input-group-text rounded-start-2"><i class="bi bi-lock text-muted"></i></span>
                <input type="password" class="form-control border-start-0 ps-2" name="password" required placeholder="Masukkan password">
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
</body>
</html>