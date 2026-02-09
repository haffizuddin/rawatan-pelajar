<?php
$pageTitle = 'Statistik Rawatan - Sistem Rawatan Pelajar';
require_once 'includes/header.php';

// Load data
$dataFile = __DIR__ . '/data/rawatan.json';
$data = [];
if (file_exists($dataFile)) {
    $data = json_decode(file_get_contents($dataFile), true) ?? [];
}

$today = date('Y-m-d');
$weekStart = date('Y-m-d', strtotime('monday this week'));

$totalAll = count($data);
$totalToday = 0;
$totalWeek = 0;

foreach ($data as $record) {
    $recordDate = substr($record['tarikh'], 0, 10);
    if ($recordDate === $today) {
        $totalToday++;
    }
    if ($recordDate >= $weekStart) {
        $totalWeek++;
    }
}

// Get latest 10 records (newest first)
$latestRecords = array_reverse($data);
$latestRecords = array_slice($latestRecords, 0, 10);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Statistik Rawatan</h3>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat card-today">
            <div class="card-body text-center">
                <div class="stat-icon text-primary mb-2"><i class="bi bi-calendar-day"></i></div>
                <h2 class="fw-bold text-primary mb-1"><?= $totalToday ?></h2>
                <p class="text-muted mb-0">Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat card-week">
            <div class="card-body text-center">
                <div class="stat-icon text-success mb-2"><i class="bi bi-calendar-week"></i></div>
                <h2 class="fw-bold text-success mb-1"><?= $totalWeek ?></h2>
                <p class="text-muted mb-0">Minggu Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm card-stat card-total">
            <div class="card-body text-center">
                <div class="stat-icon text-info mb-2"><i class="bi bi-clipboard2-data"></i></div>
                <h2 class="fw-bold text-info mb-1"><?= $totalAll ?></h2>
                <p class="text-muted mb-0">Keseluruhan</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Bilangan Mengikut Jenis Sakit</h5>
            </div>
            <div class="card-body">
                <canvas id="chartJenisSakit"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Trend Rawatan (7 Hari Terakhir)</h5>
            </div>
            <div class="card-body">
                <canvas id="chartTrend"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Records Table -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Rekod Terkini</h5>
        <input type="text" class="form-control form-control-sm w-auto" id="searchInput"
               placeholder="Cari rekod..." style="max-width: 250px;">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0" id="recordTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>No. Matrik</th>
                        <th>No. Bilik</th>
                        <th>Jenis Sakit</th>
                        <th>Pegawai Mengurus</th>
                        <th>Jawatan</th>
                        <th>Tarikh & Masa</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($latestRecords)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Tiada rekod ditemui.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($latestRecords as $i => $record): ?>
                            <tr data-id="<?= htmlspecialchars($record['id']) ?>">
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($record['nama']) ?></td>
                                <td><?= htmlspecialchars($record['no_matrik']) ?></td>
                                <td><?= htmlspecialchars($record['no_bilik']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($record['jenis_sakit']) ?></span></td>
                                <td><?= htmlspecialchars($record['pegawai_mengurus'] ?? '') ?></td>
                                <td><?= htmlspecialchars($record['jawatan'] ?? '') ?></td>
                                <td><small><?= htmlspecialchars($record['tarikh']) ?></small></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger btn-delete"
                                            data-id="<?= htmlspecialchars($record['id']) ?>"
                                            title="Padam rekod">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="assets/js/app.js"></script>

<?php require_once 'includes/footer.php'; ?>
