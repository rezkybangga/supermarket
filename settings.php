<?php
require_once 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!in_array($_SESSION['user']['role'] ?? '', ['admin', 'owner'], true)) {
    setFlash('error', 'Akses Ditolak', 'Hanya Admin atau Owner yang dapat mengakses Pengaturan.');
    header("Location: pos.php");
    exit;
}

if (isset($_POST['save_settings'])) {
    try {
        saveAppSettings($pdo, [
            'login_store_name'   => $_POST['login_store_name'] ?? '',
            'sidebar_store_name' => $_POST['sidebar_store_name'] ?? '',
            'app_name'           => $_POST['app_name'] ?? '',
            'store_address'      => $_POST['store_address'] ?? '',
            'store_phone'        => $_POST['store_phone'] ?? '',
        ]);
        setFlash('success', 'Pengaturan Disimpan', 'Identitas toko, nama aplikasi, dan alamat berhasil diperbarui.');
        header("Location: settings.php");
        exit;
    } catch (Exception $e) {
        setFlash('error', 'Gagal Menyimpan Pengaturan', $e->getMessage());
    }
}

$settings = getAppSettings($pdo, true);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan Toko & Aplikasi
            </h4>
            <small class="text-muted">Atur nama toko di halaman login, sidebar, nama aplikasi, dan alamat struk.</small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-shop me-2"></i>Identitas Toko & Aplikasi
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form method="post" data-loading-text="Menyimpan pengaturan...">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Nama Toko di Halaman Login</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-box-arrow-in-right"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="login_store_name"
                                       value="<?= htmlspecialchars($settings['login_store_name']) ?>"
                                       placeholder="Contoh: SUMBER BAROKAH"
                                       required>
                            </div>
                            <small class="text-muted">Ditampilkan sebagai judul utama di halaman login dan header struk.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Nama Toko di Bagian Atas Sidebar</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-layout-sidebar"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="sidebar_store_name"
                                       value="<?= htmlspecialchars($settings['sidebar_store_name']) ?>"
                                       placeholder="Contoh: SUMBER BAROKAH"
                                       required>
                            </div>
                            <small class="text-muted">Ditampilkan pada bagian atas sidebar navigasi dan navbar aplikasi.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Nama Aplikasi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-app-indicator"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="app_name"
                                       value="<?= htmlspecialchars($settings['app_name']) ?>"
                                       placeholder="Contoh: Aplikasi Point of Sales (POS)"
                                       required>
                            </div>
                            <small class="text-muted">Ditampilkan sebagai nama/subjudul aplikasi pada tab browser, login, dan sidebar.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Alamat Toko</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-geo-alt-fill"></i></span>
                                <textarea class="form-control"
                                          name="store_address"
                                          rows="3"
                                          placeholder="Contoh: Jl. Kenanga No.6, Jember - Jawa Timur"><?= htmlspecialchars($settings['store_address']) ?></textarea>
                            </div>
                            <small class="text-muted">Ditampilkan di sidebar, halaman login, dan header struk belanja.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small">No. Telepon / WhatsApp Toko</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-whatsapp"></i></span>
                                <input type="text"
                                       class="form-control"
                                       name="store_phone"
                                       value="<?= htmlspecialchars($settings['store_phone']) ?>"
                                       placeholder="Contoh: 0812-3456-7890">
                            </div>
                            <small class="text-muted">Ditampilkan pada bagian layanan konsumen di struk belanja.</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" name="save_settings" class="btn btn-primary px-4 fw-bold">
                                <i class="bi bi-save me-2"></i>Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-eye me-2 text-info"></i>Preview Tampilan Aktif
                    </h6>
                </div>
                <div class="card-body">
                    <div class="p-3 rounded-3 mb-3 text-white" style="background: #0f172a;">
                        <small class="text-uppercase text-info fw-bold d-block mb-1" style="font-size: 10px;">Atas Sidebar</small>
                        <div class="fw-bold fs-6"><?= htmlspecialchars($settings['sidebar_store_name']) ?></div>
                        <small class="text-light opacity-75 d-block"><?= htmlspecialchars($settings['app_name']) ?></small>
                        <?php if (!empty($settings['store_address'])): ?>
                            <small class="text-secondary d-block mt-1" style="font-size: 11px;">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($settings['store_address']) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="p-3 rounded-3 border bg-light text-center">
                        <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 10px;">Halaman Login</small>
                        <div class="fw-bolder text-dark fs-5"><?= htmlspecialchars($settings['login_store_name']) ?></div>
                        <small class="text-muted d-block"><?= htmlspecialchars($settings['app_name']) ?></small>
                        <?php if (!empty($settings['store_address'])): ?>
                            <small class="text-secondary d-block mt-1" style="font-size: 11px;">
                                <?= htmlspecialchars($settings['store_address']) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
