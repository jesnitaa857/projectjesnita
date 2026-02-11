<?php
$conn = getDBConnection();

// Filter berdasarkan stok minimum
$min_stok = isset($_GET['min_stok']) ? intval($_GET['min_stok']) : 0;

$query = "SELECT * FROM barang WHERE stok >= $min_stok ORDER BY stok ASC";
$result = $conn->query($query);

// Hitung total stok dan nilai
$total_stok = 0;
$total_nilai = 0;
while($row = $result->fetch_assoc()) {
    $total_stok += $row['stok'];
    $total_nilai += $row['stok'] * $row['harga_beli'];
    $data[] = $row;
}
$result->data_seek(0); // Reset pointer
?>

<div class="card">
    <div class="card-header">
        <h5>Laporan Stok Barang</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="get" class="d-flex">
                    <input type="hidden" name="page" value="laporan_stok">
                    <div class="input-group">
                        <input type="number" name="min_stok" class="form-control" 
                               placeholder="Stok minimum" value="<?php echo $min_stok; ?>">
                        <button class="btn btn-primary" type="submit">Filter</button>
                        <a href="index.php?page=laporan_stok" class="btn btn-secondary">Reset</a>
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
                        <th>Nama Barang</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Nilai Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = $result->fetch_assoc()):
                        $nilai_stok = $row['stok'] * $row['harga_beli'];
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td><?php echo $row['satuan']; ?></td>
                        <td>Rp <?php echo number_format($nilai_stok, 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="4" class="text-end">TOTAL:</th>
                        <th><?php echo $total_stok; ?></th>
                        <th></th>
                        <th>Rp <?php echo number_format($total_nilai, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
function exportToExcel() {
    const table = document.getElementById('laporanTable');
    const wb = XLSX.utils.table_to_book(table, {sheet:"Stok Barang"});
    XLSX.writeFile(wb, 'laporan_stok_<?php echo date('Y-m-d'); ?>.xlsx');
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>