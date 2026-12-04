<?php
require 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek Login (Opsional, biar aman)
if (!isset($_SESSION['user'])) {
    die('Akses ditolak. Silakan login.');
}

$id = (int)($_GET['id'] ?? 0);

// 1. AMBIL DATA INVOICE
$inv = $pdo->prepare("SELECT * FROM invoices WHERE id=?");
$inv->execute([$id]);
$i = $inv->fetch();

if(!$i) die('Struk tidak ditemukan');

// 2. AMBIL ITEM BELANJA + HARGA NORMAL PRODUK
// Kita join ke tabel products untuk ambil p.price (harga normal saat ini)
// Gunanya untuk membandingkan apakah harga jual (it.price) lebih murah (Grosir)
$items = $pdo->prepare("
    SELECT 
        p.name, 
        p.price as normal_price, 
        it.qty, 
        it.price as sold_price
    FROM invoice_items it
    JOIN products p ON p.id = it.product_id
    WHERE it.invoice_id = ?
");
$items->execute([$id]);

// 3. AMBIL NAMA USER YANG LOGIN SEKARANG (Pencetak Struk)
$printerName = $_SESSION['user']['username'] ?? 'Admin';
$appSettings = getAppSettings($pdo);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #<?= $i['invoice_no'] ?></title>
    <style>
        @media print {
            @page {
                size: 58mm auto; /* Ukuran Kertas Thermal 58mm */
                margin: 0;
            }
        }
        
        body {
            width: 48mm; /* Area cetak aman */
            margin: 0 auto;
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 10px;
            color: #000;
            background: #fff;
            padding-top: 5px;
            text-transform: uppercase;
        }

        .center { text-align: center; }
        .right { text-align: right; }
        .left { text-align: left; }
        .bold { font-weight: bold; }

        .line {
            border-bottom: 1px dashed #000;
            margin: 4px 0;
            display: block;
        }
        .double-line {
            border-bottom: 2px double #000;
            margin: 4px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        .item-row { margin-bottom: 3px; }
        .item-name { 
            display: block; 
            font-weight: bold;
        }
        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            padding-left: 5px;
        }
        
        .badge-grosir {
            font-size: 8px;
            font-style: italic;
            font-weight: normal;
        }

        .footer-space { 
            height: 50px; 
            display: block;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="center">
        <div class="bold" style="font-size: 12px;"><?= htmlspecialchars($appSettings['login_store_name']) ?></div>
        <?= nl2br(htmlspecialchars($appSettings['store_address'])) ?>
    </div>
    
    <div class="double-line"></div>

    <div>
        <div class="row">
            <span>NO</span>
            <span>: <?= $i['invoice_no'] ?></span>
        </div>
        <div class="row">
            <span>TGL</span>
            <span>: <?= date('d/m/y H:i', strtotime($i['created_at'])) ?></span>
        </div>
        
        <div class="row">
            <span>KASIR</span>
            <span>: <?= substr(strtoupper($printerName), 0, 12) ?></span>
        </div>
    </div>

    <div class="line"></div>

    <?php foreach($items as $it): 
        // Logika Cek Grosir: Jika harga jual < harga normal produk
        $isGrosir = $it['sold_price'] < $it['normal_price'];
    ?>
    <div class="item-row">
        <div class="item-name">
            <?= htmlspecialchars($it['name']) ?>
            <?php if($isGrosir): ?>
                <span class="badge-grosir">(GROSIR)</span>
            <?php endif; ?>
        </div>
        <div class="item-details">
            <span><?= $it['qty'] ?> x <?= number_format($it['sold_price'], 0, ',', '.') ?></span>
            
            <span><?= number_format($it['qty'] * $it['sold_price'], 0, ',', '.') ?></span>
        </div>
    </div>
    <?php endforeach ?>

    <div class="line"></div>

    <div class="row bold" style="font-size: 11px;">
        <span>TOTAL TAGIHAN</span>
        <span>Rp <?= number_format($i['total'], 0, ',', '.') ?></span>
    </div>

    <div style="margin: 3px 0;"></div>

    <div class="row">
        <span>BAYAR (<?= $i['payment_method'] ?? 'TUNAI' ?>)</span>
        <span><?= number_format($i['paid'], 0, ',', '.') ?></span>
    </div>

    <div class="row">
        <span>KEMBALI</span>
        <span><?= number_format($i['cash_back'], 0, ',', '.') ?></span>
    </div>

    <div class="line"></div>

    <div class="center" style="font-size: 9px; margin-top: 5px;">
        TERIMA KASIH<br>
        BARANG YANG SUDAH DIBELI<br>
        TIDAK DAPAT DITUKAR/DIKEMBALIKAN<br>
        <br>
        LAYANAN KONSUMEN<br>
        WA: <?= htmlspecialchars($appSettings['store_phone'] ?: '0812-3456-7890') ?>
    </div>

    <div class="footer-space"></div>
    <div class="center">.</div> 
    
    <script>
        window.onafterprint = function() {
            // window.close(); // Aktifkan jika ingin tab tertutup sendiri
        }
    </script>
</body>
</html>