<?php
include 'Auth.php';
include 'Config.php';
include 'Header.php';

// --- 1. PROSES TAMBAH DATA (CREATE) ---
if (isset($_POST['tambah'])) {
    $kode_dokter = mysqli_real_escape_string($conn, $_POST['kode_dokter']);
    $nama_dokter = mysqli_real_escape_string($conn, $_POST['nama_dokter']);
    $spesialis   = mysqli_real_escape_string($conn, $_POST['spesialis']);
    $tarif       = (int) $_POST['tarif'];

    mysqli_query($conn, "INSERT INTO dokter (kode_dokter, nama_dokter, spesialis, tarif) 
                         VALUES ('$kode_dokter', '$nama_dokter', '$spesialis', $tarif)");
    echo "<script>alert('Data dokter berhasil ditambahkan'); window.location='dokter.php';</script>";
    exit;
}

// --- 2. PROSES UBAH DATA (UPDATE) ---
if (isset($_POST['ubah'])) {
    $kode_lama   = mysqli_real_escape_string($conn, $_POST['kode_lama']);
    $nama_dokter = mysqli_real_escape_string($conn, $_POST['nama_dokter']);
    $spesialis   = mysqli_real_escape_string($conn, $_POST['spesialis']);
    $tarif       = (int) $_POST['tarif'];

    mysqli_query($conn, "UPDATE dokter 
                         SET nama_dokter='$nama_dokter', spesialis='$spesialis', tarif=$tarif 
                         WHERE kode_dokter='$kode_lama'");
    echo "<script>alert('Data dokter berhasil diubah'); window.location='dokter.php';</script>";
    exit;
}

// --- 3. PROSES HAPUS DATA (DELETE) ---
if (isset($_GET['hapus'])) {
    $kode_hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM dokter WHERE kode_dokter='$kode_hapus'");
    echo "<script>alert('Data dokter berhasil dihapus'); window.location='dokter.php';</script>";
    exit;
}

// --- 4. AMBIL DATA UNTUK FORM EDIT (jika tombol Edit diklik) ---
$edit_data = null;
if (isset($_GET['edit'])) {
    $kode_edit = mysqli_real_escape_string($conn, $_GET['edit']);
    $q_edit    = mysqli_query($conn, "SELECT * FROM dokter WHERE kode_dokter='$kode_edit'");
    $edit_data = mysqli_fetch_assoc($q_edit);
}

// Ambil semua data dokter (READ)
$query = mysqli_query($conn, "SELECT * FROM dokter");
?>

<div class="container mt-4">
    <h3>Data Dokter</h3>

    <!-- Form Tambah / Edit -->
    <div class="card mb-4 mt-3">
        <div class="card-header">
            <?= $edit_data ? 'Edit Data Dokter' : 'Tambah Data Dokter'; ?>
        </div>
        <div class="card-body">
            <form method="POST" action="dokter.php">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="kode_lama" value="<?= htmlspecialchars($edit_data['kode_dokter']); ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Kode Dokter</label>
                        <input type="text" name="kode_dokter" class="form-control" 
                               value="<?= $edit_data ? htmlspecialchars($edit_data['kode_dokter']) : ''; ?>" 
                               <?= $edit_data ? 'readonly' : 'required'; ?> placeholder="Dr-003">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nama Dokter</label>
                        <input type="text" name="nama_dokter" class="form-control" 
                               value="<?= $edit_data ? htmlspecialchars($edit_data['nama_dokter']) : ''; ?>" 
                               required placeholder="dr. Nama Dokter">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Spesialis</label>
                        <input type="text" name="spesialis" class="form-control" 
                               value="<?= $edit_data ? htmlspecialchars($edit_data['spesialis']) : ''; ?>" 
                               required placeholder="Umum / Anak">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tarif</label>
                        <input type="number" name="tarif" class="form-control" 
                               value="<?= $edit_data ? htmlspecialchars($edit_data['tarif']) : ''; ?>" 
                               required placeholder="50000">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($edit_data): ?>
                        <button type="submit" name="ubah" class="btn btn-warning">Simpan Perubahan</button>
                        <a href="dokter.php" class="btn btn-secondary">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah Dokter</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Dokter -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialis</th>
                <th>Tarif</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($query)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['kode_dokter']); ?></td>
                    <td><?= htmlspecialchars($row['nama_dokter']); ?></td>
                    <td><?= htmlspecialchars($row['spesialis']); ?></td>
                    <td>Rp <?= number_format($row['tarif'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="dokter.php?edit=<?= urlencode($row['kode_dokter']); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="dokter.php?hapus=<?= urlencode($row['kode_dokter']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'Footer.php'; ?>