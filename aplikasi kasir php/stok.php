<?php
$conn = getDBConnection();

// Proses tambah barang
if(isset($_POST['tambah_barang'])) {
    $nama = $conn->real_escape_string($_POST['nama_barang']);
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];
    $satuan = $conn->real_escape_string($_POST['satuan']);
    
    $query = "INSERT INTO barang (nama_barang, harga_jual, harga_beli, stok, satuan) 
              VALUES ('$nama', $harga_jual, $harga_beli, $stok, '$satuan')";
    
    if($conn->query($query)) {
        echo "<script>alert('Barang berhasil ditambahkan'); window.location.href='index.php?page=stok';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menambah barang</div>";
    }
}

// Proses edit barang
if(isset($_POST['edit_barang'])) {
    $id = $_POST['id_barang'];
    $nama = $conn->real_escape_string($_POST['nama_barang']);
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];
    $satuan = $conn->real_escape_string($_POST['satuan']);
    
    $query = "UPDATE barang SET 
              nama_barang='$nama', 
              harga_jual=$harga_jual, 
              harga_beli=$harga_beli, 
              stok=$stok, 
              satuan='$satuan' 
              WHERE id_barang=$id";
    
    if($conn->query($query)) {
        echo "<script>alert('Barang berhasil diupdate'); window.location.href='index.php?page=stok';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal mengupdate barang</div>";
    }
}

// Proses hapus barang
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM barang WHERE id_barang=$id";
    
    if($conn->query($query)) {
        echo "<script>alert('Barang berhasil dihapus'); window.location.href='index.php?page=stok';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal menghapus barang</div>";
    }
}

// Ambil data barang
$result = $conn->query("SELECT * FROM barang ORDER BY nama_barang ASC");
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Data Stok Barang</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
            <i class="bi bi-plus-circle"></i> Tambah Barang
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Jual</th>
                        <th>Harga Beli</th>
                        <th>Stok</th>
                        <th>Satuan</th>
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
                        <td><?php echo $row['nama_barang']; ?></td>
                        <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                        <td><?php echo $row['stok']; ?></td>
                        <td><?php echo $row['satuan']; ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" 
                                    data-bs-target="#modalEditBarang<?php echo $row['id_barang']; ?>">
                                Edit
                            </button>
                            <a href="index.php?page=stok&hapus=<?php echo $row['id_barang']; ?>" 
                               class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    
                    <!-- Modal Edit Barang -->
                    <div class="modal fade" id="modalEditBarang<?php echo $row['id_barang']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Barang</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="post">
                                    <div class="modal-body">
                                        <input type="hidden" name="id_barang" value="<?php echo $row['id_barang']; ?>">
                                        <div class="mb-3">
                                            <label>Nama Barang</label>
                                            <input type="text" name="nama_barang" class="form-control" 
                                                   value="<?php echo $row['nama_barang']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Harga Jual</label>
                                            <input type="number" name="harga_jual" class="form-control" 
                                                   value="<?php echo $row['harga_jual']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Harga Beli</label>
                                            <input type="number" name="harga_beli" class="form-control" 
                                                   value="<?php echo $row['harga_beli']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Stok</label>
                                            <input type="number" name="stok" class="form-control" 
                                                   value="<?php echo $row['stok']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Satuan</label>
                                            <input type="text" name="satuan" class="form-control" 
                                                   value="<?php echo $row['satuan']; ?>" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="edit_barang" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_barang" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>