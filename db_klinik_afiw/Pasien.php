<?php
require 'config.php';
require 'auth.php';
$error = '';
$daftarJk = ['Laki-laki', 'Perempuan'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $stmt = $conn->prepare("DELETE FROM pasien WHERE no_pasien = ?");
            $stmt->bind_param("s", $_POST['hapus']);
        } else {
            $nama      = trim($_POST['nama_pasien']);
            $jk        = $_POST['jenis_kelamin'];
            $pekerjaan = trim($_POST['pekerjaan']);
            $alamat    = trim($_POST['alamat']);
            $telp      = trim($_POST['telp']);

            if ($_POST['mode'] === 'edit') {
                $no = $_POST['no_pasien'];
                $stmt = $conn->prepare("UPDATE pasien SET nama_pasien=?, jenis_kelamin=?, pekerjaan=?, alamat=?, telp=? WHERE no_pasien=?");
                $stmt->bind_param("ssssss", $nama, $jk, $pekerjaan, $alamat, $telp, $no);
            } else {
                $no = generateKodeMaster($conn, 'pasien', 'no_pasien', 'Ps-');
                $stmt = $conn->prepare("INSERT INTO pasien (no_pasien, nama_pasien, jenis_kelamin, pekerjaan, alamat, telp) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $no, $nama, $jk, $pekerjaan, $alamat, $telp);
            }
        }
        $stmt->execute();
        header("Location: pasien.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = isset($_POST['hapus'])
            ? "Pasien tidak dapat dihapus karena sudah memiliki riwayat kwitansi."
            : "Gagal menyimpan data: " . $e->getMessage();
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM pasien WHERE no_pasien = ?");
    $stmt->bind_param("s", $_GET['edit']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$stmt = $conn->prepare("SELECT * FROM pasien WHERE nama_pasien LIKE ? ORDER BY no_pasien ASC");
$stmt->bind_param("s", $like);
$stmt->execute();
$list = $stmt->get_result();

$noForm = $edit['no_pasien'] ?? generateKodeMaster($conn, 'pasien', 'no_pasien', 'Ps-');
require 'header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
  <div class="card-header bg-white fw-bold"><?= $edit ? 'Edit' : 'Tambah' ?> Data Pasien</div>
  <div class="card-body">
    <form method="POST" action="pasien.php">
      <input type="hidden" name="mode" value="<?= $edit ? 'edit' : 'tambah' ?>">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">No Pasien (Otomatis)</label>
          <input type="text" name="no_pasien" class="form-control bg-light fw-bold" readonly value="<?= htmlspecialchars($noForm) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Nama Pasien</label>
          <input type="text" name="nama_pasien" class="form-control" required value="<?= htmlspecialchars($edit['nama_pasien'] ?? '') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select" required>
            <option value="">-- Pilih --</option>
            <?php foreach ($daftarJk as $j): ?>
              <option <?= ($edit['jenis_kelamin'] ?? '') === $j ? 'selected' : '' ?>><?= $j ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Pekerjaan</label>
          <input type="text" name="pekerjaan" class="form-control" required value="<?= htmlspecialchars($edit['pekerjaan'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">No. Telepon</label>
          <input type="text" name="telp" class="form-control" required value="<?= htmlspecialchars($edit['telp'] ?? '') ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($edit['alamat'] ?? '') ?></textarea>
        </div>
      </div>
      <button type="submit" class="btn btn-primary mt-3">Simpan</button>
      <?php if ($edit): ?><a href="pasien.php" class="btn btn-secondary mt-3">Batal</a><?php endif; ?>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <span class="fw-bold">Daftar Pasien</span>
    <form method="GET" class="d-flex gap-2">
      <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari nama pasien..." value="<?= htmlspecialchars($cari) ?>">
      <button class="btn btn-sm btn-outline-primary">Cari</button>
      <a href="pasien.php" class="btn btn-sm btn-outline-secondary">Reset</a>
    </form>
  </div>
  <div class="card-body table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light">
        <tr><th>No Pasien</th><th>Nama</th><th>Jenis Kelamin</th><th>Pekerjaan</th><th>Alamat</th><th>Telp</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php while ($row = $list->fetch_assoc()): ?>
        <tr>
          <?php foreach (['no_pasien','nama_pasien','jenis_kelamin','pekerjaan','alamat','telp'] as $k): ?>
            <td><?= htmlspecialchars($row[$k]) ?></td>
          <?php endforeach; ?>
          <td class="text-nowrap">
            <a href="pasien.php?edit=<?= urlencode($row['no_pasien']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="pasien.php" class="d-inline" onsubmit="return confirm('Hapus pasien ini?')">
              <button name="hapus" value="<?= htmlspecialchars($row['no_pasien']) ?>" class="btn btn-sm btn-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
      <?php if ($list->num_rows === 0): ?>
        <tr><td colspan="7" class="text-center text-muted">Data pasien tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require 'footer.php'; ?>