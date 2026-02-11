<?php
$conn = getDBConnection();

if(!isset($_GET['no'])) {
    header('Location: index.php?page=transaksi');
    exit;
}

$no_transaksi = $conn->real_escape_string($_GET['no']);

// Ambil data transaksi
$query = "SELECT t.*, DATE_FORMAT(t.tanggal_transaksi, '%d/%m/%Y') as tgl_format 
          FROM transaksi t 
          WHERE t.no_transaksi = '$no_transaksi'";
$transaksi = $conn->query($query)->fetch_assoc();

if(!$transaksi) {
    echo "<div class='alert alert-danger'>Transaksi tidak ditemukan</div>";
    exit;
}

// Ambil detail transaksi
$detail_query = "SELECT dt.*, b.nama_barang 
                 FROM detail_transaksi dt 
                 JOIN barang b ON dt.id_barang = b.id_barang 
                 WHERE dt.id_transaksi = " . $transaksi['id_transaksi'];
$detail_result = $conn->query($detail_query);
?>

<div class="card">
    <div class="card-body">
        <div class="text-center mb-4">
            <h3>TOKO SEMBAKO</h3>
            <p>Jl. Raya Sembako No. 123<br>Telp: (021) 12345678</p>
            <hr>
        </div>
        
        <div class="row mb-3">
            <div class="col-6">
                <p><strong>No. Transaksi:</strong> <?php echo $transaksi['no_transaksi']; ?></p>
                <p><strong>Tanggal:</strong> <?php echo $transaksi['tgl_format']; ?></p>
            </div>
            <div class="col-6 text-end">
                <p><strong>Kasir:</strong> Admin</p>
            </div>
        </div>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $total = 0;
                while($detail = $detail_result->fetch_assoc()):
                    $subtotal = $detail['qty'] * $detail['harga'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $detail['nama_barang']; ?></td>
                    <td><?php echo $detail['qty']; ?></td>
                    <td>Rp <?php echo number_format($detail['harga'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total:</th>
                    <th>Rp <?php echo number_format($total, 0, ',', '.'); ?></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">Bayar:</th>
                    <th>Rp <?php echo number_format($transaksi['bayar'], 0, ',', '.'); ?></th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">Kembali:</th>
                    <th>Rp <?php echo number_format($transaksi['kembali'], 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
        
        <div class="text-center mt-4">
            <p>Terima kasih telah berbelanja di Toko Sembako</p>
            <p>Semoga hari Anda menyenangkan!</p>
            <hr>
            <button class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
            <a href="index.php?page=transaksi" class="btn btn-secondary">Transaksi Baru</a>
        </div>
    </div>
</div>