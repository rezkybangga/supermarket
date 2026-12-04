<?php
require 'config/db.php';

if (empty($_POST['ids'])) {
  die('Tidak ada produk dipilih');
}

$type = $_POST['type'] ?? 'barcode'; // 'barcode' atau 'label'

/* AUTO BARCODE (AMAN UNTUK CODE128) */
function autoBarcode(){
  return 'SB'.date('ymd').rand(1000,9999);
}

/* AMBIL PRODUK */
$in = str_repeat('?,', count($_POST['ids']) - 1) . '?';
$stmt = $pdo->prepare("
  SELECT id, name, barcode, price, unit
  FROM products
  WHERE id IN ($in)
");
$stmt->execute($_POST['ids']);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* BUAT BARCODE JIKA KOSONG */
foreach ($products as &$p) {
  if (empty($p['barcode'])) {
    $new = autoBarcode();
    $pdo->prepare("UPDATE products SET barcode=? WHERE id=?")
        ->execute([$new, $p['id']]);
    $p['barcode'] = $new;
  }
}
unset($p);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Cetak <?= ucfirst($type) ?></title>

<style>
@media print { 
    body { margin: 0; } 
    .page-break { page-break-inside: avoid; }
}

body {
  width: 58mm; /* Lebar kertas thermal standar 58mm */
  font-family: Arial, sans-serif;
  color: #000;
}

/* =========================================
   STYLE 1: STANDARD BARCODE (STICKER KECIL)
   (Digunakan untuk tempel di barang)
========================================= */
.style-barcode {
  border: 1px dashed #ccc;
  padding: 5px;
  text-align: center;
  margin-bottom: 8px;
  page-break-inside: avoid;
}
.style-barcode .name {
  font-weight: bold;
  font-size: 10px;
  line-height: 1.2;
  margin-bottom: 2px;
  overflow: hidden;
  max-height: 24px;
}
.style-barcode .barcode-img {
  width: 90%;
  height: 35px;
}
.style-barcode .code {
  font-size: 9px;
  letter-spacing: 1px;
}

/* =========================================
   STYLE 2: LABEL RAK (HARGA BESAR)
   (Digunakan untuk dipajang di rak)
========================================= */
.style-label {
  border: 2px solid #000; /* Border lebih tebal */
  padding: 8px;
  text-align: center;
  margin-bottom: 15px; /* Jarak antar label lebih jauh */
  page-break-inside: avoid;
  background: #fff;
}
.style-label .name {
  font-weight: bold;
  font-size: 14px; /* Nama lebih besar */
  text-transform: uppercase;
  margin-bottom: 5px;
  line-height: 1.2;
}
.style-label .price-box {
  border-top: 2px solid #000;
  border-bottom: 2px solid #000;
  padding: 5px 0;
  margin: 5px 0;
  background: #eee; /* Sedikit background biar kontras (opsional, di thermal jd abu/hitam) */
}
.style-label .currency {
  font-size: 12px;
  font-weight: bold;
  vertical-align: top;
}
.style-label .price {
  font-size: 26px; /* HARGA SANGAT BESAR */
  font-weight: 900;
  letter-spacing: -1px;
}
.style-label .unit {
  font-size: 10px;
  font-weight: bold;
}
.style-label .barcode-img {
  width: 70%; /* Barcode tidak terlalu dominan di label harga */
  height: 30px;
  margin-top: 5px;
}
.style-label .code {
  font-size: 9px;
}
</style>
</head>

<body onload="window.print()">

<?php foreach($products as $p): ?>

    <?php if($type === 'label'): ?>
        
        <div class="style-label page-break">
            <div class="name"><?= htmlspecialchars($p['name']) ?></div>
            
            <div class="price-box">
                <span class="currency">Rp</span>
                <span class="price"><?= number_format($p['price'], 0, ',', '.') ?></span>
            </div>
            
            <div class="unit">PER <?= strtoupper($p['unit']) ?></div>

            <img class="barcode-img" src="https://barcode.tec-it.com/barcode.ashx?data=<?= urlencode($p['barcode']) ?>&code=Code128&dpi=200&quietzone=2&hidehrt=1">
            <div class="code"><?= $p['barcode'] ?></div>
        </div>

    <?php else: ?>

        <div class="style-barcode page-break">
            <div class="name"><?= htmlspecialchars($p['name']) ?></div>
            <img class="barcode-img" src="https://barcode.tec-it.com/barcode.ashx?data=<?= urlencode($p['barcode']) ?>&code=Code128&dpi=200&quietzone=2">
            <div class="code"><?= $p['barcode'] ?></div>
        </div>

    <?php endif ?>

<?php endforeach ?>

</body>
</html>