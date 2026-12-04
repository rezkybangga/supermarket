<?php
require 'config/db.php';

/* ================= 1. CEK SESI ================= */
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

$role = $_SESSION['user']['role'];
if (!in_array($role, ['admin','kasir','owner'])) { die('Akses ditolak.'); }

/* ================= 2. DATA PENDUKUNG ================= */
$totalToday = $pdo->query("SELECT IFNULL(SUM(total),0) FROM invoices WHERE DATE(created_at)=CURDATE()")->fetchColumn();

// AMBIL PRODUK
$products = $pdo->query("
    SELECT id, code, barcode, name, unit, price, wholesale_price, wholesale_qty, inventory 
    FROM products WHERE inventory > 0 ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'partials/header.php'; ?>

<style>
    /* Style Switch Grosir */
    .form-check-input:checked { background-color: #0dcaf0; border-color: #0dcaf0; }
    .price-tag { font-size: 0.95rem; font-weight: 700; font-family: 'Nunito', sans-serif; }
    .price-grosir { color: #0dcaf0; } 
    .price-normal { color: #0d6efd; }
    
    /* Style Shortcut Buttons (Laravel Style) */
    .btn-shortcut { 
        font-size: 0.75rem; 
        font-weight: 600; 
        text-transform: uppercase; 
        letter-spacing: 0.5px;
        border: 1px solid #dee2e6; 
        background: #fff; 
        color: #6c757d;
        padding: 8px 10px;
        transition: all 0.2s;
        border-radius: 6px;
    }
    .btn-shortcut:hover { 
        background: #f8f9fa; 
        border-color: #adb5bd; 
        color: #212529; 
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .kbd { 
        background-color: #343a40; 
        color: #fff; 
        padding: 2px 6px; 
        border-radius: 4px; 
        font-family: 'Consolas', monospace; 
        font-size: 11px;
        margin-right: 6px;
    }
</style>

<div class="container-fluid py-3">
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="bi bi-laptop me-2"></i>KASIR / POS
            </h4>
            <small class="text-muted">
                <i class="bi bi-person-circle me-1"></i> Operator: <b><?= $_SESSION['user']['username'] ?></b> 
                <span class="mx-2">|</span> 
                <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
            </small>
        </div>
        <div class="card bg-primary text-white px-4 py-2 shadow-sm border-0 rounded-3">
            <div class="d-flex align-items-center">
                <div class="me-3 bg-white bg-opacity-25 rounded-circle p-2">
                    <i class="bi bi-graph-up-arrow fs-4 text-white"></i>
                </div>
                <div>
                    <small class="opacity-75 text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Omset Hari Ini</small>
                    <h4 class="mb-0 fw-bold">Rp <?= number_format($totalToday) ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">

        <div class="col-md-8">
            <div class="card shadow-sm h-100 border-0 rounded-3">
                <div class="card-body p-0 d-flex flex-column h-100">
                    
                    <div class="p-2 border-bottom bg-light d-flex gap-2 overflow-auto align-items-center">
                        <button class="btn btn-shortcut flex-fill" onclick="focusScan()">
                            <span class="kbd">F1</span> <i class="bi bi-qr-code-scan me-1"></i> Scan
                        </button>
                        <button class="btn btn-shortcut flex-fill" onclick="focusSearch()">
                            <span class="kbd">F2</span> <i class="bi bi-search me-1"></i> Cari
                        </button>
                        <button class="btn btn-shortcut flex-fill" onclick="focusQtyLastItem()">
                            <span class="kbd">F3</span> <i class="bi bi-pencil-square me-1"></i> Qty
                        </button>
                        <button class="btn btn-shortcut flex-fill" onclick="toggleGrosirLastItem()">
                            <span class="kbd">F4</span> <i class="bi bi-tags-fill me-1 text-info"></i> Grosir
                        </button>
                        <button class="btn btn-shortcut flex-fill text-danger" onclick="resetCart()">
                            <span class="kbd bg-danger border-danger">F9</span> <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </button>
                    </div>

                    <div class="table-responsive flex-grow-1" style="max-height: 50vh; overflow-y: auto;">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="bg-dark text-white sticky-top">
                                <tr>
                                    <th class="ps-3 py-3">Produk</th>
                                    <th width="100" class="text-center">Qty</th>
                                    <th width="180" class="text-end">Harga</th>
                                    <th width="80" class="text-center"><i class="bi bi-tag"></i></th> 
                                    <th width="150" class="text-end">Subtotal</th>
                                    <th width="50"></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody"></tbody>
                        </table>
                    </div>

                    <div class="p-3 bg-white border-top">
                        <div class="input-group input-group-lg shadow-sm mb-2">
                            <span class="input-group-text bg-white border-primary text-primary border-end-0">
                                <i class="bi bi-qr-code-scan"></i>
                            </span>
                            <input id="scanInput" class="form-control border-primary border-start-0 fw-bold" placeholder="Scan Barcode... [F1]" autofocus>
                        </div>

                        <div class="position-relative">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-secondary text-secondary border-end-0">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input id="nameInput" class="form-control border-secondary border-start-0" placeholder="Cari Nama Barang Manual... [F2]" autocomplete="off">
                            </div>
                            <div id="nameDropdown" class="list-group position-absolute w-100 shadow" style="z-index: 1000; max-height: 250px; overflow-y: auto; display: none; top: 100%;"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-lg border-0 h-100 rounded-3">
                <div class="card-body d-flex flex-column bg-white rounded-3">
                    
                    <div class="text-end mb-4 mt-2">
                        <small class="text-uppercase fw-bold text-muted">Total Tagihan</small>
                        <h1 class="display-4 fw-bolder text-dark mb-0" style="letter-spacing: -2px;">
                            Rp <span id="totalDisplay">0</span>
                        </h1>
                    </div>

                    <div id="step1_pay">
                        
                        <button class="btn btn-warning w-100 mb-3 fw-bold text-dark shadow-sm py-2" onclick="focusBayar()">
                            <i class="bi bi-wallet2 me-2"></i> <span class="kbd bg-dark border-dark text-warning">F8</span> INPUT BAYAR
                        </button>

                        <div class="bg-light p-3 rounded-3 border mb-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-primary small text-uppercase">
                                    <i class="bi bi-cash-stack me-1"></i> Uang Diterima
                                </label>
                                <input type="number" id="payAmount" class="form-control form-control-lg fw-bold text-end fs-3 border-primary" placeholder="0" oninput="calcChange()" onfocus="this.select()">
                            </div>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-white">
                                <span class="fw-bold text-secondary small text-uppercase">
                                    <i class="bi bi-arrow-return-left me-1"></i> Kembalian
                                </span>
                                <h3 class="fw-bold mb-0 text-success" id="changeDisplay">Rp 0</h3>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">METODE PEMBAYARAN</label>
                            <select id="payMethod" class="form-select form-select-lg fw-bold">
                                <option value="TUNAI" selected>TUNAI (CASH)</option>
                                <option value="QRIS">QRIS / TRANSFER</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button id="btnPay" class="btn btn-success btn-lg py-3 fw-bold shadow mb-2" onclick="processTransaction()">
                                <i class="bi bi-printer-fill me-2"></i> BAYAR & CETAK (ENTER)
                            </button>
                        </div>
                    </div>

                    <div id="step2_print" class="d-none text-center h-100 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <div class="mb-3">
                                <i class="bi bi-patch-check-fill text-success" style="font-size: 5rem;"></i>
                            </div>
                            <h3 class="fw-bold">Transaksi Berhasil!</h3>
                            <div class="alert alert-success d-inline-block py-1 px-4 rounded-pill fw-bold mt-2 shadow-sm">
                                Kembalian: <span id="finalChange">Rp 0</span>
                            </div>
                        </div>
                        <button id="btnPrint" class="btn btn-primary btn-lg w-100 mb-3 py-3 fw-bold shadow" onclick="printStruk()">
                            <i class="bi bi-printer me-2"></i> CETAK ULANG (ENTER)
                        </button>
                        <button class="btn btn-outline-secondary w-100 py-2" onclick="finishTransaction()">
                            <i class="bi bi-arrow-repeat me-2"></i> Transaksi Baru (ESC)
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<iframe id="hiddenFrame" style="position:absolute; left:-9999px; width:0; height:0; border:0;"></iframe>

<script>
    let products = {}, productList = [], cart = {}, totalPay = 0;
    let lastInvoiceId = 0;
    let lastAddedId = null; 

    // --- 1. LOAD DATA ---
    <?php foreach($products as $p): ?>
    products["<?= $p['barcode'] ?>"] = products["<?= $p['code'] ?>"] = {
        id: <?= $p['id'] ?>, 
        code: "<?= $p['code'] ?>", 
        name: "<?= addslashes($p['name']) ?>", 
        price: <?= $p['price'] ?>, 
        wholesale_price: <?= $p['wholesale_price'] > 0 ? $p['wholesale_price'] : $p['price'] ?>,
        wholesale_qty: <?= $p['wholesale_qty'] ?>,
        stock_db: <?= $p['inventory'] ?>
    };
    productList.push(products["<?= $p['code'] ?>"]);
    <?php endforeach ?>

    // --- 2. TAMBAH ITEM ---
    function addItem(p){
        if(!p) { showNotify('error', 'Data Tidak Valid', 'Data barang tidak valid!'); return; }
        if(!cart[p.id]) { cart[p.id] = { ...p, qty: 0, use_wholesale: false }; }
        
        if(cart[p.id].qty + 1 > p.stock_db) {
            showNotify('warning', 'Stok Habis', 'Stok tersisa hanya ' + p.stock_db + '.');
            return;
        }
        
        cart[p.id].qty++; 
        lastAddedId = p.id; 

        checkAutoWholesale(cart[p.id]);
        render();
        
        document.getElementById('scanInput').value = '';
        document.getElementById('nameInput').value = '';
        document.getElementById('nameDropdown').style.display = 'none'; 
        document.getElementById('scanInput').focus(); 
    }

    function checkAutoWholesale(item) {
        if(item.wholesale_qty > 0 && item.qty >= item.wholesale_qty) {
            item.use_wholesale = true;
        } else {
            item.use_wholesale = false;
        }
    }

    // --- 3. INPUT SCANNER ---
    const scanInput = document.getElementById('scanInput');
    scanInput.onkeydown = e => {
        if(e.key === 'Enter'){
            let code = scanInput.value.trim();
            if(!code) return;
            if(!products[code]) { showNotify('error', 'Tidak Ditemukan', 'Barang dengan barcode tersebut tidak ditemukan.'); return; }
            addItem(products[code]);
        }
    };

    // --- 4. RENDER TABEL ---
    function render(){
        let t = 0; const body = document.getElementById('cartBody'); body.innerHTML = '';
        
        let cartItems = Object.values(cart).reverse();

        cartItems.forEach(item => {
            let activePrice = item.use_wholesale ? item.wholesale_price : item.price;
            let sub = item.qty * activePrice; 
            t += sub;
            let sisaStok = item.stock_db - item.qty;
            let priceClass = item.use_wholesale ? 'price-grosir' : 'price-normal';
            let labelGrosir = item.use_wholesale ? '<span class="badge bg-info text-dark ms-1">GROSIR</span>' : '';
            let checked = item.use_wholesale ? 'checked' : '';
            let disabled = (item.wholesale_qty <= 0 || item.wholesale_price <= 0) ? 'disabled' : '';
            
            let rowClass = (item.id === lastAddedId) ? 'table-warning' : '';

            body.innerHTML += `<tr class="${rowClass}">
                <td class="ps-3">
                    <span class="fw-bold">${item.name}</span>${labelGrosir}<br>
                    <small class="text-muted"><i class="bi bi-box-seam me-1"></i>Sisa: ${sisaStok}</small>
                </td>
                <td>
                    <input type="number" id="qty-${item.id}" class="form-control form-control-sm text-center fw-bold" 
                        value="${item.qty}" min="1" max="${item.stock_db}" 
                        onchange="updateQty(${item.id}, this.value)" onfocus="this.select()">
                    ${item.wholesale_qty > 0 ? `<small class="text-muted d-block text-center" style="font-size:10px">Min: ${item.wholesale_qty}</small>` : ''}
                </td>
                <td class="text-end">
                    <div class="${priceClass} price-tag">Rp ${activePrice.toLocaleString('id-ID')}</div>
                </td>
                <td class="text-center">
                    <div class="form-check form-switch d-flex justify-content-center">
                        <input id="grosir-${item.id}" class="form-check-input" type="checkbox" 
                            onchange="toggleWholesale(${item.id})" ${checked} ${disabled}>
                    </div>
                </td>
                <td class="text-end fw-bold text-dark">Rp ${sub.toLocaleString('id-ID')}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-light text-danger border-0" onclick="removeItem(${item.id})">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </td>
            </tr>`;
        });
        
        if(!t) body.innerHTML = `<tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-cart-x fs-1 opacity-25 d-block mb-2"></i>Keranjang Kosong.<br>Tekan [F1] untuk Scan Barcode</td></tr>`;
        
        totalPay = t; 
        document.getElementById('totalDisplay').innerText = t.toLocaleString('id-ID'); 
        calcChange();
    }

    // --- FUNGSI UPDATE & TOGGLE ---
    function updateQty(id, val){
        val = parseInt(val); let item = cart[id];
        if(val < 1) { render(); return; }
        if(val > item.stock_db) { showNotify('warning', 'Stok Terbatas', 'Stok tidak cukup, disesuaikan ke maksimal (' + item.stock_db + ').'); item.qty = item.stock_db; } else { item.qty = val; }
        lastAddedId = id; 
        checkAutoWholesale(item);
        render();
    }

    function toggleWholesale(id) {
        cart[id].use_wholesale = !cart[id].use_wholesale;
        lastAddedId = id; 
        render();
    }

    function removeItem(id){ 
        delete cart[id]; 
        if(lastAddedId === id) lastAddedId = null;
        render(); 
    }
    
    function resetCart(){ 
        if(Object.keys(cart).length && !confirm('Reset Transaksi?')) return; 
        location.reload(); 
    }

    // --- INPUT MANUAL ---
    const nameInput = document.getElementById('nameInput');
    const nameDropdown = document.getElementById('nameDropdown');
    nameInput.onkeyup = () => {
        let q = nameInput.value.toLowerCase();
        nameDropdown.innerHTML = ''; 
        if(q.length < 1) { nameDropdown.style.display = 'none'; return; }
        let found = productList.filter(p => p.name.toLowerCase().includes(q));
        if(found.length > 0) {
            nameDropdown.style.display = 'block';
            found.slice(0, 10).forEach(p => {
                nameDropdown.innerHTML += `
                <a href="javascript:void(0)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                   onclick="selectManualItem('${p.code}')">
                   <div>
                        <span class="fw-bold text-dark">${p.name}</span><br>
                        <small class="text-muted"><i class="bi bi-box-seam"></i> ${p.stock_db}</small>
                   </div>
                   <span class="badge bg-primary rounded-pill">Rp ${p.price.toLocaleString('id-ID')}</span>
                </a>`;
            });
        }
    };
    function selectManualItem(code) { let p = products[code]; if(p) addItem(p); }

    // --- PEMBAYARAN ---
    function calcChange() {
        let bayar = parseInt(document.getElementById('payAmount').value) || 0;
        let kembali = bayar - totalPay;
        let display = document.getElementById('changeDisplay');
        if(kembali >= 0) { 
            display.innerText = "Rp " + kembali.toLocaleString('id-ID'); 
            display.className = "fw-bold mb-0 text-success"; 
        } else { 
            display.innerText = "Kurang Rp " + Math.abs(kembali).toLocaleString('id-ID'); 
            display.className = "fw-bold mb-0 text-danger"; 
        }
    }

    function processTransaction() {
        if (totalPay === 0) {
            showNotify('warning', 'Keranjang Kosong', 'Tambahkan produk terlebih dahulu sebelum membayar.');
            return;
        }
        let payAmount = document.getElementById('payAmount').value;
        let payMethod = document.getElementById('payMethod').value;
        let bayar = parseInt(payAmount) || 0;
        if (payMethod === 'TUNAI' && bayar < totalPay) {
            showNotify('error', 'Pembayaran Kurang', 'Nominal uang bayar masih kurang dari total belanja.');
            return;
        }

        let btnPay = document.getElementById('btnPay');
        btnPay.disabled = true;
        btnPay.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        showLoading('Menyimpan transaksi...');

        let itemsToSend = Object.values(cart).map(i => ({ 
            id: i.id, qty: i.qty, price: i.use_wholesale ? i.wholesale_price : i.price 
        }));

        fetch('save_transaction.php', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                total: totalPay, method: payMethod, paid: bayar,
                change: Math.max(bayar - totalPay, 0), items: itemsToSend
            })
        })
        .then(r => r.json())
        .then(res => {
            hideLoading();
            if (!res.success) {
                btnPay.disabled = false;
                btnPay.innerHTML = '<i class="bi bi-printer-fill me-2"></i> BAYAR & CETAK (ENTER)';
                showNotify('error', 'Transaksi Gagal', res.error || 'Gagal menyimpan transaksi.');
                return;
            }
            lastInvoiceId = res.invoice_id;
            document.getElementById('step1_pay').classList.add('d-none');
            document.getElementById('step2_print').classList.remove('d-none');
            
            let kembali = Math.max(bayar - totalPay, 0);
            document.getElementById('finalChange').innerText = "Rp " + kembali.toLocaleString('id-ID');

            showNotify('success', 'Transaksi Berhasil!', 'Transaksi #' + res.invoice_id + ' tersimpan. Menyiapkan struk...');
            printStruk();
        })
        .catch(err => {
            console.error(err);
            hideLoading();
            btnPay.disabled = false;
            btnPay.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> BAYAR & CETAK';
            showNotify('error', 'Koneksi Error', 'Gagal terhubung ke server. Silakan coba lagi.');
        });
    }

    function printStruk() {
        if(!lastInvoiceId) return;
        let frame = document.getElementById('hiddenFrame');
        frame.src = 'print.php?id=' + lastInvoiceId;
        frame.onload = function() {
            let win = frame.contentWindow;
            win.focus();
            win.onafterprint = function() { window.location.reload(); };
            win.print();
        }
    }

    function finishTransaction() { location.reload(); }

    /* =========================================
       SHORTCUT / HOTKEYS
    ========================================= */
    function focusScan() { document.getElementById('scanInput').focus(); }
    function focusSearch() { document.getElementById('nameInput').focus(); }
    function focusBayar() { document.getElementById('payAmount').focus(); }
    
    function focusQtyLastItem() {
        if(lastAddedId && document.getElementById('qty-' + lastAddedId)) {
            document.getElementById('qty-' + lastAddedId).focus();
        } else if (Object.keys(cart).length > 0) {
            let keys = Object.keys(cart);
            let lastKey = keys[keys.length-1];
            document.getElementById('qty-' + lastKey).focus();
        } else { showNotify('warning', 'Keranjang Kosong', 'Belum ada barang di keranjang.'); }
    }

    function toggleGrosirLastItem() {
        if(lastAddedId && document.getElementById('grosir-' + lastAddedId)) {
            let chk = document.getElementById('grosir-' + lastAddedId);
            if(!chk.disabled) {
                chk.checked = !chk.checked;
                toggleWholesale(lastAddedId);
            } else { showNotify('info', 'Info Grosir', 'Barang ini tidak memiliki harga grosir.'); }
        }
    }

    document.addEventListener('keydown', (e) => {
        if(e.key === 'F1') { e.preventDefault(); focusScan(); }
        if(e.key === 'F2') { e.preventDefault(); focusSearch(); }
        if(e.key === 'F3') { e.preventDefault(); focusQtyLastItem(); }
        if(e.key === 'F4') { e.preventDefault(); toggleGrosirLastItem(); }
        if(e.key === 'F8') { e.preventDefault(); focusBayar(); }
        if(e.key === 'F9') { e.preventDefault(); resetCart(); }
        if(e.key === 'Escape') { 
            if(!document.getElementById('step2_print').classList.contains('d-none')) {
                finishTransaction();
            } else {
                document.getElementById('scanInput').value = '';
                document.getElementById('scanInput').focus();
            }
        }
        if(e.key === 'Enter') {
            if(document.activeElement === document.getElementById('payAmount')) { processTransaction(); }
            else if(!document.getElementById('step2_print').classList.contains('d-none')) { printStruk(); }
        }
    });

    window.onload = focusScan;

</script>

<?php include 'partials/footer.php'; ?>