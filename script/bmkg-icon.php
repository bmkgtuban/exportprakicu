<?php
function localBmkgIcon($url) {
    // Pastikan folder ada
    $localDir = __DIR__ . "/../image/icon/";
    if (!is_dir($localDir)) {
        mkdir($localDir, 0777, true);
    }

    // Ambil nama file dari URL
    $filename = basename(parse_url($url, PHP_URL_PATH));
    $localPath = $localDir . $filename;
    $localUrl = "image/icon/" . $filename;

    // Kalau belum ada, download
    if (!file_exists($localPath)) {
        $img = @file_get_contents($url);
        if ($img !== false) {
            file_put_contents($localPath, $img);
        } else {
            // fallback kalau gagal download
            return $url;
        }
    }

    return $localUrl;
}
