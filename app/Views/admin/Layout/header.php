<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>e-Sanksi Siswa</title>
  <link href="<?= base_url('templatemo-personal-style.css'); ?>" rel="stylesheet">

  <!--

TemplateMo 593 personal shape

https://templatemo.com/tm-593-personal-shape

-->
</head>

<body>
  <!-- Navigation -->
  <nav id="navbar">
    <div class="nav-container">
      <div class="logo">e-Sanksi Siswa</div>
      <ul class="nav-links">
        <li><a href="/admin">Beranda</a></li>
        <li><a href="/kriteria">Kriteria Penilaian</a></li>

        <!-- Dropdown Alternatif Sanksi -->
        <li class="dropdown">
          <a href="#portfolio">Alternatif Sanksi ▾</a>
          <ul class="dropdown-menu">
            <li><a href="/alternatif-tertib">Alternatif Tata Tertib</a></li>
            <li><a href="/alternatif-etika">Alternatif Etika</a></li>
            <li><a href="/alternatif-kriminal">Alternatif Tindakan Kriminal</a></li>
          </ul>
        </li>

        <li><a href="hasil-penilaian">Hasil Penilaian</a></li>
        <li><a href="<?= base_url('user/pelanggaran'); ?>">Input Pelanggaran</a></li>
      </ul>
      <div class="mobile-menu-toggle" id="mobileMenuToggle">
        <div class="hamburger"></div>
        <div class="hamburger"></div>
        <div class="hamburger"></div>
        <div class="hamburger"></div>
      </div>
    </div>
  </nav>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <ul class="mobile-nav-links">
      <li><a href="#home">Beranda</a></li>
      <li><a href="#about">Tentang Sekolah</a></li>
      <li><a href="#portfolio">Peraturan</a></li>
      <li><a href="#contact">Sanksi</a></li>
      <li><a href="#contact">Input Pelanggaran</a></li>
    </ul>
  </div>