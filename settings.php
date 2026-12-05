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
            'store_icon'         => $_POST['store_icon'] ?? 'bi-shop-window',
            'store_logo_url'     => $_POST['store_logo_url'] ?? '',
        ]);
        setFlash('success', 'Pengaturan Disimpan', 'Identitas toko, logo/icon, nama aplikasi, dan alamat berhasil diperbarui.');
        header("Location: settings.php");
        exit;
    } catch (Exception $e) {
        setFlash('error', 'Gagal Menyimpan Pengaturan', $e->getMessage());
    }
}

$settings = getAppSettings($pdo, true);
$activeIcon = sanitizeStoreIcon($settings['store_icon'] ?? 'bi-shop-window');
$activeLogoUrl = sanitizeStoreLogoUrl($settings['store_logo_url'] ?? '');

$iconOptions = [
    'bi-shop-window'    => 'Toko Etalase',
    'bi-shop'           => 'Toko',
    'bi-cart4'          => 'Keranjang',
    'bi-basket2-fill'   => 'Keranjang Belanja',
    'bi-bag-check-fill' => 'Tas Belanja',
    'bi-box-seam-fill'  => 'Kardus / Gudang',
    'bi-building'       => 'Koperasi / Gedung',
    'bi-cash-coin'      => 'Kasir / Koin',
    'bi-tags-fill'      => 'Label Harga',
    'bi-award-fill'     => 'Lencana',
    'bi-gem'            => 'Premium',
    'bi-star-fill'      => 'Bintang',
];

include 'partials/header.php';
?>

<style>
  .icon-picker-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(52px, 1fr));
    gap: 8px;
  }
  .icon-pick-btn {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 10px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    color: #334155;
    cursor: pointer;
    transition: all 0.2s ease;
  }
  .icon-pick-btn:hover {
    border-color: #2563eb;
    background: #eff6ff;
    color: #2563eb;
    transform: translateY(-2px);
  }
  .icon-pick-btn.active {
    border-color: #0f172a;
    background: #0f172a;
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
  }
  .preview-logo-circle {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.06);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 2rem;
    color: #0f172a;
    overflow: hidden;
  }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-gear-fill me-2 text-primary"></i>Pengaturan Toko &amp; Aplikasi
            </h4>
            <small class="text-muted">Atur nama toko, logo/icon login &amp; sidebar, nama aplikasi, dan alamat struk.</small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-shop me-2"></i>Identitas Toko, Logo &amp; Aplikasi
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
                            <small class="text-muted">Ditampilkan dengan animasi mengetik di halaman login dan header struk.</small>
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

                        <div class="mb-4 p-3 rounded-3 border bg-light">
                            <label class="form-label fw-bold text-dark small mb-2">
                                <i class="bi bi-image me-1 text-primary"></i>Logo / Icon Toko (Login &amp; Sidebar)
                            </label>

                            <div class="mb-3">
                                <small class="text-muted d-block mb-2">1. Pilih Icon Toko:</small>
                                <div class="icon-picker-grid">
                                    <?php foreach ($iconOptions as $iconClass => $label): ?>
                                        <button type="button"
                                                class="icon-pick-btn <?= $activeIcon === $iconClass ? 'active' : '' ?>"
                                                data-icon="<?= htmlspecialchars($iconClass) ?>"
                                                title="<?= htmlspecialchars($label) ?>">
                                            <i class="bi <?= htmlspecialchars($iconClass) ?>"></i>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" name="store_icon" id="storeIconInput" value="<?= htmlspecialchars($activeIcon) ?>">
                            </div>

                            <div class="border-top pt-3">
                                <small class="text-muted d-block mb-2">2. Atau Upload Gambar Logo Custom (Opsional — menggantikan icon di atas):</small>
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-6">
                                        <input type="file" id="logoFileInput" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp,image/gif">
                                    </div>
                                    <div class="col-md-6 d-flex gap-2">
                                        <input type="text"
                                               name="store_logo_url"
                                               id="storeLogoUrlInput"
                                               class="form-control form-control-sm"
                                               value="<?= htmlspecialchars($activeLogoUrl) ?>"
                                               placeholder="URL gambar logo atau upload file...">
                                        <button type="button" id="clearLogoBtn" class="btn btn-sm btn-outline-danger text-nowrap" title="Kembali pakai icon">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                    Gambar yang di-upload otomatis dikompres agar ringan &amp; tersimpan langsung di database. Kosongkan jika ingin memakai icon.
                                </small>
                            </div>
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
                        <div class="fw-bold fs-6 d-flex align-items-center gap-2">
                            <span id="previewSidebarLogo" style="display:inline-flex;align-items:center;">
                                <?= renderStoreLogoHtml($settings, 'width: 22px; height: 22px; object-fit: cover; border-radius: 50%;', 'text-primary') ?>
                            </span>
                            <span><?= htmlspecialchars($settings['sidebar_store_name']) ?></span>
                        </div>
                        <small class="text-light opacity-75 d-block mt-1"><?= htmlspecialchars($settings['app_name']) ?></small>
                        <?php if (!empty($settings['store_address'])): ?>
                            <small class="text-secondary d-block mt-1" style="font-size: 11px;">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($settings['store_address']) ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="p-3 rounded-3 border bg-light text-center">
                        <small class="text-uppercase text-muted fw-bold d-block mb-2" style="font-size: 10px;">Halaman Login</small>
                        <div class="preview-logo-circle" id="previewLoginLogo">
                            <?= renderStoreLogoHtml($settings) ?>
                        </div>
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

<script>
(function () {
    var iconInput = document.getElementById('storeIconInput');
    var logoUrlInput = document.getElementById('storeLogoUrlInput');
    var fileInput = document.getElementById('logoFileInput');
    var clearBtn = document.getElementById('clearLogoBtn');
    var previewLogin = document.getElementById('previewLoginLogo');
    var previewSidebar = document.getElementById('previewSidebarLogo');
    var pickBtns = document.querySelectorAll('.icon-pick-btn');

    function updatePreviews() {
        var logoUrl = (logoUrlInput.value || '').trim();
        var iconClass = iconInput.value || 'bi-shop-window';

        if (logoUrl !== '') {
            var imgLogin = document.createElement('img');
            imgLogin.src = logoUrl;
            imgLogin.alt = 'Logo Toko';
            imgLogin.style.cssText = 'width: 100%; height: 100%; object-fit: cover; border-radius: 50%;';
            previewLogin.innerHTML = '';
            previewLogin.appendChild(imgLogin);

            var imgSide = document.createElement('img');
            imgSide.src = logoUrl;
            imgSide.alt = 'Logo Toko';
            imgSide.style.cssText = 'width: 22px; height: 22px; object-fit: cover; border-radius: 50%;';
            previewSidebar.innerHTML = '';
            previewSidebar.appendChild(imgSide);
        } else {
            previewLogin.innerHTML = '<i class="bi ' + iconClass + '"></i>';
            previewSidebar.innerHTML = '<i class="bi ' + iconClass + ' text-primary"></i>';
        }
    }

    pickBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            pickBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            iconInput.value = btn.getAttribute('data-icon');
            logoUrlInput.value = '';
            if (fileInput) fileInput.value = '';
            updatePreviews();
        });
    });

    if (logoUrlInput) {
        logoUrlInput.addEventListener('input', updatePreviews);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            logoUrlInput.value = '';
            if (fileInput) fileInput.value = '';
            updatePreviews();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (ev) {
                var img = new Image();
                img.onload = function () {
                    var maxDim = 200;
                    var w = img.width;
                    var h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w >= h) {
                            h = Math.round((h / w) * maxDim);
                            w = maxDim;
                        } else {
                            w = Math.round((w / h) * maxDim);
                            h = maxDim;
                        }
                    }
                    var canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    var ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    var dataUrl = canvas.toDataURL('image/png');
                    if (dataUrl.length > 55000) {
                        dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                    }
                    logoUrlInput.value = dataUrl;
                    updatePreviews();
                };
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
})();
</script>

<?php include 'partials/footer.php'; ?>
