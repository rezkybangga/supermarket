<?php
require 'config/db.php';
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

/* FILTER DATA */
$from   = $_GET['from'] ?? '';
$to     = $_GET['to'] ?? '';
$userId = $_GET['user_id'] ?? ''; // Filter User Baru

$whereClauses = [];
$params = [];

// Filter Tanggal
if($from && $to){
  $whereClauses[] = "DATE(i.created_at) BETWEEN ? AND ?";
  $params[] = $from;
  $params[] = $to;
}

// Filter User/Kasir
if($userId){
  $whereClauses[] = "i.user_id = ?";
  $params[] = $userId;
}

// Gabungkan WHERE
$whereSql = "";
if(!empty($whereClauses)){
    $whereSql = "WHERE " . implode(" AND ", $whereClauses);
}

/* --- LOGIKA PAGINATION --- */
$limit = 15; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* HITUNG TOTAL DATA */
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM invoices i $whereSql");
$stmtCount->execute($params);
$totalData = $stmtCount->fetchColumn();
$totalPages = ceil($totalData / $limit);

/* AMBIL DATA USER (UNTUK DROPDOWN FILTER) */
$users = $pdo->query("SELECT id, username FROM users ORDER BY username ASC")->fetchAll();

/* DATA TRANSAKSI (JOIN USERS) */
$sql = "
  SELECT i.*, 
    u.username as nama_kasir,  -- Ambil nama user
    (SELECT COUNT(*) FROM invoice_items it WHERE it.invoice_id=i.id) AS total_item
  FROM invoices i
  LEFT JOIN users u ON i.user_id = u.id
  $whereSql
  ORDER BY i.created_at DESC
  LIMIT $limit OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

/* TOTAL PENDAPATAN (SESUAI FILTER) */
$stmtTotal = $pdo->prepare("SELECT IFNULL(SUM(total),0) FROM invoices i $whereSql");
$stmtTotal->execute($params);
$totalIncome = $stmtTotal->fetchColumn();

include 'partials/header.php';
?>

<h4 class="mb-4 fw-bold text-primary"><i class="bi bi-file-earmark-text me-2"></i> Laporan Transaksi</h4>

<div class="card shadow-sm mb-4 border-0">
  <div class="card-body">
    <form class="row g-3 align-items-end">
        
        <div class="col-md-3">
            <label class="form-label fw-bold">Dari Tanggal</label>
            <input type="date" name="from" class="form-control" value="<?= $from ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">Sampai Tanggal</label>
            <input type="date" name="to" class="form-control" value="<?= $to ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-bold">Pilih Kasir / User</label>
            <select name="user_id" class="form-select">
                <option value="">-- Semua Kasir --</option>
                <?php foreach($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= $userId == $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars(ucfirst($u['username'])) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill">
                <i class="bi bi-filter"></i> Terapkan
            </button>
            
            <?php if($from || $to || $userId): ?>
                <a href="reports.php" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            <?php endif ?>
        </div>
        
    </form>
  </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center">
            <i class="bi bi-cash-stack fs-3 me-3"></i>
            <div>
                <small class="text-uppercase fw-bold opacity-75">Total Pendapatan (Terfilter)</small>
                <h4 class="mb-0 fw-bold">Rp <?= number_format($totalIncome) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="alert alert-light border shadow-sm d-flex align-items-center justify-content-between">
            <div>
                <small class="text-muted fw-bold">Total Transaksi</small>
                <h5 class="mb-0"><?= $totalData ?> Data</h5>
            </div>
            
            <?php if($from && $to): ?>
            <a href="reports_pdf.php?from=<?= $from ?>&to=<?= $to ?>&user_id=<?= $userId ?>" 
               target="_blank" class="btn btn-danger btn-sm">
               <i class="bi bi-file-pdf"></i> Export PDF
            </a>
            <?php endif ?>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
  <div class="card-body p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
            <th class="ps-3">No</th>
            <th>Invoice</th>
            <th>Tanggal</th>
            <th>Kasir / User</th> <th class="text-center">Shift</th>
            <th class="text-center">Item</th>
            <th class="text-end pe-3">Total</th>
            <th class="text-center" width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = $offset + 1; 
        foreach($data as $d): 
            $shiftLabel = strtoupper($d['shift'] ?? '-');
            $badgeClass = ($shiftLabel === 'PAGI') ? 'bg-primary' : (($shiftLabel === 'SORE') ? 'bg-warning text-dark' : 'bg-secondary');
        ?>
            <tr>
            <td class="ps-3"><?= $no++ ?></td>
            <td class="fw-bold text-primary"><?= $d['invoice_no'] ?></td>
            <td>
                <span class="d-block text-dark"><?= date('d/m/Y', strtotime($d['created_at'])) ?></span>
                <small class="text-muted"><?= date('H:i', strtotime($d['created_at'])) ?></small>
            </td>
            
            <td>
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle text-center me-2 border" style="width:30px; height:30px; line-height:30px;">
                        <i class="bi bi-person-fill text-secondary"></i>
                    </div>
                    <span class="fw-bold text-dark">
                        <?= htmlspecialchars(ucfirst($d['nama_kasir'] ?? 'Admin')) ?>
                    </span>
                </div>
            </td>

            <td class="text-center">
                <span class="badge <?= $badgeClass ?>"><?= $shiftLabel ?></span>
            </td>

            <td class="text-center"><?= $d['total_item'] ?></td>
            <td class="text-end pe-3 fw-bold">Rp <?= number_format($d['total']) ?></td>
            
            <td class="text-center">
                <div class="btn-group btn-group-sm">
                    <a href="print.php?id=<?= $d['id'] ?>" target="_blank" class="btn btn-outline-secondary" title="Cetak Ulang">
                        <i class="bi bi-printer"></i>
                    </a>
                    </div>
            </td>
            </tr>
        <?php endforeach ?>
        
        <?php if(empty($data)): ?>
            <tr>
                <td colspan="8" class="text-center text-muted py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                    Belum ada data transaksi yang sesuai filter.
                </td>
            </tr>
        <?php endif ?>
        </tbody>
        </table>
    </div>
  </div>
</div>

<?php if($totalPages > 1): ?>
<div class="mt-4">
    <nav>
      <ul class="pagination justify-content-center">
        
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page-1 ?>&from=<?= $from ?>&to=<?= $to ?>&user_id=<?= $userId ?>">Previous</a>
        </li>

        <li class="page-item disabled">
            <span class="page-link text-dark fw-bold border-0">
                Halaman <?= $page ?> / <?= $totalPages ?>
            </span>
        </li>

        <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $page+1 ?>&from=<?= $from ?>&to=<?= $to ?>&user_id=<?= $userId ?>">Next</a>
        </li>

      </ul>
    </nav>
</div>
<?php endif ?>

<?php include 'partials/footer.php'; ?>