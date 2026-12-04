<?php
require 'config/db.php';

// Cek Login
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); exit;
}

// --- LOGIKA FILTER & PAGINATION ---

// 1. Ambil Parameter
$q = $_GET['q'] ?? ''; // Kata kunci pencarian
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$limit = 20; // Batas 20 baris per halaman
$offset = ($page - 1) * $limit;

// 2. Susun Query WHERE
$whereClause = "";
$params = [];

if (!empty($q)) {
    // Cari berdasarkan Nama (Mirip) ATAU Barcode (Persis/Mirip)
    $whereClause = "WHERE name LIKE ? OR barcode LIKE ?";
    $params = ["%$q%", "%$q%"];
}

// 3. Hitung Total Data (Untuk Pagination)
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM products $whereClause");
$stmtCount->execute($params);
$totalData = $stmtCount->fetchColumn();
$totalPages = ceil($totalData / $limit);

// 4. Ambil Data Produk (Dengan Limit)
$sql = "SELECT id, code, barcode, name, price, unit 
        FROM products 
        $whereClause 
        ORDER BY name ASC 
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0 text-dark">
        <i class="bi bi-upc-scan me-2 text-primary"></i>Barcode & Label Produk
    </h5>
</div>

<div class="card shadow-sm mb-4 border-0">
    <div class="card-body">
        <form method="GET" action="">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" 
                       placeholder="Scan Barcode atau Ketik Nama Barang..." 
                       value="<?= htmlspecialchars($q) ?>" autofocus>
                
                <button class="btn btn-dark" type="submit">Cari</button>
                
                <?php if(!empty($q)): ?>
                    <a href="barcode_manager.php" class="btn btn-light border text-danger" title="Reset Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<form method="post" action="barcode_print_bulk.php" target="_blank">

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light text-secondary">
                        <tr style="font-size: 0.9rem; text-transform: uppercase;">
                            <th width="50" class="text-center py-3">
                                <input type="checkbox" class="form-check-input" style="cursor: pointer;" onclick="
                                    document.querySelectorAll('.chk')
                                    .forEach(c=>c.checked=this.checked)
                                ">
                            </th>
                            <th class="py-3">Produk</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Satuan</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php foreach($products as $p): ?>
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="chk form-check-input" style="cursor: pointer;"
                                   name="ids[]" value="<?= $p['id'] ?>">
                        </td>
                        <td>
                            <strong class="text-dark d-block"><?= htmlspecialchars($p['name']) ?></strong>
                            <small class="text-muted font-monospace">
                                <i class="bi bi-hash me-1"></i><?= $p['code'] ?> 
                                <span class="mx-1">|</span> 
                                <i class="bi bi-upc me-1"></i><?= $p['barcode'] ?: '<span class="fst-italic text-secondary">Auto</span>' ?>
                            </small>
                        </td>
                        <td>
                            <span class="fw-bold text-primary">Rp <?= number_format($p['price']) ?></span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= strtoupper($p['unit']) ?></span>
                        </td>
                    </tr>
                    <?php endforeach ?>

                    <?php if(empty($products)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-25"></i>
                                Tidak ada produk ditemukan.
                            </td>
                        </tr>
                    <?php endif ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($totalPages > 1): ?>
    <nav>
        <ul class="pagination justify-content-center mb-4">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-secondary" href="?page=<?= $page-1 ?>&q=<?= urlencode($q) ?>">
                    &laquo; Prev
                </a>
            </li>
            
            <li class="page-item disabled">
                <span class="page-link border-0 text-dark fw-bold">
                    Halaman <?= $page ?> / <?= $totalPages ?>
                </span>
            </li>

            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-primary fw-bold" href="?page=<?= $page+1 ?>&q=<?= urlencode($q) ?>">
                    Next &raquo;
                </a>
            </li>
        </ul>
    </nav>
    <?php endif ?>

    <div class="card border border-primary bg-primary bg-opacity-10">
        <div class="card-body d-flex flex-wrap gap-3 justify-content-between align-items-center">
            
            <div class="d-flex align-items-center gap-2">
                <label class="fw-bold text-primary"><i class="bi bi-gear-fill me-1"></i> Opsi Cetak:</label>
                <select name="type" class="form-select w-auto border-primary">
                    <option value="barcode">Barcode Scanner (Kecil)</option>
                    <option value="label">Label Rak Harga (Besar)</option>
                </select>
            </div>

            <button class="btn btn-primary fw-bold px-4 shadow-sm">
                <i class="bi bi-printer-fill me-2"></i> Cetak Terpilih
            </button>

        </div>
    </div>

</form>

<?php include 'partials/footer.php'; ?>