<?php
require 'config/db.php';
if(!isset($_SESSION['user'])){
  header("Location: login.php"); exit;
}

$id = (int)($_GET['id'] ?? 0);

/* =========================
   AMBIL INVOICE + CUSTOMER
========================= */
$inv = $pdo->prepare("
  SELECT i.*, c.name AS customer_name, c.phone
  FROM invoices i
  LEFT JOIN customers c ON c.id = i.customer_id
  WHERE i.id = ?
");
$inv->execute([$id]);
$invoice = $inv->fetch(PDO::FETCH_ASSOC);

if(!$invoice){
  die('Invoice tidak ditemukan');
}

/* =========================
   AMBIL ITEM
========================= */
$items = $pdo->prepare("
  SELECT p.name, it.qty, it.price
  FROM invoice_items it
  JOIN products p ON p.id = it.product_id
  WHERE it.invoice_id = ?
");
$items->execute([$id]);

$customer = trim($invoice['customer_name'] ?? '');
if($customer === ''){
  $customer = 'Umum';
}

include 'partials/header.php';
?>

<h4 class="mb-3">Detail Invoice</h4>

<div class="card mb-3 shadow-sm">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <b>No Invoice</b> : <?= htmlspecialchars($invoice['invoice_no']) ?><br>
        <b>Tanggal</b> : <?= date('d/m/Y H:i', strtotime($invoice['created_at'])) ?>
      </div>
      <div class="col-md-6">
        <b>Customer</b> : <?= htmlspecialchars($customer) ?><br>
        <b>Total</b> : <span class="text-success fw-bold">
          Rp <?= number_format($invoice['total']) ?>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">

    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>Produk</th>
          <th width="80">Qty</th>
          <th width="120">Harga</th>
          <th width="140">Subtotal</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($items as $i): ?>
        <tr>
          <td><?= htmlspecialchars($i['name']) ?></td>
          <td><?= $i['qty'] ?></td>
          <td>Rp <?= number_format($i['price']) ?></td>
          <td>Rp <?= number_format($i['qty'] * $i['price']) ?></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table>

    <div class="d-flex gap-2 mt-3">
      <a href="print.php?id=<?= $invoice['id'] ?>" 
         target="_blank"
         class="btn btn-success">
        🖨 Cetak Nota
      </a>

      <a href="reports.php" class="btn btn-secondary">
        ⬅ Kembali
      </a>
    </div>

  </div>
</div>

<?php include 'partials/footer.php'; ?>
