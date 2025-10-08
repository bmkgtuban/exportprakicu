<?php
// script/prakicu-print-tanggal.php

// ✅ tentukan adm2
if (!isset($adm2)) {
  $adm2 = $_GET['adm2'] ?? "35.23"; // fallback default
}

// ✅ pastikan $_GET terisi untuk api_cuaca.php
$_GET['adm2'] = $adm2;

require_once __DIR__ . "/api_cuaca.php";
$data = get_cuaca($adm2, $API_KEY);

if (!$data || !empty($data['error']) || empty($data['data'][0]['cuaca'])) {
  echo "Data tidak ditemukan";
  return;
}

// flatten array cuaca (kadang nested array)
$cuaca = $data['data'][0]['cuaca'];
if (isset($cuaca[0]) && is_array($cuaca[0])) {
  $cuaca = array_merge(...$cuaca);
}
if (empty($cuaca[0]['utc_datetime'])) {
  echo "Format data tidak valid";
  return;
}

// tentukan hari ke-2 berdasarkan utc_datetime pertama
$firstUtc = new DateTime($cuaca[0]['utc_datetime'], new DateTimeZone("UTC"));
$day2 = clone $firstUtc;
$day2->modify('+1 day');
$day2_str = $day2->format("Y-m-d");

// ambil semua data yang termasuk hari ke-2
$day2data = array_values(array_filter($cuaca, function($it) use ($day2_str) {
  return strpos($it['utc_datetime'], $day2_str) === 0;
}));

if (empty($day2data[0]['local_datetime'])) {
  echo "Data hari kedua tidak ditemukan";
  return;
}

// ambil tanggal lokal hari ke-2
$local2 = new DateTime($day2data[0]['local_datetime'], new DateTimeZone("Asia/Jakarta"));

// format manual Indonesia
// format manual Indonesia
$hari = [
  "Sunday" => "MINGGU",
  "Monday" => "SENIN",
  "Tuesday" => "SELASA",
  "Wednesday" => "RABU",
  "Thursday" => "KAMIS",
  "Friday" => "JUMAT",
  "Saturday" => "SABTU"
];

$bulan = [
  1=>"JANUARI",2=>"FEBRUARI",3=>"MARET",4=>"APRIL",
  5=>"MEI",6=>"JUNI",7=>"JULI",8=>"AGUSTUS",
  9=>"SEPTEMBER",10=>"OKTOBER",11=>"NOVEMBER",12=>"DESEMBER"
];

$tgl = (int)$local2->format("j");
$bln = $bulan[(int)$local2->format("n")];
$thn = $local2->format("Y");
$hr  = $hari[$local2->format("l")]; // ambil nama hari Inggris lalu mapping ke Indonesia


// ✅ tampilkan tanggal hari kedua
echo "{$hr}, {$tgl} {$bln} {$thn}";
