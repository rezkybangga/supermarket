<?php
require_once 'config/db.php';

$id = $_GET['id'] ?? 0;

function autoBarcode(){
  return '899' . rand(100000000, 999999999);
}

try {
  $stmt = $pdo->prepare("SELECT barcode FROM products WHERE id=?");
  $stmt->execute([$id]);
  $p = $stmt->fetch(PDO::FETCH_ASSOC);

  if(!$p){
    setFlash('error', 'Produk Tidak Ditemukan', 'Gagal membuat barcode karena produk tidak ada.');
    header("Location: barcode_manager.php");
    exit;
  }

  // JIKA BELUM ADA BARCODE -> BUATKAN
  if (empty($p['barcode'])) {
    $barcode = autoBarcode();
    $pdo->prepare("UPDATE products SET barcode=? WHERE id=?")->execute([$barcode, $id]);
    setFlash('success', 'Barcode Dibuat', 'Barcode baru berhasil dibuat dan siap dicetak.');
  }

  header("Location: print_barcode.php?id=".$id);
  exit;
} catch (Exception $e) {
  setFlash('error', 'Gagal Generate Barcode', $e->getMessage());
  header("Location: barcode_manager.php");
  exit;
}
