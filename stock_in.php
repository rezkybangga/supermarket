<?php
require 'config/db.php';
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

/* 1. AMBIL DATA PRODUK (Untuk Dropdown Input) */
$selectedProductId = (int)($_GET['product_id'] ?? 0);
$products = $pdo->query("
  SELECT id, name, inventory, unit, cost 
  FROM products 
  ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* 2. PROSES SIMPAN STOK MASUK */
if(isset($_POST['save_stock'])){

  $product_id = $_POST['product_id'];
  $qty        = (int)$_POST['qty'];
  $note       = trim($_POST['note'] ?? '');

  if($qty <= 0){
    setFlash('error', 'Input Tidak Valid', 'Jumlah stok masuk harus lebih dari 0.');
    header("Location: stock_in.php");
    exit;
  }

  try {
    $pdo->beginTransaction();

    // Tambah Stok Produk
    $pdo->prepare("
      UPDATE products 
      SET inventory = inventory + ?
      WHERE id = ?
    ")->execute([$qty, $product_id]);

    // Simpan Log History
    $pdo->prepare("
      INSERT INTO stock_logs(product_id, qty, type, note, created_at)
      VALUES(?, ?, ?, ?, NOW())
    ")->execute([
      $product_id,
      $qty,
      'IN',
      $note
    ]);

    $pdo->commit();
    setFlash('success', 'Stok Masuk Berhasil', "Sebanyak {$qty} unit stok berhasil ditambahkan.");
  } catch (Exception $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }
    setFlash('error', 'Gagal Menambah Stok', $e->getMessage());
  }

  header("Location: stock_in.php");
  exit;
}

/* --- LOGIKA FILTER & PAGINATION --- */

// 1. Ambil Filter dari URL
$startDate = $_GET['start_date'] ?? '';
$endDate   = $_GET['end_date'] ?? '';

// 2. Setup Query Filter
$where = ["s.type = 'IN'"]; // Default hanya tipe IN
$params = [];

if (!empty($startDate)) {
    $where[] = "DATE(s.created_at) >= ?";
    $params[] = $startDate;
}
if (!empty($endDate)) {
    $where[] = "DATE(s.created_at) <= ?";
    $params[] = $endDate;
}

$whereClause = "WHERE " . implode(" AND ", $where);

// 3. Setup Pagination
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 4. Hitung Total Data (Sesuai Filter)
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM stock_logs s $whereClause");
$stmtCount->execute($params);
$totalData = $stmtCount->fetchColumn();
$totalPages = ceil($totalData / $limit);

// 5. Ambil Data History (Sesuai Filter + Pagination)
$sql = "
  SELECT s.*, p.name, p.unit, p.cost 
  FROM stock_logs s
  JOIN products p ON p.id = s.product_id
  $whereClause
  ORDER BY s.id DESC
  LIMIT $limit OFFSET $offset
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="bi bi-box-arrow-in-down me-2 text-primary"></i>Stok Masuk
        </h4>
    </div>

    <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill fs-4 me-3"></i>
        <div>
            <strong>Berhasil!</strong> Stok produk berhasil ditambahkan.
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-plus-lg me-1"></i> Input Stok Baru
            </h6>
        </div>
        <div class="card-body bg-light rounded-bottom">
            <form method="post" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label fw-bold small text-muted">Produk</label>
                    <select name="product_id" id="productSelect" class="form-select border-secondary" required>
                        <option value="" data-unit="" data-cost="">-- Pilih Produk --</option>
                        <?php foreach($products as $p): ?>
                            <option value="<?= $p['id'] ?>" 
                                    data-unit="<?= $p['unit'] ?>" 
                                    data-cost="<?= $p['cost'] ?>"
                                    <?= $selectedProductId === (int)$p['id'] ? 'selected' : '' ?>>
                                <?= $p['name'] ?> (Sisa: <?= $p['inventory'] ?>)
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold small text-muted">Harga Beli (Satuan)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted">Rp</span>
                        <input type="text" id="costDisplay" class="form-control bg-white" readonly placeholder="0">
                    </div>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-bold small text-muted">Qty Masuk</label>
                    <div class="input-group">
                        <input type="number" name="qty" class="form-control border-primary fw-bold text-center" required min="1" placeholder="0">
                        <span class="input-group-text bg-primary text-white" id="unitDisplay">...</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold small text-muted">Keterangan / Catatan</label>
                    <input type="text" name="note" class="form-control" placeholder="Cth: Suplier A">
                </div>

                <div class="col-12 text-end">
                    <button class="btn btn-primary px-4 fw-bold shadow-sm" name="save_stock">
                        <i class="bi bi-check-lg me-1"></i> Simpan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center g-2">
                
                <div class="col-md-5">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Stok Masuk
                    </h6>
                    <small class="text-muted">Total: <?= number_format($totalData) ?> Transaksi</small>
                </div>
                
                <div class="col-md-7">
                    <form method="GET" action="" class="d-flex justify-content-md-end gap-2">
                        <div class="input-group input-group-sm w-auto">
                            <span class="input-group-text bg-white text-muted"><i class="bi bi-calendar"></i></span>
                            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
                            <span class="input-group-text bg-white">s/d</span>
                            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
                        </div>
                        <button type="submit" class="btn btn-sm btn-dark fw-bold">
                            Filter
                        </button>
                        <?php if($startDate || $endDate): ?>
                            <a href="stock_in.php" class="btn btn-sm btn-light border text-danger" title="Reset">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif ?>
                    </form>
                </div>

            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr style="font-size: 0.85rem; text-transform: uppercase;">
                            <th class="ps-4 py-3">Produk</th>
                            <th class="py-3">Harga Beli</th>
                            <th class="text-center py-3">Qty Masuk</th>
                            <th class="py-3">Satuan</th>
                            <th class="py-3">Catatan</th>
                            <th class="py-3 text-end pe-4">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($history as $h): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark"><?= htmlspecialchars($h['name']) ?></span>
                            </td>
                            <td>
                                <span class="text-muted">Rp <?= number_format($h['cost'], 0, ',', '.') ?></span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3">
                                    <i class="bi bi-arrow-down-short"></i> +<?= $h['qty'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border"><?= strtoupper($h['unit']) ?></span>
                            </td>
                            <td class="text-muted small">
                                <em><?= htmlspecialchars($h['note'] ?? '-') ?></em>
                            </td>
                            <td class="text-end pe-4">
                                <div class="text-dark fw-bold" style="font-size: 0.9rem;">
                                    <?= date('d M Y', strtotime($h['created_at'])) ?>
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= date('H:i', strtotime($h['created_at'])) ?> WIB
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>

                    <?php if(empty($history)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada riwayat stok masuk.
                            </td>
                        </tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-secondary" href="?page=<?= $page-1 ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>">Previous</a>
            </li>
            <li class="page-item disabled">
                <span class="page-link border-0 text-dark fw-bold">Hal <?= $page ?> / <?= $totalPages ?></span>
            </li>
            <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link border-0 text-primary fw-bold" href="?page=<?= $page+1 ?>&start_date=<?= $startDate ?>&end_date=<?= $endDate ?>">Next</a>
            </li>
        </ul>
    </nav>
    <?php endif ?>

</div>

<script>
    // Script tetap sama untuk update info produk
    const productSelect = document.getElementById('productSelect');
    const unitDisplay = document.getElementById('unitDisplay');
    const costDisplay = document.getElementById('costDisplay');

    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const unit = selectedOption.getAttribute('data-unit') || '...';
        const cost = selectedOption.getAttribute('data-cost') || 0;

        unitDisplay.innerText = unit;
        costDisplay.value = new Intl.NumberFormat('id-ID').format(cost);
    });

    if (productSelect.value) {
        productSelect.dispatchEvent(new Event('change'));
    }
</script>

<?php include 'partials/footer.php'; ?>