<?php
// 1. Load DB & session handler terlebih dahulu
require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =========================================
   VALIDASI USER
========================================= */
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Normalisasi data user (jaga-jaga error format)
if (is_string($_SESSION['user'])) {
    $_SESSION['user'] = [
        'id'       => 0,
        'username' => $_SESSION['user'],
        'role'     => 'kasir',
        'shift'    => null
    ];
}

// Inisialisasi key jika belum ada
$_SESSION['user']['shift'] = $_SESSION['user']['shift'] ?? null;

// Jika ADMIN yang login, tidak perlu pilih shift -> langsung ke Dashboard
if ($_SESSION['user']['role'] === 'admin') {
    header("Location: index.php"); 
    exit;
}

/* =========================================
   PROSES SIMPAN SHIFT
========================================= */
if (isset($_POST['shift'])) {
    
    // Validasi input
    if (!in_array($_POST['shift'], ['pagi','sore'])) {
        setFlash('error', 'Shift Tidak Valid', 'Silakan pilih shift kerja yang tersedia.');
        header("Location: set_shift.php");
        exit;
    }

    // SIMPAN KE SESSION
    $_SESSION['user']['shift'] = $_POST['shift'];
    setFlash('success', 'Shift Aktif', 'Shift ' . strtoupper($_POST['shift']) . ' dipilih. Selamat bertugas!');

    // REDIRECT KE HALAMAN KASIR UTAMA (pos.php)
    header("Location: pos.php");
    exit;
}

$appSettings = getAppSettings($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Shift - <?= htmlspecialchars($appSettings['app_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; font-family: system-ui, -apple-system, sans-serif; }
        .shift-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card-shift { width: 100%; max-width: 360px; border: none; border-radius: 15px; }
        .btn-shift { height: 80px; display: flex; flex-direction: column; justify-content: center; align-items: center; font-weight: bold; border-radius: 12px; transition: transform 0.2s; }
        .btn-shift:hover { transform: translateY(-3px); }
        .btn-pagi { background: linear-gradient(135deg, #0d6efd, #0a58ca); border: none; }
        .btn-sore { background: linear-gradient(135deg, #ffc107, #ffca2c); border: none; color: #000; }
    </style>
</head>
<body>

<div class="shift-container p-3">
    <div class="card card-shift shadow-lg p-4">
        <div class="text-center mb-4">
            <h4 class="fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['user']['username']) ?>!</h4>
            <p class="text-muted small">Silakan pilih shift kerja Anda hari ini.</p>
        </div>

        <form method="post" data-loading-text="Menyiapkan kasir...">
            <div class="d-grid gap-3">
                
                <button name="shift" value="pagi" class="btn btn-primary btn-shift btn-pagi text-white">
                    <span class="fs-5">🌤 SHIFT PAGI</span>
                    <span class="small fw-normal opacity-75">06:00 – 14:00</span>
                </button>

                <button name="shift" value="sore" class="btn btn-warning btn-shift btn-sore">
                    <span class="fs-5">🌙 SHIFT SORE</span>
                    <span class="small fw-normal opacity-75">14:00 – 22:00</span>
                </button>

            </div>
        </form>

        <div class="text-center mt-4">
            <a href="logout.php" class="text-decoration-none text-muted small">
                ← Kembali / Logout
            </a>
        </div>
    </div>
</div>

<?php include 'partials/ui_feedback.php'; ?>
</body>
</html>