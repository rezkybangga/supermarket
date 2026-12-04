<?php 
require 'config/db.php';

// 1. CEK LOGIN
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

// 2. SET TIMEZONE
date_default_timezone_set('Asia/Jakarta'); 

include 'partials/header.php';

$today = date('Y-m-d');

/* ===============================
   DATA DASHBOARD (TANPA LABA)
================================ */

/* 1. TOTAL PENDAPATAN HARI INI */
$stmtIncome = $pdo->prepare("SELECT IFNULL(SUM(total),0) FROM invoices WHERE DATE(created_at) = ?");
$stmtIncome->execute([$today]);
$totalIncome = $stmtIncome->fetchColumn();

/* 2. BARANG MASUK HARI INI */
$stmtStockIn = $pdo->prepare("SELECT IFNULL(SUM(qty),0) FROM stock_logs WHERE type = 'IN' AND DATE(created_at) = ?");
$stmtStockIn->execute([$today]);
$stockIn = $stmtStockIn->fetchColumn();

/* 3. BARANG KELUAR HARI INI */
$stmtStockOut = $pdo->prepare("SELECT IFNULL(SUM(qty),0) FROM stock_logs WHERE type = 'OUT' AND DATE(created_at) = ?");
$stmtStockOut->execute([$today]);
$stockOut = $stmtStockOut->fetchColumn();

/* 4. OMSET PER SHIFT */
$stmtPagi = $pdo->prepare("SELECT IFNULL(SUM(total),0) FROM invoices WHERE shift = 'pagi' AND DATE(created_at) = ?");
$stmtPagi->execute([$today]);
$omsetPagi = $stmtPagi->fetchColumn();

$stmtSore = $pdo->prepare("SELECT IFNULL(SUM(total),0) FROM invoices WHERE shift = 'sore' AND DATE(created_at) = ?");
$stmtSore->execute([$today]);
$omsetSore = $stmtSore->fetchColumn();

/* 5. TOP 5 PRODUK TERLARIS */
$best = $pdo->query("
  SELECT p.name, SUM(i.qty) total_qty
  FROM invoice_items i
  JOIN products p ON p.id = i.product_id
  GROUP BY i.product_id
  ORDER BY total_qty DESC
  LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

/* 6. TRANSAKSI TERAKHIR (TOP 10) */
$recentTx = $pdo->prepare("SELECT * FROM invoices WHERE DATE(created_at) = ? ORDER BY id DESC LIMIT 10");
$recentTx->execute([$today]);
$transactions = $recentTx->fetchAll();

/* 7. STOK MENIPIS (<= 5) - Tampilkan maksimal 5 di Dashboard */
$totalLowStock = (int) $pdo->query("SELECT COUNT(*) FROM products WHERE inventory <= 5")->fetchColumn();
$lowStock = $pdo->query("SELECT id, name, inventory, unit FROM products WHERE inventory <= 5 ORDER BY inventory ASC, id DESC LIMIT 5")->fetchAll();
?>

<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard Overview
            </h4>
            <small class="text-muted">
                <i class="bi bi-calendar-check me-1"></i> <?= date('l, d F Y') ?>
            </small>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-uppercase fw-bold text-muted" style="letter-spacing: 0.5px;">Total Pendapatan</small>
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2">
                            <i class="bi bi-currency-dollar fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark">Rp <?= number_format($totalIncome) ?></h3>
                    <small class="text-success fw-bold"><i class="bi bi-graph-up-arrow me-1"></i> Hari Ini</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-uppercase fw-bold text-muted">Barang Masuk</small>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2">
                            <i class="bi bi-box-seam fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= number_format($stockIn) ?></h3>
                    <small class="text-primary fw-bold"><i class="bi bi-arrow-down-short"></i> Stok Bertambah (IN)</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-uppercase fw-bold text-muted">Barang Terjual</small>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2">
                            <i class="bi bi-cart-check fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= number_format($stockOut) ?></h3>
                    <small class="text-danger fw-bold"><i class="bi bi-arrow-up-short"></i> Stok Keluar (OUT)</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10 border-start border-4 border-info">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-info text-uppercase fw-bold mb-1"><i class="bi bi-sun-fill me-1"></i> Omset Pagi</h6>
                        <h4 class="mb-0 fw-bold text-dark">Rp <?= number_format($omsetPagi) ?></h4>
                    </div>
                    <i class="bi bi-brightness-high-fill fs-1 text-info opacity-25"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10 border-start border-4 border-warning">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-warning text-uppercase fw-bold mb-1 text-dark"><i class="bi bi-moon-stars-fill me-1"></i> Omset Sore</h6>
                        <h4 class="mb-0 fw-bold text-dark">Rp <?= number_format($omsetSore) ?></h4>
                    </div>
                    <i class="bi bi-moon-fill fs-1 text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-receipt me-2 text-primary"></i>Transaksi Terakhir Hari Ini</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr style="font-size: 0.85rem; text-transform: uppercase;">
                                    <th class="ps-4 py-3">Invoice</th>
                                    <th class="py-3">Jam</th>
                                    <th class="py-3 text-center">Shift</th>
                                    <th class="py-3">Metode</th>
                                    <th class="py-3 text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($transactions as $t): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold text-primary"><?= $t['invoice_no'] ?></span>
                                    </td>
                                    <td class="text-muted small">
                                        <i class="bi bi-clock me-1"></i><?= date('H:i', strtotime($t['created_at'])) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                            $s = strtolower($t['shift'] ?? '');
                                            $badgeClass = ($s == 'pagi') ? 'bg-info bg-opacity-10 text-info' : 
                                                         (($s == 'sore') ? 'bg-warning bg-opacity-10 text-warning' : 'bg-secondary');
                                            $iconShift = ($s == 'pagi') ? 'bi-sun' : 'bi-moon';
                                        ?>
                                        <span class="badge <?= $badgeClass ?> border border-opacity-10 rounded-pill px-3">
                                            <i class="bi <?= $iconShift ?> me-1"></i> <?= strtoupper($s ?: '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">
                                            <?= $t['payment_method'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-dark">
                                        Rp <?= number_format($t['total']) ?>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                                <?php if(empty($transactions)): ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block opacity-25 mb-2"></i>Belum ada transaksi hari ini.</td></tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if($totalLowStock > count($lowStock)): ?>
                <div class="card-footer bg-light border-0 text-center py-2">
                    <a href="low_stock.php" data-loading class="text-danger fw-bold text-decoration-none small">
                        Tampilkan Lebih Banyak (<?= number_format($totalLowStock - count($lowStock)) ?> produk lainnya) <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="mb-4 fw-bold text-dark"><i class="bi bi-trophy-fill me-2 text-warning"></i>Top 5 Produk Terlaris</h6>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                        <?php foreach($best as $i => $b): ?>
                        <tr>
                            <td width="30" class="text-center">
                                <span class="badge bg-light text-dark rounded-circle border" style="width:25px; height:25px; line-height:18px;"><?= $i+1 ?></span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block"><?= htmlspecialchars($b['name']) ?></span>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                                    <?= $b['total_qty'] ?> Terjual
                                </span>
                            </td>
                        </tr>
                        <?php endforeach ?>
                        <?php if(empty($best)): ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted small">Belum ada data penjualan</td></tr>
                        <?php endif ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm border-start border-4 border-danger">
                <div class="card-header bg-white py-2 border-0 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="mb-0 fw-bold text-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Perlu Restok / Stok Menipis (&lt;= 5)
                        </h6>
                        <?php if($totalLowStock > 0): ?>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">
                                <?= count($lowStock) ?> dari <?= number_format($totalLowStock) ?> produk
                            </span>
                        <?php endif; ?>
                    </div>
                    <a href="low_stock.php" data-loading class="btn btn-sm btn-light text-danger fw-bold border">
                        Tampilkan Lebih Banyak <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr style="font-size: 0.85rem; text-transform: uppercase;">
                                    <th class="ps-4 py-3">Nama Produk</th>
                                    <th class="text-center py-3">Sisa Stok</th>
                                    <th class="py-3">Satuan</th>
                                    <th class="text-end pe-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lowStock as $ls): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($ls['name']) ?></td>
                                    <td class="text-center">
                                        <span class="fw-bold fs-6 text-danger"><?= $ls['inventory'] ?></span>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?= strtoupper($ls['unit']) ?></span></td>
                                    <td class="text-end pe-4">
                                        <?php if($ls['inventory'] <= 0): ?>
                                            <span class="badge bg-danger rounded-pill px-3">HABIS</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark rounded-pill px-3">MENIPIS</span>
                                        <?php endif ?>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                                <?php if(empty($lowStock)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-success fw-bold">
                                        <i class="bi bi-check-circle-fill fs-3 d-block mb-2"></i>
                                        Semua Stok Aman!
                                    </td>
                                </tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php if($totalLowStock > count($lowStock)): ?>
                <div class="card-footer bg-light border-0 text-center py-2">
                    <a href="low_stock.php" data-loading class="text-danger fw-bold text-decoration-none small">
                        Tampilkan Lebih Banyak (<?= number_format($totalLowStock - count($lowStock)) ?> produk lainnya) <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php include 'partials/footer.php'; ?>