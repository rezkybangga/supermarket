<?php
require 'config/db.php';

$id = $_GET['id'] ?? 0;

function autoBarcode(){
  return '899' . rand(100000000, 999999999);
}

$stmt = $pdo->prepare("SELECT barcode FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$p){
  die('Produk tidak ditemukan');
}

// JIKA BELUM ADA BARCODE → BUATKAN
if (empty($p['barcode'])) {
  $barcode = autoBarcode();
  $pdo->prepare("
    UPDATE products SET barcode=? WHERE id=?
  ")->execute([$barcode, $id]);
}

// LANGSUNG CETAK
header("Location: print_barcode.php?id=".$id);
exit;
