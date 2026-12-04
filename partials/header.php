<?php
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$appSettings = getAppSettings($pdo);
$role = $_SESSION['user']['role'] ?? '';
$username = $_SESSION['user']['username'] ?? 'User';
$isFullAccess = ($role === 'admin' || $role === 'owner');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($appSettings['app_name']) ?> | <?= htmlspecialchars($appSettings['sidebar_store_name']) ?></title>

  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 16 16%22><path fill=%22%230f172a%22 d=%22M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.371 2.371 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976l2.61-3.045zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0zM1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h1a.5.5 0 0 1-1 1H2a.5.5 0 0 1-1-1V9a.5.5 0 0 1 .5-.5z%22/></svg>">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    /* ===== GLOBAL STYLE ===== */
    body { 
        background-color: #f1f5f9; 
        font-family: 'Nunito', sans-serif; 
        font-size: 0.9rem; 
    }

    /* ===== NAVBAR (TOP HEADER) - NAVY STYLE ===== */
    .navbar { 
        background-color: #0f172a !important; /* Warna Navy Gelap */
        border-bottom: 1px solid #1e293b;
        height: 60px;
        z-index: 1050;
    }
    .navbar-brand { 
        font-weight: 800; 
        color: #ffffff !important; /* Teks Putih */
        letter-spacing: 0.5px;
    }

    /* ===== SIDEBAR (LEFT) - NAVY STYLE ===== */
    .sidebar { 
        background-color: #0f172a; 
        border-right: 1px solid #1e293b; 
        min-height: calc(100vh - 60px);
        color: #94a3b8; 
    }

    /* Sidebar Links */
    .sidebar .nav-link { 
        color: #cbd5e1; 
        padding: 10px 16px; 
        margin-bottom: 4px; 
        border-radius: 8px; 
        font-weight: 500; 
        transition: all 0.2s;
        display: flex;
        align-items: center;
    }
    
    .sidebar .nav-link i { 
        width: 24px; 
        font-size: 1.1rem; 
        color: #94a3b8; 
        transition: color 0.2s;
    }

    /* Hover Effect */
    .sidebar .nav-link:hover { 
        background-color: rgba(255, 255, 255, 0.1); 
        color: #fff; 
    }
    .sidebar .nav-link:hover i { color: #fff; }

    /* Active Effect */
    .sidebar .nav-link.active { 
        background: #3b82f6; 
        color: #fff; 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
    }
    .sidebar .nav-link.active i { color: #fff; }

    /* Sidebar Store Header */
    .sidebar-store-box {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid #1e293b;
        border-radius: 10px;
        padding: 12px 14px;
        margin: 0 4px 12px;
    }
    .sidebar-store-name {
        color: #ffffff;
        font-weight: 800;
        font-size: 0.95rem;
        line-height: 1.25;
    }
    .sidebar-app-name {
        color: #60a5fa;
        font-size: 0.72rem;
        font-weight: 600;
    }
    .sidebar-store-addr {
        color: #94a3b8;
        font-size: 0.72rem;
        margin-top: 4px;
        line-height: 1.3;
    }

    /* Sidebar Labels */
    .sidebar-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b; 
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 0.5rem;
        padding-left: 1rem;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content { 
        padding: 25px; 
    }

    /* ===== UTILS ===== */
    .card { 
        border: none; 
        border-radius: 12px; 
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
    }
    
    .live-clock {
        font-family: 'Consolas', monospace;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.1); 
        padding: 6px 12px;
        border-radius: 6px;
        color: #e2e8f0;
        border: 1px solid #334155;
    }
  </style>
</head>

<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container-fluid px-4">
    
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <i class="bi bi-box-seam-fill text-primary"></i> 
        <span class="text-white"><?= htmlspecialchars($appSettings['sidebar_store_name']) ?></span>
        <small class="text-secondary fw-normal d-none d-lg-inline" style="font-size: 0.72rem;">• <?= htmlspecialchars($appSettings['app_name']) ?></small>
    </a>

    <div class="d-flex align-items-center gap-3">
        
        <div id="clock" class="live-clock d-none d-md-block small">--:--</div>

        <div class="d-flex align-items-center gap-2 border-start border-secondary ps-3 ms-2">
            <div class="text-end lh-1">
                <div class="fw-bold text-white"><?= htmlspecialchars($username) ?></div>
                <small class="text-secondary text-uppercase" style="font-size: 10px;"><?= $role ?></small>
            </div>
            
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="bi bi-person-fill"></i>
            </div>
        </div>

        <a href="logout.php" class="btn btn-sm btn-outline-danger border-0" title="Keluar">
            <i class="bi bi-power fs-5"></i>
        </a>

    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <div class="col-md-2 sidebar d-none d-md-block py-3">
      <div class="sidebar-store-box">
        <div class="sidebar-store-name">
          <i class="bi bi-shop me-1 text-primary"></i> <?= htmlspecialchars($appSettings['sidebar_store_name']) ?>
        </div>
        <div class="sidebar-app-name mt-1"><?= htmlspecialchars($appSettings['app_name']) ?></div>
        <?php if(!empty($appSettings['store_address'])): ?>
          <div class="sidebar-store-addr">
            <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($appSettings['store_address']) ?>
          </div>
        <?php endif; ?>
      </div>
      <ul class="nav flex-column">
        
        <?php if($isFullAccess): ?>
            <div class="sidebar-label">Main Menu</div>
            
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>" href="users.php">
                    <i class="bi bi-people-fill"></i> Users
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='customers.php'?'active':'' ?>" href="customers.php">
                    <i class="bi bi-person-badge-fill"></i> Pelanggan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='categories.php'?'active':'' ?>" href="categories.php">
                    <i class="bi bi-tags-fill"></i> Kategori
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='products.php'?'active':'' ?>" href="products.php">
                    <i class="bi bi-box-seam-fill"></i> Produk
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['barcode_manager.php','print_barcode.php']) ? 'active' : '' ?>" href="barcode_manager.php">
                    <i class="bi bi-upc-scan"></i> Barcode
                </a>
            </li>
        <?php endif; ?>

        <div class="sidebar-label">Transaksi</div>

        <li class="nav-item">
            <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['pos.php','kasir.php']) ? 'active' : '' ?>" href="pos.php">
                <i class="bi bi-cart4"></i> Kasir / POS
            </a>
        </li>

        <?php if($isFullAccess): ?>
            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='stock_in.php'?'active':'' ?>" href="stock_in.php">
                    <i class="bi bi-box-arrow-in-down"></i> Stok Masuk
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='low_stock.php'?'active':'' ?>" href="low_stock.php">
                    <i class="bi bi-exclamation-triangle-fill"></i> Stok Menipis
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='stock_history.php'?'active':'' ?>" href="stock_history.php">
                    <i class="bi bi-clock-history"></i> Riwayat Stok
                </a>
            </li>

            <div class="sidebar-label">Laporan</div>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='reports.php'?'active':'' ?>" href="reports.php">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i> Laporan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='reset_data.php'?'active':'' ?>" href="reset_data.php">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset Data
                </a>
            </li>

            <div class="sidebar-label">Sistem</div>

            <li class="nav-item">
                <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='settings.php'?'active':'' ?>" href="settings.php">
                    <i class="bi bi-gear-fill"></i> Pengaturan
                </a>
            </li>
        <?php endif; ?>

      </ul>
    </div>

    <div class="col-md-10 main-content">

    <script>
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
        const dateString = now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' });
        
        document.getElementById('clock').innerHTML = `<i class="bi bi-clock me-1"></i> ${dateString} | ${timeString}`;
    }
    
    setInterval(updateClock, 1000);
    updateClock();
    </script>