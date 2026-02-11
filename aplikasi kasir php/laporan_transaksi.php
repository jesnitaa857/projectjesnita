<?php
$conn = getDBConnection();

// Filter tanggal
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

$query = "SELECT t.*, COUNT(dt.id_detail) as jumlah_item, SUM(dt.subtotal) as total_subtotal
          FROM transaksi t
          LEFT JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
          WHERE DATE(t.tanggal_transaksi) BETWEEN '$tgl_awal' AND '$tgl_akhir'
          GROUP BY t.id_transaksi
          ORDER BY t.tanggal_transaksi DESC, t.created_at DESC";
$result = $conn->query($query);

// Hitung total transaksi dan pendapatan
$total_transaksi = 0;
$total_pendapatan = 0;
while($row = $result->fetch_assoc()) {
    $total_transaksi++;
    $total_pendapatan += $row['total_bayar'];
    $data[] = $row;
}
$result->data_seek(0); // Reset pointer
?>

<div class="card">
    <div class="card-header">
        <h5>Rekap Transaksi Penjualan</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="get" class="d-flex gap-2">
                    <input type="hidden" name="page" value="laporan_transaksi">
                    <div>
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="tgl_awal" class="form-control" value="<?php echo $tgl_awal; ?>">
                    </div>
                    <div>
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tgl_akhir" class="form-control" value="<?php echo $tgl_akhir; ?>">
                    </div>
                    <div class="align-self-end">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a href="index.php?page=laporan_transaksi" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-success" onclick="exportToExcel()">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </button>
                <button class="btn btn-info" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="laporanTable">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jumlah Item</th>
                        <th>Total Bayar</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['no_transaksi']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_transaksi'])); ?></td>
                        <td><?php echo $row['jumlah_item']; ?></td>
                        <td>Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['bayar'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['kembali'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="index.php?page=struk&no=<?php echo $row['no_transaksi']; ?>" 
                               class="btn btn-sm btn-info">
                                Lihat Struk
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="4" class="text-end">TOTAL:</th>
                        <th><?php echo $total_transaksi; ?> Transaksi</th>
                        <th>Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></th>
                        <th></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
function exportToExcel() {
    const table = document.getElementById('laporanTable');
    const wb = XLSX.utils.table_to_book(table, {sheet:"Rekap Transaksi"});
    XLSX.writeFile(wb, 'laporan_transaksi_<?php echo date('Y-m-d'); ?>.xlsx');
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>