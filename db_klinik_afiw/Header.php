<?php
$page = basename($_SERVER['PHP_SELF']);
$klinik = getIdentitasKlinik($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($klinik['nama_klinik']) ?> - Sistem Pembayaran</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
  body { overflow-x: hidden; }
  .sidebar { width: 260px; flex-shrink: 0; }
  @media (min-width: 992px) { .sidebar { min-height: 100vh; } }
  .sidebar .nav-link { color: rgba(255,255,255,.85); }
  .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
  .sidebar .nav-link.active { background: #fff; color: #0d6efd; font-weight: 600; }
  .main-content { flex-grow: 1; min-width: 0; }
</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary d-lg-none">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php"><?= htmlspecialchars($klinik['nama_klinik']) ?></a>
    <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu"><i class="bi bi-list fs-5"></i></button>
  </div>
</nav>
<div class="d-flex">
  <div class="offcanvas-lg offcanvas-start bg-primary text-white sidebar" tabindex="-1" id="sidebarMenu">
    <div class="d-flex flex-column p-3 w-100 h-100">
      <div class="d-flex justify-content-between align-items-center pb-3 border-bottom">
        <span class="fw-bold fs-5"><i class="bi bi-hospital me-2"></i><?= htmlspecialchars($klinik['nama_klinik']) ?></span>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"></button>
      </div>
      <ul class="nav nav-pills flex-column mt-3">
        <li class="nav-item">
          <a href="index.php" class="nav-link <?= $page == 'index.php' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item mt-3 px-2 small text-uppercase text-white-50">Data Master</li>
        <li class="nav-item">
          <a href="pasien.php" class="nav-link <?= $page == 'pasien.php' ? 'active' : '' ?>"><i class="bi bi-people me-2"></i>Data Pasien</a>
        </li>
        <li class="nav-item">
          <a href="dokter.php" class="nav-link <?= $page == 'dokter.php' ? 'active' : '' ?>"><i class="bi bi-person-badge me-2"></i>Data Dokter</a>
        </li>
        <li class="nav-item">
          <a href="obat.php" class="nav-link <?= $page == 'obat.php' ? 'active' : '' ?>"><i class="bi bi-capsule me-2"></i>Data Obat</a>
        </li>
        <li class="nav-item">
          <a href="identitas.php" class="nav-link <?= $page == 'identitas.php' ? 'active' : '' ?>"><i class="bi bi-building me-2"></i>Identitas Klinik</a>
        </li>
      </ul>
      <div class="pt-3 mt-3 border-top">
        <div class="fw-semibold small"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? $_SESSION['username']) ?></div>
        <span class="badge bg-light text-primary text-uppercase"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm w-100 mt-2" onclick="return confirm('Keluar dari sistem?')"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
      </div>
    </div>
  </div>
  <main class="main-content d-flex flex-column min-vh-100">
    <div class="container-fluid p-4 flex-grow-1">