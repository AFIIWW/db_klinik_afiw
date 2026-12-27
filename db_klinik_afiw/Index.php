<?php
require 'config.php';
require 'auth.php';

$kartu = [
    'Total Pasien'   => ['pasien', 'primary'],
    'Total Dokter'   => ['dokter', 'success'],
    'Jenis Obat'     => ['obat', 'warning'],
    'Total Kwitansi' => ['kwitansi', 'info'],
];
require 'header.php';
?>
<h4 class="fw-bold mb-3">Dashboard</h4>
<div class="row g-3">
<?php foreach ($kartu as $judul => [$tabel, $warna]): ?>
  <?php $total = $conn->query("SELECT COUNT(*) AS total FROM $tabel")->fetch_assoc()['total']; ?>
  <div class="col-sm-6 col-lg-3">
    <div class="card border-0 shadow-sm text-bg-<?= $warna ?>"><div class="card-body">
      <h6 class="mb-1"><?= $judul ?></h6>
      <h3 class="fw-bold mb-0"><?= $total ?></h3>
    </div></div>
  </div>
<?php endforeach; ?>
</div>
<?php require 'footer.php'; ?>