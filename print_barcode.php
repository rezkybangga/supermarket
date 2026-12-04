<?php
require __DIR__.'/config/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
  SELECT code, barcode, name, price, unit
  FROM products
  WHERE id = ?
");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$p){
  die('Produk tidak ditemukan');
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Cetak Barcode</title>

<style>
body{
  width:58mm;
  margin:0 auto;
  font-family:Arial, sans-serif;
  font-size:10px;
  text-align:center;
}
.label{
  border:1px dashed #000;
  padding:5px;
}
.name{
  font-weight:bold;
  font-size:11px;
}
.price{
  font-size:10px;
}
img{
  width:100%;
  height:42px;
}
.code{
  font-size:9px;
  letter-spacing:1px;
}
@media print{
  body{margin:0}
}
</style>
</head>

<body onload="window.print()">

<div class="label">
  <div class="name"><?= htmlspecialchars($p['name']) ?></div>
  <div class="price">
    Rp <?= number_format($p['price']) ?> / <?= strtoupper($p['unit']) ?>
  </div>

  <img src="https://barcode.tec-it.com/barcode.ashx?data=<?= urlencode($p['barcode']) ?>&code=EAN13&dpi=200">

  <div class="code"><?= $p['barcode'] ?></div>
</div>

</body>
</html>
