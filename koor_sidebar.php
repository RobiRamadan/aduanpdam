<?php
$koorAktif = $koorAktif ?? 'stats';
$koorSubAktif = $koorSubAktif ?? '';
?>
<aside class="dashboard-sidebar">
  <div class="sidebar-topbar">
    <a class="sidebar-brand" href="koor_dashboard.php" aria-label="Beranda Koordinator">
      <img src="Images/Logo-PDAM-Tirta-Musi.png" alt="Logo Tirta Musi">
      <span>Pengaduan Layanan Air Bersih</span>
    </a>
    <button class="sidebar-toggle btn btn-outline-light" type="button" data-bs-toggle="collapse" data-bs-target="#koordinatorSidebarNav" aria-expanded="false" aria-controls="koordinatorSidebarNav" aria-label="Buka menu navigasi">
      <i class="bi bi-list" aria-hidden="true"></i><span>Menu</span>
    </button>
  </div>
  <nav id="koordinatorSidebarNav" class="sidebar-nav collapse" aria-label="Navigasi Koordinator">
    <a class="sidebar-link <?= $koorAktif === 'stats' ? 'active' : '' ?>" href="koor_dashboard.php"><i class="bi bi-bar-chart-line-fill" aria-hidden="true"></i> Statistik</a>
    <a class="sidebar-link <?= $koorAktif === 'penugasan' ? 'active' : '' ?>" href="koor_penugasan.php"><i class="bi bi-clipboard-check-fill" aria-hidden="true"></i> Aduan &amp; Penugasan</a>
    <details class="sidebar-dropdown" <?= $koorAktif === 'master' ? 'open' : '' ?>>
      <summary class="sidebar-link <?= $koorAktif === 'master' ? 'active' : '' ?>"><i class="bi bi-database-fill-gear" aria-hidden="true"></i> Data Master</summary>
      <div class="sidebar-subnav">
        <a class="sidebar-link sidebar-sublink <?= $koorSubAktif === 'kategori' ? 'active' : '' ?>" href="koor_master_kategori.php"><i class="bi bi-tags-fill" aria-hidden="true"></i> Kategori</a>
        <a class="sidebar-link sidebar-sublink <?= $koorSubAktif === 'wilayah' ? 'active' : '' ?>" href="koor_master_wilayah.php"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Wilayah</a>
        <a class="sidebar-link sidebar-sublink <?= $koorSubAktif === 'petugas' ? 'active' : '' ?>" href="koor_master_petugas.php"><i class="bi bi-people-fill" aria-hidden="true"></i> Petugas</a>
      </div>
    </details>
    <a class="sidebar-link" href="#logoutConfirmation" data-bs-toggle="modal" data-bs-target="#logoutConfirmation" aria-controls="logoutConfirmation"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar</a>
  </nav>
</aside>
<div class="modal fade" id="logoutConfirmation" tabindex="-1" aria-labelledby="logoutConfirmationLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="logoutConfirmationLabel">Konfirmasi Keluar</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">Apakah Anda yakin ingin keluar dari akun?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <a href="logout.php" class="btn btn-danger">Ya, Keluar</a>
      </div>
    </div>
  </div>
</div>
