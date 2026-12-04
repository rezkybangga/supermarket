<?php
require 'config/db.php';

/* =====================
   AUTH
===================== */
if(!isset($_SESSION['user'])){ header("Location: login.php"); exit; }

/* Normalize session */
if(is_string($_SESSION['user'])){
  $_SESSION['user'] = [ 'username' => $_SESSION['user'], 'role' => 'admin' ];
}

/* Access Control */
if(!in_array($_SESSION['user']['role'], ['admin','owner'])){ die('Akses ditolak'); }

/* =====================
   TAMBAH USER
===================== */
if(isset($_POST['save'])){
  try {
    $pdo->prepare("INSERT INTO users(username,email,role,password) VALUES(?,?,?,?)")
        ->execute([ trim($_POST['username']), trim($_POST['email']), $_POST['role'], md5($_POST['password']) ]);
    setFlash('success', 'User Ditambahkan', 'Akun user baru berhasil disimpan.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menambah User', $e->getMessage());
  }
  header("Location: users.php"); exit;
}

/* =====================
   UPDATE USER
===================== */
if(isset($_POST['update'])){
  try {
    $password = !empty($_POST['password']) ? md5($_POST['password']) : ($_POST['old_password'] ?? '');
    if ($password === '') {
      $stmtOld = $pdo->prepare("SELECT password FROM users WHERE id=?");
      $stmtOld->execute([$_POST['id']]);
      $password = (string) $stmtOld->fetchColumn();
    }
    $pdo->prepare("UPDATE users SET username=?, email=?, role=?, password=? WHERE id=?")
        ->execute([ trim($_POST['username']), trim($_POST['email']), $_POST['role'], $password, $_POST['id'] ]);
    setFlash('success', 'User Diperbarui', 'Data akun user berhasil diperbarui.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Memperbarui User', $e->getMessage());
  }
  header("Location: users.php"); exit;
}

/* =====================
   HAPUS USER
===================== */
if(isset($_GET['delete'])){
  try {
    $check = $pdo->prepare("SELECT role FROM users WHERE id=?");
    $check->execute([$_GET['delete']]);
    $u = $check->fetch();

    if($u && $u['role'] === 'owner'){
      setFlash('error', 'Tidak Diizinkan', 'Akun Owner tidak boleh dihapus.');
      header("Location: users.php"); exit;
    }

    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_GET['delete']]);
    setFlash('success', 'User Dihapus', 'Akun user berhasil dihapus.');
  } catch (Exception $e) {
    setFlash('error', 'Gagal Menghapus User', $e->getMessage());
  }
  header("Location: users.php"); exit;
}

/* =====================
   LIST USER
===================== */
$data = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark">
            <i class="bi bi-people-fill me-2 text-primary"></i>Manajemen User
        </h4>
        <span class="badge bg-light text-dark border">Total: <?= count($data) ?> User</span>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-person-plus-fill me-2"></i> Tambah User Baru
            </h6>
        </div>
        <div class="card-body bg-light">
            <form method="post" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
                        <input class="form-control" name="username" placeholder="Cth: johndoe" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                        <input class="form-control" name="email" placeholder="email@contoh.com" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Role</label>
                    <select class="form-select" name="role" required>
                        <option value="">Pilih...</option>
                        <option value="admin">Admin</option>
                        <option value="kasir">Kasir</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="*****" required>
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
                            <th class="ps-4 py-3">User Profile</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Role</th>
                            <th class="py-3">Password (Hash)</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($data as $d): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                        <i class="bi bi-person-fill fs-5"></i>
                                    </div>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($d['username']) ?></span>
                                </div>
                            </td>
                            <td class="text-muted">
                                <?= htmlspecialchars($d['email']) ?>
                            </td>
                            <td>
                                <?php 
                                    $badgeColor = match($d['role']) {
                                        'owner' => 'danger',
                                        'admin' => 'warning',
                                        default => 'info'
                                    };
                                    $iconRole = match($d['role']) {
                                        'owner' => 'bi-shield-lock-fill',
                                        'admin' => 'bi-gear-fill',
                                        default => 'bi-cart-fill'
                                    };
                                ?>
                                <span class="badge bg-<?= $badgeColor ?> bg-opacity-10 text-<?= $badgeColor ?> border border-<?= $badgeColor ?> border-opacity-25 px-3 py-2 rounded-pill">
                                    <i class="bi <?= $iconRole ?> me-1"></i> <?= strtoupper($d['role']) ?>
                                </span>
                            </td>
                            <td>
                                <code class="text-muted small" title="<?= $d['password'] ?>">
                                    <?= substr($d['password'], 0, 10) ?>...
                                </code>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button class="btn btn-sm btn-light border text-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#edit<?= $d['id'] ?>"
                                            title="Edit User">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <?php if($d['role'] !== 'owner'): ?>
                                    <a href="?delete=<?= $d['id'] ?>" 
                                       data-loading data-loading-text="Menghapus user..."
                                       onclick="return confirm('Yakin ingin menghapus user <?= htmlspecialchars($d['username'], ENT_QUOTES) ?>?')" 
                                       class="btn btn-sm btn-light border text-danger"
                                       title="Hapus User">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-light border text-muted" disabled title="Owner tidak bisa dihapus">
                                        <i class="bi bi-lock-fill"></i>
                                    </button>
                                    <?php endif ?>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="edit<?= $d['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <form method="post" class="modal-content border-0 shadow">
                                    <div class="modal-header bg-warning bg-opacity-10">
                                        <h5 class="modal-title fw-bold text-warning">
                                            <i class="bi bi-pencil-square me-2"></i>Edit User
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                                <input class="form-control" name="username" value="<?= $d['username'] ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                                <input class="form-control" name="email" value="<?= $d['email'] ?>" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Role</label>
                                            <select class="form-select" name="role">
                                                <option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>Admin</option>
                                                <option value="kasir" <?= $d['role']=='kasir'?'selected':'' ?>>Kasir</option>
                                                <option value="owner" <?= $d['role']=='owner'?'selected':'' ?>>Owner</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Password Baru</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                                <input type="password" class="form-control" name="password" placeholder="Isi jika ingin mengganti password" required>
                                            </div>
                                            <div class="form-text text-muted small">*Password wajib diisi ulang untuk update.</div>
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