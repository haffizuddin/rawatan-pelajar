<?php
session_start();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Collect and trim input
$nama = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_bilik = trim($_POST['no_bilik'] ?? '');
$jenis_sakit = trim($_POST['jenis_sakit'] ?? '');
$jenis_sakit_lain = trim($_POST['jenis_sakit_lain'] ?? '');
$pegawai_mengurus = trim($_POST['pegawai_mengurus'] ?? '');
$jawatan = trim($_POST['jawatan'] ?? '');

// Store old input for repopulation on error
$_SESSION['old'] = [
    'nama' => $nama,
    'no_matrik' => $no_matrik,
    'no_bilik' => $no_bilik,
    'jenis_sakit' => $jenis_sakit,
    'jenis_sakit_lain' => $jenis_sakit_lain,
    'pegawai_mengurus' => $pegawai_mengurus,
    'jawatan' => $jawatan,
];

// Validation
$valid_jenis = ['Demam', 'Sakit Kepala', 'Sakit Perut', 'Selsema/Batuk', 'Kecederaan Ringan', 'Lain-lain'];

if ($nama === '' || $no_matrik === '' || $no_bilik === '' || $jenis_sakit === '' || $pegawai_mengurus === '' || $jawatan === '') {
    $_SESSION['error'] = 'Sila lengkapkan semua medan yang diperlukan.';
    header('Location: index.php');
    exit;
}

if (!in_array($jenis_sakit, $valid_jenis)) {
    $_SESSION['error'] = 'Jenis sakit tidak sah.';
    header('Location: index.php');
    exit;
}

if ($jenis_sakit === 'Lain-lain') {
    if ($jenis_sakit_lain === '') {
        $_SESSION['error'] = 'Sila nyatakan jenis sakit anda.';
        header('Location: index.php');
        exit;
    }
    $jenis_sakit = 'Lain-lain: ' . $jenis_sakit_lain;
}

// Prepare data file path
$dataDir = __DIR__ . '/data';
$dataFile = $dataDir . '/rawatan.json';

// Create data directory if it doesn't exist
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

// Read existing data
$data = [];
if (file_exists($dataFile)) {
    $content = file_get_contents($dataFile);
    $data = json_decode($content, true) ?? [];
}

// Create new record
$record = [
    'id' => uniqid('rw_', true),
    'nama' => $nama,
    'no_matrik' => $no_matrik,
    'no_bilik' => $no_bilik,
    'jenis_sakit' => $jenis_sakit,
    'pegawai_mengurus' => $pegawai_mengurus,
    'jawatan' => $jawatan,
    'tarikh' => date('Y-m-d H:i:s'),
];

// Append and save
$data[] = $record;
file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Clear old input and set success message
unset($_SESSION['old']);
$_SESSION['success'] = 'Rekod rawatan berjaya disimpan! Terima kasih.';

header('Location: index.php');
exit;
