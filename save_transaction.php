<?php
// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once 'config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================================
// 1. KONFIGURASI WHATSAPP OWNER
// ==========================================
// Silakan ganti dengan Token Fonnte dan Nomor WA Anda
$fonnteToken = 'Ra7PzQLevJrQtr1pxGFd'; 
$nomorOwner  = '085942958582';      

try {
    // 1. Cek Login
    if (!isset($_SESSION['user'])) {
        throw new Exception("Sesi habis, silakan login ulang.");
    }
    
    // Ambil Data User & Shift
    $userId   = $_SESSION['user']['id'] ?? 0;
    $username = $_SESSION['user']['username'] ?? 'Admin';
    $shift    = $_SESSION['user']['shift'] ?? '-'; // Ambil shift dari session

    // 2. Baca Input JSON dari Javascript
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        throw new Exception("Data transaksi tidak valid.");
    }

    $total     = $input['total'];
    $method    = $input['method'];     
    $paid      = $input['paid'];       
    $change    = $input['change'];     
    $items     = $input['items'];      
    $custPhone = $input['customer_phone'] ?? ''; // Ambil No WA Pelanggan (jika ada)

    // 3. Validasi Dasar
    if (empty($items)) {
        throw new Exception("Keranjang kosong.");
    }
    if ($method === 'TUNAI' && $paid < $total) {
        throw new Exception("Uang pembayaran kurang.");
    }

    // --- MULAI TRANSAKSI DATABASE ---
    $pdo->beginTransaction();

    // 4. Generate Nomor Invoice (Contoh: INV/20260202/0001)
    $dateCode = date('Ymd');
    $stmt = $pdo->query("SELECT COUNT(*) FROM invoices WHERE DATE(created_at) = CURDATE()");
    $count = $stmt->fetchColumn() + 1;
    $invNo = "INV/" . $dateCode . "/" . str_pad($count, 4, '0', STR_PAD_LEFT);

    // 5. Simpan ke Tabel INVOICES 
    // (Pastikan kolom 'shift' dan 'customer_phone' sudah ada di database)
    $sqlInv = "INSERT INTO invoices (invoice_no, user_id, total, payment_method, paid, cash_back, shift, customer_phone, created_at) 
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmtInv = $pdo->prepare($sqlInv);
    $stmtInv->execute([$invNo, $userId, $total, $method, $paid, $change, $shift, $custPhone]);
    
    $invoiceId = $pdo->lastInsertId();

    // 6. Siapkan Query Detail Item
    $stmtItem        = $pdo->prepare("INSERT INTO invoice_items (invoice_id, product_id, qty, price) VALUES (?, ?, ?, ?)");
    $stmtUpdateStock = $pdo->prepare("UPDATE products SET inventory = inventory - ? WHERE id = ?");
    $stmtLog         = $pdo->prepare("INSERT INTO stock_logs (product_id, qty, type, note, created_at) VALUES (?, ?, 'OUT', ?, NOW())");

    // Variabel penampung daftar barang untuk WA Owner
    $listBarangWA = "";

    foreach ($items as $item) {
        // Ambil Nama Produk (untuk laporan WA)
        $qProd = $pdo->prepare("SELECT name FROM products WHERE id=?");
        $qProd->execute([$item['id']]);
        $pName = $qProd->fetchColumn();

        // Simpan Item
        $stmtItem->execute([
            $invoiceId,
            $item['id'],
            $item['qty'],
            $item['price']
        ]);

        // Kurangi Stok
        $stmtUpdateStock->execute([
            $item['qty'],
            $item['id']
        ]);

        // Catat Log
        $logNote = "Penjualan " . $invNo;
        $stmtLog->execute([
            $item['id'],
            $item['qty'],
            $logNote
        ]);

        // Susun Text untuk WA
        $subtotal = $item['price'] * $item['qty'];
        $listBarangWA .= "▪ " . $pName . " (" . $item['qty'] . "x) : Rp " . number_format($subtotal,0,',','.') . "\n";
    }

    // Komit Transaksi
    $pdo->commit();

    // ==========================================
    // 7. KIRIM NOTIFIKASI KE WA OWNER
    // ==========================================
    $waStatus = "Fitur WA Nonaktif";

    if (!empty($fonnteToken) && !empty($nomorOwner)) {
        
        // Format Pesan
        $message  = "*🔔 TRANSAKSI BARU MASUK*\n";
        $message .= "--------------------------------\n";
        $message .= "Invoice : $invNo\n";
        $message .= "Waktu   : " . date('d/m/Y H:i') . "\n";
        $message .= "Kasir   : " . strtoupper($username) . " (" . strtoupper($shift) . ")\n";
        $message .= "Metode  : $method\n";
        $message .= "--------------------------------\n";
        $message .= "*Detail Barang:*\n";
        $message .= $listBarangWA;
        $message .= "--------------------------------\n";
        $message .= "*Total Omset : Rp " . number_format($total, 0, ',', '.') . "*\n";
        $message .= "--------------------------------\n";
        $message .= "System POS Sumber Barokah";

        // Kirim CURL ke Fonnte
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0, // Timeout cepat
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'target' => $nomorOwner, // Kirim ke Owner
            'message' => $message,
            'countryCode' => '62',
          ),
          CURLOPT_HTTPHEADER => array(
            "Authorization: $fonnteToken"
          ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        $waStatus = "Laporan Terkirim ke Owner";
    }

    // 8. Kirim Respon Sukses ke Javascript
    echo json_encode([
        'success' => true,
        'invoice_id' => $invoiceId,
        'wa_status' => $waStatus,
        'message' => 'Transaksi berhasil & Notifikasi terkirim'
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>