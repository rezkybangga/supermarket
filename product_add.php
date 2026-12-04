<?php
require 'config/db.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php"); exit;
}

/* ================= AUTO KODE ================= */
function autoCode($pdo){
  $last = $pdo->query("SELECT code FROM products ORDER BY id DESC LIMIT 1")->fetchColumn();
  $num  = $last ? ((int)preg_replace('/\D/', '', $last) + 1) : 1;
  return 'PRD-' . str_pad($num, 4, '0', STR_PAD_LEFT);
}

/* ================= AUTO BARCODE ================= */
function autoBarcode(){
  return '899' . rand(100000000,999999999);
}

/* ================= SIMPAN ================= */
if(isset($_POST['save'])){
  try {
    $code = trim($_POST['code']);
    if($code === '') $code = autoCode($pdo);

    $barcode = trim($_POST['barcode']);
    if($barcode === '') $barcode = autoBarcode();

    $unit = $_POST['unit'] ?: 'pcs';

    $pdo->prepare("
      INSERT INTO products
      (code, barcode, name, unit, cost, price, wholesale_price, wholesale_qty, inventory)
      VALUES (?,?,?,?,?,?,?,?,?)
    ")->execute([
      $code,
      $barcode,
      trim($_POST['name']),
      $unit,
      $_POST['cost'] ?? 0,
      $_POST['price'],
      $_POST['wholesale_price'] ?? 0,
      $_POST['wholesale_qty'] ?? 0,
      $_POST['inventory']
    ]);

    setFlash('success', 'Produk Ditambahkan', 'Produk "' . trim($_POST['name']) . '" berhasil disimpan.');
    header("Location: products.php");
    exit;
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menambah Produk', 'Kode atau barcode mungkin sudah digunakan. (' . $e->getMessage() . ')');
  }
}

include 'partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Tambah Produk Baru</h5>
    <a href="products.php" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<form method="post" class="card shadow-sm">
<div class="card-body row g-3">

    <div class="col-md-4">
      <label class="form-label">Kode Barang</label>
      <input class="form-control" name="code" placeholder="Auto jika kosong">
    </div>
    <div class="col-md-4">
      <label class="form-label">Barcode (Scan)</label>
      <input class="form-control" name="barcode" placeholder="Scan / Auto">
    </div>
    <div class="col-md-4">
      <label class="form-label">Satuan *</label>
      <select class="form-select" name="unit">
        <option value="pcs">PCS</option>
        <option value="pack">PACK</option>
        <option value="box">BOX</option>
        <option value="dus">DUS</option>
        <option value="kg">KG</option>
      </select>
    </div>

    <div class="col-md-12">
      <label class="form-label">Nama Produk *</label>
      <input class="form-control" name="name" required placeholder="Contoh: Kopi Kapal Api">
    </div>

    <div class="col-12"><hr class="my-1"></div>
    
    <div class="col-md-3">
      <label class="form-label text-muted">Harga Beli (Modal)</label>
      <input type="number" class="form-control" name="cost" placeholder="0">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold text-primary">Harga Jual (Ecer) *</label>
      <input type="number" class="form-control border-primary" name="price" required placeholder="0">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold text-info">Harga Grosir</label>
      <input type="number" class="form-control border-info" name="wholesale_price" placeholder="0">
      <div class="form-text text-xs">Harga jika beli banyak</div>
    </div>
    <div class="col-md-3">
      <label class="form-label fw-bold text-info">Min. Beli Grosir</label>
      <input type="number" class="form-control border-info" name="wholesale_qty" placeholder="0">
      <div class="form-text text-xs">Jml min. dpt harga grosir</div>
    </div>

    <div class="col-12"><hr class="my-1"></div>

    <div class="col-md-4">
      <label class="form-label fw-bold">Stok Awal *</label>
      <input type="number" class="form-control bg-light" name="inventory" required>
    </div>

</div>

<div class="card-footer text-end bg-white">
  <button class="btn btn-primary px-4" name="save">💾 Simpan Produk</button>
</div>
</form>

<?php include 'partials/footer.php'; ?>