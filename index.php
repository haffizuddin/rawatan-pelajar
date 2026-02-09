<?php
$pageTitle = 'Borang Rawatan - Sistem Rawatan Pelajar';
require_once 'includes/header.php';

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
$old = $_SESSION['old'] ?? [];
unset($_SESSION['success'], $_SESSION['error'], $_SESSION['old']);
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-clipboard2-pulse me-2"></i>Borang Pendaftaran Rawatan</h4>
            </div>
            <div class="card-body p-4">
                <form action="proses.php" method="POST" id="borangRawatan">
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Penuh <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama"
                               value="<?= htmlspecialchars($old['nama'] ?? '') ?>" required
                               placeholder="Masukkan nama penuh">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_matrik" class="form-label fw-semibold">No. Matrik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_matrik" name="no_matrik"
                                   value="<?= htmlspecialchars($old['no_matrik'] ?? '') ?>" required
                                   placeholder="Contoh: A12345">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="no_bilik" class="form-label fw-semibold">No. Bilik <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_bilik" name="no_bilik"
                                   value="<?= htmlspecialchars($old['no_bilik'] ?? '') ?>" required
                                   placeholder="Contoh: B-301">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_sakit" class="form-label fw-semibold">Jenis Sakit <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_sakit" name="jenis_sakit" required>
                            <option value="">-- Pilih Jenis Sakit --</option>
                            <option value="Demam" <?= ($old['jenis_sakit'] ?? '') === 'Demam' ? 'selected' : '' ?>>Demam</option>
                            <option value="Sakit Kepala" <?= ($old['jenis_sakit'] ?? '') === 'Sakit Kepala' ? 'selected' : '' ?>>Sakit Kepala</option>
                            <option value="Sakit Perut" <?= ($old['jenis_sakit'] ?? '') === 'Sakit Perut' ? 'selected' : '' ?>>Sakit Perut</option>
                            <option value="Selsema/Batuk" <?= ($old['jenis_sakit'] ?? '') === 'Selsema/Batuk' ? 'selected' : '' ?>>Selsema/Batuk</option>
                            <option value="Kecederaan Ringan" <?= ($old['jenis_sakit'] ?? '') === 'Kecederaan Ringan' ? 'selected' : '' ?>>Kecederaan Ringan</option>
                            <option value="Lain-lain" <?= ($old['jenis_sakit'] ?? '') === 'Lain-lain' ? 'selected' : '' ?>>Lain-lain</option>
                        </select>
                    </div>

                    <div class="mb-3 d-none" id="lainLainGroup">
                        <label for="jenis_sakit_lain" class="form-label fw-semibold">Nyatakan Jenis Sakit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="jenis_sakit_lain" name="jenis_sakit_lain"
                               value="<?= htmlspecialchars($old['jenis_sakit_lain'] ?? '') ?>"
                               placeholder="Sila nyatakan jenis sakit anda">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pegawai_mengurus" class="form-label fw-semibold">Pegawai Mengurus <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pegawai_mengurus" name="pegawai_mengurus"
                                   value="<?= htmlspecialchars($old['pegawai_mengurus'] ?? '') ?>" required
                                   placeholder="Nama pegawai yang mengurus">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jawatan" class="form-label fw-semibold">Jawatan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jawatan" name="jawatan"
                                   value="<?= htmlspecialchars($old['jawatan'] ?? '') ?>" required
                                   placeholder="Jawatan pegawai">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>Hantar Borang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const jenisSakit = document.getElementById('jenis_sakit');
    const lainLainGroup = document.getElementById('lainLainGroup');
    const jenisSakitLain = document.getElementById('jenis_sakit_lain');

    function toggleLainLain() {
        if (jenisSakit.value === 'Lain-lain') {
            lainLainGroup.classList.remove('d-none');
            jenisSakitLain.required = true;
        } else {
            lainLainGroup.classList.add('d-none');
            jenisSakitLain.required = false;
            jenisSakitLain.value = '';
        }
    }

    jenisSakit.addEventListener('change', toggleLainLain);
    toggleLainLain();
});
</script>

<?php require_once 'includes/footer.php'; ?>
