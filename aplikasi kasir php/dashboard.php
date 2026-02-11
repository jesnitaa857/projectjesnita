<?php
$conn = getDBConnection();

// Statistik
$barang_count = $conn->query("SELECT COUNT(*) as total FROM barang")->fetch_assoc()['total'];
$stok_total = $conn->query("SELECT SUM(stok) as total FROM barang")->fetch_assoc()['total'];
$transaksi_today = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['total'];
$penghasilan_today = $conn->query("SELECT SUM(total_bayar) as total FROM transaksi WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['total'] ?? 0;

$conn->close();
?>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Barang</h5>
                <p class="card-text display-4"><?php echo $barang_count; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Stok</h5>
                <p class="card-text display-4"><?php echo $stok_total; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Transaksi Hari Ini</h5>
                <p class="card-text display-4"><?php echo $transaksi_today; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Penghasilan Hari Ini</h5>
                <p class="card-text display-4">Rp <?php echo number_format($penghasilan_today, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Selamat Datang di Aplikasi Kasir Sembako</h5>
    </div>
    <div class="card-body">
        <p class="card-text">Aplikasi ini membantu Anda mengelola stok barang, melakukan transaksi penjualan, dan melihat laporan secara efisien.</p>
        <p class="card-text"><strong>Fitur Utama:</strong></p>
        <ul>
            <li>Manajemen Stok Barang (Tambah, Edit, Hapus)</li>
            <li>Transaksi Penjualan dengan Fitur Cetak Nota</li>
            <li>Laporan Stok Barang</li>
            <li>Rekap Transaksi Penjualan</li>
        </ul>
    </div>
</div>