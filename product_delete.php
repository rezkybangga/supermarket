<?php
require_once 'config/db.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'] ?? 0;

try {
  $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
  setFlash('success', 'Produk Dihapus', 'Produk berhasil dihapus dari daftar.');
} catch (Exception $e) {
  setFlash('error', 'Gagal Menghapus Produk', $e->getMessage());
}

header("Location: products.php");
exit;
