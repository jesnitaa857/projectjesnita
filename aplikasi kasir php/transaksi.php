<?php
$conn = getDBConnection();

// Generate nomor transaksi
function generateNoTransaksi($conn) {
    $today = date('Ymd');
    $query = "SELECT MAX(SUBSTRING(no_transaksi, 9)) as max_num FROM transaksi WHERE DATE(created_at) = CURDATE()";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $max_num = $row['max_num'] ?? 0;
    $new_num = $max_num + 1;
    return 'TRX-' . $today . '-' . str_pad($new_num, 4, '0', STR_PAD_LEFT);
}

// Proses transaksi
if(isset($_POST['proses_transaksi'])) {
    $no_transaksi = generateNoTransaksi($conn);
    $total_bayar = $_POST['total_bayar'];
    $bayar = $_POST['bayar'];
    $kembali = $bayar - $total_bayar;
    
    // Insert transaksi
    $query_transaksi = "INSERT INTO transaksi (no_transaksi, tanggal_transaksi, total_bayar, bayar, kembali) 
                        VALUES ('$no_transaksi', CURDATE(), $total_bayar, $bayar, $kembali)";
    
    if($conn->query($query_transaksi)) {
        $id_transaksi = $conn->insert_id;
        
        // Insert detail transaksi
        $cart = json_decode($_POST['cart'], true);
        foreach($cart as $item) {
            $id_barang = $item['id'];
            $qty = $item['qty'];
            $harga = $item['harga'];
            $subtotal = $qty * $harga;
            
            $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_barang, qty, harga, subtotal) 
                            VALUES ($id_transaksi, $id_barang, $qty, $harga, $subtotal)";
            $conn->query($query_detail);
            
            // Update stok
            $query_update_stok = "UPDATE barang SET stok = stok - $qty WHERE id_barang = $id_barang";
            $conn->query($query_update_stok);
        }
        
        echo "<script>alert('Transaksi berhasil diproses'); window.location.href='index.php?page=struk&no=$no_transaksi';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal memproses transaksi</div>";
    }
}

// Ambil data barang untuk dropdown
$barang_result = $conn->query("SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Form Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Pilih Barang</label>
                    <select class="form-select" id="barangSelect">
                        <option value="">-- Pilih Barang --</option>
                        <?php while($barang = $barang_result->fetch_assoc()): ?>
                        <option value="<?php echo $barang['id_barang']; ?>" 
                                data-harga="<?php echo $barang['harga_jual']; ?>" 
                                data-stok="<?php echo $barang['stok']; ?>">
                            <?php echo $barang['nama_barang']; ?> - Rp <?php echo number_format($barang['harga_jual'], 0, ',', '.'); ?> 
                            (Stok: <?php echo $barang['stok']; ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Qty</label>
                        <input type="number" class="form-control" id="qtyInput" min="1" value="1">
                    </div>
                    <div class="col-md-6">
                        <label>Harga</label>
                        <input type="text" class="form-control" id="hargaInput" readonly>
                    </div>
                </div>
                
                <button class="btn btn-primary" id="tambahBarangBtn">Tambah ke Keranjang</button>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5>Keranjang Belanja</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="cartTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <!-- Cart items will be added here dynamically -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th id="totalBayar">Rp 0</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <form method="post" id="formTransaksi">
                    <input type="hidden" name="cart" id="cartData">
                    <input type="hidden" name="total_bayar" id="totalBayarInput">
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label>Bayar</label>
                            <input type="number" name="bayar" class="form-control" id="bayarInput" required>
                        </div>
                        <div class="col-md-6">
                            <label>Kembali</label>
                            <input type="text" class="form-control" id="kembaliInput" readonly>
                        </div>
                    </div>
                    
                    <button type="submit" name="proses_transaksi" class="btn btn-success mt-3 w-100" id="prosesBtn" disabled>
                        Proses Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <p><strong>Nomor Transaksi:</strong> <?php echo generateNoTransaksi($conn); ?></p>
                <p><strong>Tanggal:</strong> <?php echo date('d/m/Y'); ?></p>
                <p><strong>Kasir:</strong> Admin</p>
            </div>
        </div>
    </div>
</div>

<script>
let cart = [];

function updateCartDisplay() {
    const cartBody = document.getElementById('cartBody');
    const totalBayar = document.getElementById('totalBayar');
    const totalBayarInput = document.getElementById('totalBayarInput');
    const cartData = document.getElementById('cartData');
    const prosesBtn = document.getElementById('prosesBtn');
    
    cartBody.innerHTML = '';
    let total = 0;
    
    cart.forEach((item, index) => {
        const subtotal = item.qty * item.harga;
        total += subtotal;
        
        cartBody.innerHTML += `
            <tr>
                <td>${item.nama}</td>
                <td>${item.qty}</td>
                <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                <td>Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td>
                    <button class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
    });
    
    totalBayar.textContent = 'Rp ' + total.toLocaleString('id-ID');
    totalBayarInput.value = total;
    cartData.value = JSON.stringify(cart);
    
    // Enable/disable button
    prosesBtn.disabled = cart.length === 0;
}

function addToCart() {
    const select = document.getElementById('barangSelect');
    const qtyInput = document.getElementById('qtyInput');
    const hargaInput = document.getElementById('hargaInput');
    
    const selectedOption = select.options[select.selectedIndex];
    if(!selectedOption.value) {
        alert('Pilih barang terlebih dahulu');
        return;
    }
    
    const id = selectedOption.value;
    const nama = selectedOption.text.split(' - ')[0];
    const harga = parseFloat(hargaInput.value);
    const qty = parseInt(qtyInput.value);
    const stok = parseInt(selectedOption.getAttribute('data-stok'));
    
    if(qty > stok) {
        alert('Stok tidak mencukupi! Stok tersedia: ' + stok);
        return;
    }
    
    // Cek apakah barang sudah ada di cart
    const existingIndex = cart.findIndex(item => item.id === id);
    if(existingIndex !== -1) {
        cart[existingIndex].qty += qty;
    } else {
        cart.push({ id, nama, harga, qty });
    }
    
    updateCartDisplay();
    select.value = '';
    qtyInput.value = 1;
    hargaInput.value = '';
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

// Event listeners
document.getElementById('barangSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    if(selectedOption.value) {
        document.getElementById('hargaInput').value = selectedOption.getAttribute('data-harga');
    } else {
        document.getElementById('hargaInput').value = '';
    }
});

document.getElementById('tambahBarangBtn').addEventListener('click', addToCart);

document.getElementById('bayarInput').addEventListener('input', function() {
    const bayar = parseFloat(this.value) || 0;
    const total = parseFloat(document.getElementById('totalBayarInput').value) || 0;
    const kembali = bayar - total;
    
    document.getElementById('kembaliInput').value = kembali > 0 ? 'Rp ' + kembali.toLocaleString('id-ID') : 'Rp 0';
});

document.getElementById('formTransaksi').addEventListener('submit', function(e) {
    if(cart.length === 0) {
        e.preventDefault();
        alert('Keranjang belanja kosong!');
    }
});
</script>