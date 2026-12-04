<?php
require 'config/db.php';
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); exit;
}

/* =========================================
   1. LOGIKA PENCARIAN & PAGINATION
   ========================================= */

// Ambil kata kunci pencarian
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

// Setup Pagination
$limit = 15; // Batas data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Siapkan Query Filter
$whereSQL = "";
$params = [];

if ($keyword) {
    $whereSQL = "WHERE (name LIKE ? OR code LIKE ? OR barcode LIKE ?)";
    $params = ["%$keyword%", "%$keyword%", "%$keyword%"];
}

// 2. HITUNG TOTAL DATA (Untuk Pagination)
$sqlCount = "SELECT COUNT(*) FROM products $whereSQL";
$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
$totalData = $stmtCount->fetchColumn();
$totalPages = ceil($totalData / $limit);

// 3. AMBIL DATA PRODUK (Dengan Limit & Offset)
$sqlData = "
    SELECT 
        id, code, barcode, name, cost, price, 
        wholesale_price, wholesale_qty, 
        inventory, unit
    FROM products
    $whereSQL
    ORDER BY id DESC
    LIMIT $limit OFFSET $offset
";

$stmt = $pdo->prepare($sqlData);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark">📦 Manajemen Produk</h4>
        <small class="text-muted">Total: <?= $totalData ?> Barang</small>
    </div>
    <a href="product_add.php" class="btn btn-primary shadow-sm px-4 fw-bold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-start-0 ps-0" 
                           placeholder="Cari nama barang, kode, atau scan barcode..." 
                           value="<?= htmlspecialchars($keyword) ?>">
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr style="font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px;">
                        <th class="ps-4 py-3">Produk</th>
                        <th class="text-end py-3">Harga Ecer</th>
                        <th class="text-end py-3 text-info">Grosir Info</th>
                        <th class="text-center py-3">Stok</th>
                        <th class="text-center py-3" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark d-block"><?= htmlspecialchars($p['name']) ?></span>
                            <small class="text-muted font-monospace">
                                <i class="bi bi-upc-scan me-1"></i><?= $p['code'] ?> 
                                <?= $p['barcode'] ? ' | '.$p['barcode'] : '' ?>
                            </small>
                        </td>

                        <td class="text-end">
                            <span class="fw-bold text-primary">Rp <?= number_format($p['price']) ?></span>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">/<?= $p['unit'] ?></small>
                        </td>

                        <td class="text-end">
                            <?php if($p['wholesale_qty'] > 0 && $p['wholesale_price'] > 0): ?>
                                <span class="fw-bold text-info">Rp <?= number_format($p['wholesale_price']) ?></span>
                                <small class="d-block text-muted" style="font-size: 0.75rem;">
                                    Min. <?= $p['wholesale_qty'] ?> <?= $p['unit'] ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted opacity-50">-</span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?php if($p['inventory'] <= 0): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">Habis</span>
                            <?php elseif($p['inventory'] <= 5): ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill"><?= $p['inventory'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill"><?= $p['inventory'] ?></span>
                            <?php endif ?>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                
                                <a href="barcode_generate.php?id=<?= $p['id'] ?>" target="_blank" 
                                   class="btn btn-sm btn-light text-dark border" title="Cetak Barcode">
                                    <i class="bi bi-qr-code"></i>
                                </a>

                                <a href="product_edit.php?id=<?= $p['id'] ?>" 
                                   class="btn btn-sm btn-warning text-white" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <a href="product_delete.php?id=<?= $p['id'] ?>" 
                                   data-loading data-loading-text="Menghapus produk..."
                                   onclick="return confirm('Yakin hapus produk ini?')" 
                                   class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>

                    <?php if(empty($products)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-25"></i>
                                Tidak ada data barang ditemukan.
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
            <a class="page-link border-0 text-secondary" href="?page=<?= $page - 1 ?>&q=<?= $keyword ?>">
                &laquo; Prev
            </a>
        </li>

        <li class="page-item disabled">
            <span class="page-link border-0 text-dark fw-bold">
                Halaman <?= $page ?> dari <?= $totalPages ?>
            </span>
        </li>

        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link border-0 text-primary fw-bold" href="?page=<?= $page + 1 ?>&q=<?= $keyword ?>">
                Next &raquo;
            </a>
        </li>

    </ul>
</nav>
<?php endif; ?>

<?php include 'partials/footer.php'; ?>