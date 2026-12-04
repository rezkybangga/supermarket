<?php
require 'config/db.php';
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

/* =====================
   TAMBAH CATEGORY
===================== */
if(isset($_POST['save'])){
  try {
    $pdo->prepare("INSERT INTO categories(name) VALUES(?)")->execute([trim($_POST['name'])]);
    setFlash('success', 'Kategori Ditambahkan', 'Kategori baru berhasil disimpan.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menambah Kategori', $e->getMessage());
  }
  header("Location: categories.php"); exit;
}

/* =====================
   UPDATE CATEGORY
===================== */
if(isset($_POST['update'])){
  try {
    $pdo->prepare("UPDATE categories SET name=? WHERE id=?")
        ->execute([ trim($_POST['name']), $_POST['id'] ]);
    setFlash('success', 'Kategori Diperbarui', 'Perubahan kategori berhasil disimpan.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Memperbarui Kategori', $e->getMessage());
  }
  header("Location: categories.php"); exit;
}

/* =====================
   HAPUS CATEGORY
===================== */
if(isset($_GET['delete'])){
  try {
    $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'Kategori Dihapus', 'Kategori berhasil dihapus.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menghapus Kategori', $e->getMessage());
  }
  header("Location: categories.php"); exit;
}

/* =====================
   LIST CATEGORY
===================== */
$data = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="bi bi-tags-fill me-2 text-primary"></i>Manajemen Kategori
        </h4>
        <span class="badge bg-light text-dark border">Total: <?= count($data) ?> Kategori</span>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Kategori Baru
            </h6>
        </div>
        <div class="card-body bg-light">
            <form method="post" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label class="form-label small fw-bold text-muted">Nama Kategori</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-tag"></i></span>
                        <input class="form-control" name="name" placeholder="Cth: Makanan, Minuman, Elektronik" required>
                    </div>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary fw-bold" name="save">
                        <i class="bi bi-save me-1"></i> Simpan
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
                            <th class="ps-4 py-3">Nama Kategori</th>
                            <th class="py-3 text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($data as $d): ?>
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">
                                    <i class="bi bi-hash text-muted me-1"></i> <?= htmlspecialchars($d['name']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-light border text-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#edit<?= $d['id'] ?>"
                                            title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <a href="?delete=<?= $d['id'] ?>" 
                                       data-loading data-loading-text="Menghapus kategori..."
                                       onclick="return confirm('Yakin ingin menghapus kategori <?= htmlspecialchars($d['name'], ENT_QUOTES) ?>?')" 
                                       class="btn btn-sm btn-light border text-danger"
                                       title="Hapus Kategori">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="edit<?= $d['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <form method="post" class="modal-content border-0 shadow">
                                    <div class="modal-header bg-warning bg-opacity-10">
                                        <h5 class="modal-title fw-bold text-warning">
                                            <i class="bi bi-pencil-square me-2"></i>Edit Kategori
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Nama Kategori</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                                <input class="form-control" name="name" value="<?= $d['name'] ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-warning fw-bold text-dark" name="update">
                                            <i class="bi bi-check-lg me-1"></i> Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach ?>
                    
                    <?php if(empty($data)): ?>
                        <tr>
                            <td colspan="2" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                Belum ada kategori data.
                            </td>
                        </tr>
                    <?php endif ?>
                    
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>