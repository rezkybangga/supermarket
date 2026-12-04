<?php
require 'config/db.php';
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

/* =====================
   TAMBAH CUSTOMER
===================== */
if(isset($_POST['save'])){
  try {
    $pdo->prepare("INSERT INTO customers(name,phone,address) VALUES(?,?,?)")
        ->execute([ trim($_POST['name']), trim($_POST['phone']), trim($_POST['address']) ]);
    setFlash('success', 'Pelanggan Ditambahkan', 'Data pelanggan baru berhasil disimpan.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menambah Pelanggan', $e->getMessage());
  }
  header("Location: customers.php"); exit;
}

/* =====================
   UPDATE CUSTOMER
===================== */
if(isset($_POST['update'])){
  try {
    $pdo->prepare("UPDATE customers SET name=?, phone=?, address=? WHERE id=?")
        ->execute([ trim($_POST['name']), trim($_POST['phone']), trim($_POST['address']), $_POST['id'] ]);
    setFlash('success', 'Pelanggan Diperbarui', 'Data pelanggan berhasil diperbarui.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Memperbarui Pelanggan', $e->getMessage());
  }
  header("Location: customers.php"); exit;
}

/* =====================
   HAPUS CUSTOMER
===================== */
if(isset($_GET['delete'])){
  try {
    $pdo->prepare("DELETE FROM customers WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Pelanggan Dihapus', 'Data pelanggan berhasil dihapus.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menghapus Pelanggan', $e->getMessage());
  }
  header("Location: customers.php"); exit;
}

/* =====================
   LIST CUSTOMER
===================== */
$data = $pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="bi bi-people-fill me-2 text-primary"></i>Manajemen Customer
        </h4>
        <span class="badge bg-light text-dark border">Total: <?= count($data) ?> Pelanggan</span>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-person-plus-fill me-2"></i> Tambah Pelanggan Baru
            </h6>
        </div>
        <div class="card-body bg-light">
            <form method="post" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                        <input class="form-control" name="name" placeholder="Cth: Budi Santoso" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">No. Handphone</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-telephone"></i></span>
                        <input class="form-control" name="phone" placeholder="0812..." required>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">Alamat</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-geo-alt"></i></span>
                        <input class="form-control" name="address" placeholder="Kota / Alamat Lengkap">
                    </div>
                </div>
                <div class="col-md-1 d-grid">
                    <button class="btn btn-primary fw-bold" name="save">
                        <i class="bi bi-save"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr style="font-size: 0.85rem; text-transform: uppercase;">
                            <th class="ps-4 py-3">Nama Pelanggan</th>
                            <th class="py-3">Kontak</th>
                            <th class="py-3">Alamat</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($data as $d): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                        <i class="bi bi-person-fill fs-5"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($d['name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-telephone-fill me-1 text-success"></i> <?= htmlspecialchars($d['phone']) ?>
                                </span>
                            </td>
                            <td class="text-muted small">
                                <i class="bi bi-geo-alt me-1 opacity-50"></i> <?= htmlspecialchars($d['address']) ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-light border text-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#edit<?= $d['id'] ?>"
                                            title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <a href="?delete=<?= $d['id'] ?>" 
                                       data-loading data-loading-text="Menghapus pelanggan..."
                                       onclick="return confirm('Yakin ingin menghapus pelanggan <?= htmlspecialchars($d['name'], ENT_QUOTES) ?>?')" 
                                       class="btn btn-sm btn-light border text-danger"
                                       title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="edit<?= $d['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <form method="post" class="modal-content border-0 shadow">
                                    <div class="modal-header bg-warning bg-opacity-10">
                                        <h5 class="modal-title fw-bold text-warning">
                                            <i class="bi bi-pencil-square me-2"></i>Edit Pelanggan
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Nama Lengkap</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                                <input class="form-control" name="name" value="<?= $d['name'] ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">No. Handphone</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                                <input class="form-control" name="phone" value="<?= $d['phone'] ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Alamat</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                                <input class="form-control" name="address" value="<?= $d['address'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning fw-bold text-dark" name="update">
                                            <i class="bi bi-check-lg me-1"></i> Update Data
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>