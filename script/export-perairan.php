<?php
// URL API BMKG
$url = "https://peta-maritim.bmkg.go.id/public_api/perairan/I.06_Perairan%20Tuban%20-%20Lamongan.json";

// Ambil isi JSON
$json = file_get_contents($url);
if ($json === false) {
    die("Gagal mengambil data dari API");
}

// Decode ke array PHP
$data = json_decode($json, true);

// Pastikan format data sesuai
if (!isset($data['name']) || !isset($data['data'][1])) {
    die("Format data tidak sesuai atau data tidak cukup");
}

$nama = $data['name'];

// Ambil data terakhir (buang index 0 dulu)
$forecasts = array_slice($data['data'], 1);
$last = end($forecasts);

// Ambil gelombang & warning
$gelombang = $last['wave_desc'] ?? '-';
$warning   = ($last['warning_desc'] && $last['warning_desc'] !== "NIL") ? $last['warning_desc'] : '';
?>

<!-- Output HTML 
<div class="perairan-text">
  <b>Informasi <?= htmlspecialchars($nama) ?></b>
  Gelombang: <?= htmlspecialchars($gelombang) ?>
  <?php if ($warning): ?><br>
  Warning: <?= htmlspecialchars($warning) ?>
  <?php endif; ?>
</div>-->

<!-- Output HTML </div>-->
<div class="perairan-text">
    <b>Informasi Tinggi Gelombang:</b> <?= htmlspecialchars($gelombang) ?><br>
    <?php if ($warning): ?>
        <b>Warning:</b> <?= htmlspecialchars($warning) ?>
    <?php endif; ?>
</div>

