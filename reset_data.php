<?php
require 'config/db.php';

// 1. CEK LOGIN & ROLE ADMIN
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Akses Ditolak! Hanya Admin yang boleh melakukan reset.");
}

$message = "";

// 2. PROSES RESET TOTAL
if (isset($_POST['confirm_reset'])) {
    $password = $_POST['password'];
    $userId = $_SESSION['user']['id'];

    // Verifikasi Password Admin
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if ($user && md5($password) === $user['password']) {
        
        try {
            $pdo->beginTransaction();

            // MATIKAN FOREIGN KEY CHECK
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
            
            // 1. Hapus Detail Item Transaksi
            $pdo->exec("TRUNCATE TABLE invoice_items");
            
            // 2. Hapus Data Transaksi Utama (Invoice)
            $pdo->exec("TRUNCATE TABLE invoices");
            
            // 3. Hapus History Stok
            $pdo->exec("TRUNCATE TABLE stock_logs");
            
            // 4. Hapus Master Data Produk
            $pdo->exec("TRUNCATE TABLE products");
            
            // Opsional (Uncomment jika ingin hapus)
            // $pdo->exec("TRUNCATE TABLE categories");
            // $pdo->exec("TRUNCATE TABLE customers");

            // NYALAKAN LAGI FOREIGN KEY CHECK
            $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

            $pdo->commit();
            setFlash('success', 'Reset Data Berhasil', 'Semua data transaksi, produk, dan stok telah dibersihkan total.');
            $message = "
            <div class='alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm'>
                <i class='bi bi-check-circle-fill fs-4 me-3'></i>
                <div><strong>SUKSES!</strong> Semua data transaksi, produk, dan stok telah dibersihkan total.</div>
            </div>";
        } catch (Exception $e) {
            $pdo->rollBack();
            setFlash('error', 'Reset Data Gagal', $e->getMessage());
            $message = "<div class='alert alert-danger'>❌ Gagal reset: " . $e->getMessage() . "</div>";
        }

    } else {
        setFlash('error', 'Reset Data Gagal', 'Password Admin yang Anda masukkan salah.');
        $message = "
        <div class='alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm'>
            <i class='bi bi-x-circle-fill fs-4 me-3'></i>
            <div><strong>ERROR!</strong> Password Admin yang Anda masukkan salah.</div>
        </div>";
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            
            <?= $message ?>

            <div class="card border-0 shadow-lg">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-radioactive me-2"></i> FACTORY RESET / HAPUS TOTAL
                    </h5>
                </div>
                <div class="card-body p-4">
                    
                    <div class="alert alert-warning border-0 d-flex align-items-start">
                        <i class="bi bi-exclamation-triangle-fill fs-3 me-3 text-warning"></i>
                        <div>
                            <h6 class="fw-bold text-dark">PERINGATAN KERAS!</h6>
                            <p class="mb-0 small text-dark opacity-75">Tindakan ini akan membuat aplikasi <strong>KOSONG MELOMPONG</strong> seperti baru diinstall. Data yang dihapus tidak bisa dikembalikan.</p>
                        </div>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3 text-danger border-bottom pb-2">
                        <i class="bi bi-trash3-fill me-1"></i> Data Yang Akan DIHAPUS:
                    </h6>
                    <ul class="list-group list-group-flush mb-4 small fw-bold text-secondary">
                        <li class="list-group-item ps-0"><i class="bi bi-x-lg text-danger me-2"></i> Tabel Products (Semua Data Barang)</li>
                        <li class="list-group-item ps-0"><i class="bi bi-x-lg text-danger me-2"></i> Tabel Stock Logs (Riwayat Keluar Masuk Barang)</li>
                        <li class="list-group-item ps-0"><i class="bi bi-x-lg text-danger me-2"></i> Tabel Invoices (Laporan Omset & Penjualan)</li>
                        <li class="list-group-item ps-0"><i class="bi bi-x-lg text-danger me-2"></i> Tabel Invoice Items (Detail Barang Terjual)</li>
                    </ul>
                    
                    <h6 class="fw-bold mb-3 text-success border-bottom pb-2">
                        <i class="bi bi-shield-check me-1"></i> Data Yang TETAP AMAN:
                    </h6>
                    <ul class="list-group list-group-flush mb-4 small text-secondary">
                        <li class="list-group-item ps-0"><i class="bi bi-check-lg text-success me-2"></i> Akun Login (Admin & Kasir)</li>
                        <li class="list-group-item ps-0"><i class="bi bi-check-lg text-success me-2"></i> Kategori & Pelanggan (Kecuali jika diaktifkan)</li>
                    </ul>

                    <div class="bg-light p-3 rounded-3 border">
                        <form method="post" onsubmit="return confirm('APAKAH ANDA YAKIN 100%? DATA PRODUK DAN HISTORY STOK AKAN HILANG DAN TIDAK BISA DIKEMBALIKAN.');">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-danger small text-uppercase">Konfirmasi Password Admin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-danger text-danger"><i class="bi bi-key-fill"></i></span>
                                    <input type="password" name="password" class="form-control border-danger" placeholder="Masukkan Password Admin..." required>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="confirm_reset" class="btn btn-danger fw-bold py-2 shadow-sm">
                                    <i class="bi bi-exclamation-octagon-fill me-2"></i> YA, HAPUS SEMUA DATA
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>