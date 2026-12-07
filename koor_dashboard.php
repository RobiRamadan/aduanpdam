<?php
require_once __DIR__ . '/backend.php';
require_once __DIR__ . '/tampilan.php';
require_login('koordinator');

$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
if (!valid_tanggal($dari)) $dari = date('Y-m-01');
if (!valid_tanggal($sampai)) $sampai = date('Y-m-d');
if ($dari > $sampai) [$dari, $sampai] = [$sampai, $dari];

$kpi = laporan_kpi($dari, $sampai);
$rekapKategori = rekap_master('kategori', $dari, $sampai);
$rekapStatus = rekap_status($dari, $sampai);
$rekapWilayah = rekap_master('wilayah', $dari, $sampai);
$chartKategoriLabel = array_column($rekapKategori, 'nama');
$chartKategoriJumlah = array_map('intval', array_column($rekapKategori, 'jumlah'));
$chartStatusLabel = array_keys($rekapStatus);
$chartStatusJumlah = array_values($rekapStatus);
$flagJson = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;

$judulHalaman = 'Statistik Koordinator';
$tanpaNavbar = true;
$bodyClass = 'dashboard-layout';
require __DIR__ . '/header.php';
?>
<div class="dashboard-shell">
  <?php $koorAktif = 'stats'; require __DIR__ . '/koor_sidebar.php'; ?>
  <div class="dashboard-content">
    <header class="dashboard-page-header">
      <h1 class="h2 mb-1">Ringkasan Statistik Aduan</h1>
      <p class="mb-0">Pantau kinerja layanan air bersih berdasarkan periode yang dipilih.</p>
    </header>
    <main class="dashboard-main">
      <?php tampilkan_flash(); ?>
      <form method="get" action="koor_dashboard.php" class="row g-3 align-items-end mb-4">
        <div class="col-md-4">
          <label for="dari" class="form-label small">Dari Tanggal</label>
          <input type="date" class="form-control" id="dari" name="dari" value="<?= e($dari) ?>">
        </div>
        <div class="col-md-4">
          <label for="sampai" class="form-label small">Sampai Tanggal</label>
          <input type="date" class="form-control" id="sampai" name="sampai" value="<?= e($sampai) ?>">
        </div>
        <div class="col-md-4 d-grid">
          <button type="submit" class="btn btn-tirta">Tampilkan Statistik</button>
        </div>
      </form>
      <p class="small text-muted-tirta mb-4">Periode <?= e(date('d M Y', strtotime($dari))) ?> sampai <?= e(date('d M Y', strtotime($sampai))) ?>.</p>

      <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="kpi-card dashboard-stat-card">
          <div class="label-small mb-2">Total Aduan</div><div class="kpi-number"><?= $kpi['total'] ?></div>
        </div></div>
        <div class="col-md-4"><div class="kpi-card dashboard-stat-card">
          <div class="label-small mb-2">Aduan Selesai</div><div class="kpi-number"><?= $kpi['selesai'] ?></div>
        </div></div>
        <div class="col-md-4"><div class="kpi-card dashboard-stat-card">
          <div class="label-small mb-2">Rata-rata Durasi Penyelesaian</div>
          <div class="kpi-number"><?= e(format_durasi($kpi['rata_durasi'])) ?></div>
          <div class="small text-muted-tirta mt-2">Dihitung dari aduan selesai</div>
        </div></div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-6"><div class="chart-box dashboard-chart-box">
          <h2 class="h6 fw-bold mb-3">Aduan per Kategori</h2>
          <div class="dashboard-chart-canvas"><canvas id="chartKategori"></canvas></div>
        </div></div>
        <div class="col-lg-6"><div class="chart-box dashboard-chart-box">
          <h2 class="h6 fw-bold mb-3">Komposisi Status Aduan</h2>
          <div class="dashboard-chart-canvas"><canvas id="chartStatus"></canvas></div>
        </div></div>
      </div>

      <div class="row g-3">
        <div class="col-lg-4"><div class="rekap-box dashboard-stat-card">
          <h2 class="h6 fw-bold mb-3">Kategori</h2>
          <?php foreach ($rekapKategori as $r): ?>
            <div class="rekap-row"><span><?= e($r['nama']) ?></span><span class="fw-semibold"><?= (int) $r['jumlah'] ?></span></div>
          <?php endforeach; ?>
        </div></div>
        <div class="col-lg-4"><div class="rekap-box dashboard-stat-card">
          <h2 class="h6 fw-bold mb-3">Status Aduan</h2>
          <?php foreach ($rekapStatus as $status => $jumlah): ?>
            <div class="rekap-row"><span><?= e($status) ?></span><span class="fw-semibold"><?= $jumlah ?></span></div>
          <?php endforeach; ?>
        </div></div>
        <div class="col-lg-4"><div class="rekap-box dashboard-stat-card">
          <h2 class="h6 fw-bold mb-3">Wilayah</h2>
          <?php foreach ($rekapWilayah as $r): ?>
            <div class="rekap-row"><span><?= e($r['nama']) ?></span><span class="fw-semibold"><?= (int) $r['jumlah'] ?></span></div>
          <?php endforeach; ?>
        </div></div>
      </div>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  const chartKategori = new Chart(document.getElementById('chartKategori'), {
    type: 'bar',
    data: {
      labels: <?= json_encode($chartKategoriLabel, $flagJson) ?>,
      datasets: [{ label: 'Jumlah Aduan', data: <?= json_encode($chartKategoriJumlah, $flagJson) ?>,
        backgroundColor: '#066cc9', borderRadius: 6, maxBarThickness: 48 }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });
  new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($chartStatusLabel, $flagJson) ?>,
      datasets: [{ data: <?= json_encode($chartStatusJumlah, $flagJson) ?>,
        backgroundColor: ['#ffd91f', '#066cc9', '#2e9e5b', '#dc3545'], borderWidth: 0 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
  });
</script>
<?php require __DIR__ . '/footer.php'; ?>
