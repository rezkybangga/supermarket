<?php
require 'config/db.php';

// Cek Login
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

// --- 1. AMBIL FILTER DARI URL ---
$type = $_GET['type'] ?? '';
$startDate = $_GET['start_date'] ?? '';
$endDate = $_GET['end_date'] ?? '';

// --- 2. LOGIKA PAGINATION ---
$limit = 15; // Batas data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// --- 3. SIAPKAN QUERY DASAR & FILTER ---
$where = [];
$params = [];

if (!empty($type)) {
    $where[] = "s.type = ?";
    $params[] = $type;
}
if (!empty($startDate)) {
    $where[] = "DATE(s.created_at) >= ?";
    $params[] = $startDate;
}
if (!empty($endDate)) {
    $where[] = "DATE(s.created_at) <= ?";
    $params[] = $endDate;
}

// Gabungkan Filter WHERE
$whereClause = "";
if (count($where) > 0) {
    $whereClause = " WHERE " . implode(" AND ", $where);
}

// --- 4. HITUNG TOTAL DATA (UNTUK PAGINATION) ---
$countSql = "SELECT COUNT(*) FROM stock_logs s " . $whereClause;
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalData = $stmtCount->fetchColumn();
$totalPages = ceil($totalData / $limit);

// --- 5. AMBIL DATA UTAMA (DENGAN LIMIT & OFFSET) ---
$sql = "SELECT s.*, p.name, p.unit, p.cost 
        FROM stock_logs s 
        JOIN products p ON p.id = s.product_id
        $whereClause
        ORDER BY s.id DESC
        LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Stok
        </h4>
        <span class="badge bg-light text-dark border">
            Total: <?= number_format($totalData) ?> Data
        </span>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row g-2 align-items-end">
                    
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Jenis Stok</label>
                        <select name="type" class="form-select border-secondary">
                            <option value="">-- Semua --</option>
                            <option value="IN" <?= $type == 'IN' ? 'selected' : '' ?>>Barang Masuk (IN)</option>
                            <option value="OUT" <?= $type == 'OUT' ? 'selected' : '' ?>>Barang Keluar (OUT)</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control border-secondary" value="<?= $startDate ?>">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control border-secondary" value="<?= $endDate ?>">
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark w-100 fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <a href="stock_history.php" class="btn btn-light border w-100 text-danger" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                            <th class="ps-4 py-3">Produk</th>
                            <th class="py-3">Harga Beli</th>
                            <th class="text-center py-3">Qty</th>
                            <th class="py-3">Satuan</th>
                            <th class="text-center py-3">Status</th>
                            <th class="py-3">Keterangan</th>
                            <th class="py-3 text-end pe-4">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($data as $d): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block"><?= htmlspecialchars($d['name']) ?></span>
                            </td>
                            <td>
                                <span class="text-muted">Rp <?= number_format($d['cost'], 0, ',', '.') ?></span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold fs-6"><?= $d['qty'] ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= strtoupper($d['unit']) ?></span>
                            </td>
                            <td class="text-center">
                                <?php if($d['type'] == 'IN'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill border border-success border-opacity-25">
                                        <i class="bi bi-arrow-down-circle-fill me-1"></i> MASUK
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill border border-danger border-opacity-25">
                                        <i class="bi bi-arrow-up-circle-fill me-1"></i> KELUAR
                                    </span>
                                <?php endif ?>
                            </td>
                            <td class="text-muted small">
                                <i class="bi bi-card-text me-1 opacity-50"></i>
                                <?= htmlspecialchars($d['note'] ?? '-') ?>
                            </td>
                            <td class="text-end pe-4 text-secondary small">
                                <div><?= date('d M Y', strtotime($d['created_at'])) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= date('H:i', strtotime($d['created_at'])) ?> WIB
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>

                    <?php if(empty($data)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-1 d-block mb-2 opacity-25"></i>
                                Tidak ada riwayat stok yang ditemukan.
                            </td>
                        </tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-end">
            
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-secondary" href="?page=<?= $page-1 ?>&type=<?= $type ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>">
                    &laquo; Prev
                </a>
            </li>

            <li class="page-item disabled">
                <span class="page-link border-0 text-dark fw-bold">
                    Halaman <?= $page ?> dari <?= $totalPages ?>
                </span>
            </li>

            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-primary fw-bold" href="?page=<?= $page+1 ?>&type=<?= $type ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>">
                    Next &raquo;
                </a>
            </li>

        </ul>
    </nav>
    <?php endif ?>

</div>

<?php include 'partials/footer.php'; ?>