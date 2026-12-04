<?php
require 'config/db.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php"); exit;
}

$id = $_GET['id'] ?? 0;

/* ================= AMBIL PRODUK ================= */
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) {
  setFlash('error', 'Produk Tidak Ditemukan', 'Data produk tidak tersedia.');
  header("Location: products.php");
  exit;
}

/* ================= UPDATE ================= */
if(isset($_POST['update'])){
  try {
    $unit    = $_POST['unit'] ?: 'pcs';
    $barcode = trim($_POST['barcode']);

    $pdo->prepare("
      UPDATE products SET
        code = ?, barcode = ?, name = ?, unit = ?,
        cost = ?, price = ?, 
        wholesale_price = ?, wholesale_qty = ?,
        inventory = ?
      WHERE id = ?
    ")->execute([
      trim($_POST['code']), $barcode, trim($_POST['name']), $unit,
      $_POST['cost'] ?? 0, 
      $_POST['price'],
      $_POST['wholesale_price'] ?? 0,
      $_POST['wholesale_qty'] ?? 0,
      $_POST['inventory'],
      $id
    ]);

    setFlash('success', 'Produk Diperbarui', 'Perubahan produk "' . trim($_POST['name']) . '" berhasil disimpan.');
    header("Location: products.php");
    exit;
  } catch (Exception $e) {
    setFlash('error', 'Gagal Memperbarui Produk', $e->getMessage());
  }
}

include 'partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Edit Produk</h5>
    <a href="products.php" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<form method="post" class="card shadow-sm">
<div class="card-body row g-3">

  <div class="col-md-4">
    <label class="form-label">Kode Barang *</label>
    <input class="form-control" name="code" value="<?= htmlspecialchars($product['code']) ?>" required>
  </div>
  <div class="col-md-4">
    <label class="form-label">Barcode</label>
    <input class="form-control" name="barcode" value="<?= htmlspecialchars($product['barcode']) ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">Satuan *</label>
    <select class="form-select" name="unit" required>
      <?php foreach(['pcs','pack','box','dus','kg','liter'] as $u): ?>
        <option value="<?= $u ?>" <?= $product['unit']===$u?'selected':'' ?>><?= strtoupper($u) ?></option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="col-md-12">
    <label class="form-label">Nama Produk *</label>
    <input class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
  </div>

  <div class="col-12"><hr class="my-1"></div>

  <div class="col-md-3">
    <label class="form-label text-muted">Harga Beli</label>
    <input type="number" class="form-control" name="cost" value="<?= $product['cost'] ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label fw-bold text-primary">Harga Jual (Ecer)</label>
    <input type="number" class="form-control border-primary" name="price" value="<?= $product['price'] ?>" required>
  </div>
  
  <div class="col-md-3">
    <label class="form-label fw-bold text-info">Harga Grosir</label>
    <input type="number" class="form-control border-info" name="wholesale_price" value="<?= $product['wholesale_price'] ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label fw-bold text-info">Min. Qty Grosir</label>
    <input type="number" class="form-control border-info" name="wholesale_qty" value="<?= $product['wholesale_qty'] ?>">
  </div>

  <div class="col-12"><hr class="my-1"></div>

  <div class="col-md-4">
    <label class="form-label fw-bold">Stok</label>
    <input type="number" class="form-control bg-light" name="inventory" value="<?= $product['inventory'] ?>" required>
  </div>

</div>
<div class="card-footer text-end bg-white">
  <button class="btn btn-primary px-4" name="update">💾 Update Produk</button>
</div>
</form>

<?php include 'partials/footer.php'; ?>