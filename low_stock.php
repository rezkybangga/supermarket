<?php
require_once 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!in_array($_SESSION['user']['role'] ?? '', ['admin', 'owner'], true)) {
    setFlash('error', 'Akses Ditolak', 'Halaman Stok Menipis hanya untuk Admin atau Owner.');
    header("Location: pos.php");
    exit;
}

/* --- FILTER & PAGINATION --- */
$q = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? 'all'; // all | empty | low
if (!in_array($status, ['all', 'empty', 'low'], true)) {
    $status = 'all';
}

$limit = 15;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

if ($status === 'empty') {
    $where[] = "inventory <= 0";
} elseif ($status === 'low') {
    $where[] = "inventory > 0 AND inventory <= 5";
} else {
    $where[] = "inventory <= 5";
}

if ($q !== '') {
    $where[] = "(name LIKE ? OR code LIKE ? OR barcode LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}

$whereSql = "WHERE " . implode(" AND ", $where);

$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM products {$whereSql}");
$stmtCount->execute($params);
$totalData = (int) $stmtCount->fetchColumn();
$totalPages = max(1, (int) ceil($totalData / $limit));

$sql = "SELECT id, code, barcode, name, inventory, unit, cost, price
        FROM products
        {$whereSql}
        ORDER BY inventory ASC, id DESC
        LIMIT {$limit} OFFSET {$offset}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-exclamation-triangle-fill me-2 text-danger"></i>Daftar Stok Menipis &amp; Habis
            </h4>
            <small class="text-muted">Produk dengan sisa stok &lt;= 5 yang perlu segera direstok.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2">
                Total: <?= number_format($totalData) ?> Produk
            </span>
            <a href="stock_in.php" data-loading class="btn btn-primary btn-sm fw-bold">
                <i class="bi bi-box-arrow-in-down me-1"></i> Input Stok Masuk
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted">Cari Produk</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-start-0 ps-0"
                               placeholder="Nama produk, kode, atau barcode..."
                               value="<?= htmlspecialchars($q) ?>">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">Filter Status Stok</label>
                    <select name="status" class="form-select">
                        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>Semua Perlu Restok (&lt;= 5)</option>
                        <option value="empty" <?= $status === 'empty' ? 'selected' : '' ?>>Stok Habis (&lt;= 0)</option>
                        <option value="low" <?= $status === 'low' ? 'selected' : '' ?>>Stok Menipis (1 - 5)</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark w-100 fw-bold">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    <?php if ($q !== '' || $status !== 'all'): ?>
                        <a href="low_stock.php" data-loading class="btn btn-light border text-danger" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr style="font-size: 0.85rem; text-transform: uppercase;">
                            <th class="ps-4 py-3">Produk</th>
                            <th class="text-end py-3">Harga Beli</th>
                            <th class="text-end py-3">Harga Jual</th>
                            <th class="text-center py-3">Sisa Stok</th>
                            <th class="py-3">Satuan</th>
                            <th class="text-center py-3">Status</th>
                            <th class="text-end pe-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark d-block"><?= htmlspecialchars($it['name']) ?></span>
                                <small class="text-muted font-monospace">
                                    <?= htmlspecialchars($it['code'] ?? '-') ?>
                                    <?= !empty($it['barcode']) ? ' | ' . htmlspecialchars($it['barcode']) : '' ?>
                                </small>
                            </td>
                            <td class="text-end text-muted">Rp <?= number_format((float) $it['cost']) ?></td>
                            <td class="text-end fw-semibold text-primary">Rp <?= number_format((float) $it['price']) ?></td>
                            <td class="text-center">
                                <span class="fw-bold fs-6 text-danger"><?= (int) $it['inventory'] ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= strtoupper(htmlspecialchars($it['unit'] ?? 'pcs')) ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ((int) $it['inventory'] <= 0): ?>
                                    <span class="badge bg-danger rounded-pill px-3">HABIS</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark rounded-pill px-3">MENIPIS</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="stock_in.php?product_id=<?= (int) $it['id'] ?>" data-loading
                                   class="btn btn-sm btn-primary fw-bold">
                                    <i class="bi bi-plus-circle me-1"></i> Restok
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-success fw-bold">
                                <i class="bi bi-check-circle-fill fs-2 d-block mb-2"></i>
                                Tidak ada produk dengan stok menipis!
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-end">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-secondary"
                   href="?page=<?= $page - 1 ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>">
                    &laquo; Prev
                </a>
            </li>
            <li class="page-item disabled">
                <span class="page-link border-0 text-dark fw-bold">
                    Halaman <?= $page ?> dari <?= $totalPages ?>
                </span>
            </li>
            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-primary fw-bold"
                   href="?page=<?= $page + 1 ?>&q=<?= urlencode($q) ?>&status=<?= urlencode($status) ?>">
                    Next &raquo;
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<?php include 'partials/footer.php'; ?>
