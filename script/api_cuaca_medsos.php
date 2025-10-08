<?php
/**
 * api_cuaca.php
 * Bisa dipakai langsung (standalone API) atau lewat include (fungsi).
 * Fitur: cache lokal, bandingkan dengan server, hapus cache lama >3 hari.
 */

// === CONFIG API KEY ===
$API_KEY = '&gK+$euMQD+a,W.';  // ganti dengan key asli kamu
$CACHE_DIR = __DIR__ . "/cache";
if (!is_dir($CACHE_DIR)) {
    mkdir($CACHE_DIR, 0777, true);
}

/**
 * Ambil prakiraan cuaca (dengan cache).
 */
function get_cuaca($adm2, $apiKey) {
    global $CACHE_DIR;

    $cacheFile = "$CACHE_DIR/cuaca-$adm2.json";
    $logFile   = "$CACHE_DIR/cleanup.log";

    // --- bersihkan cache lama (>3 hari) ---
    foreach (glob("$CACHE_DIR/*.json") as $f) {
        if (time() - filemtime($f) > 259200) { // 3 hari = 259200 detik
            if (@unlink($f)) {
                $logLine = date("Y-m-d H:i:s") . " Hapus cache lama: " . basename($f) . "\n";
                file_put_contents($logFile, $logLine, FILE_APPEND);
            }
        }
    }

    // --- kalau ada cache ---
    if (file_exists($cacheFile)) {
        $cachedData = json_decode(file_get_contents($cacheFile), true);

        // cek apakah ada data baru di server
        $url = "https://api.bmkg.go.id/prakiraan-cuaca?adm2=" . urlencode($adm2);
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ["X-API-KEY: $apiKey"],
            CURLOPT_TIMEOUT => 20,
        ]);
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode === 200) {
            $newData = json_decode($response, true);
            if ($newData) {
                $formatted = format_cuaca($newData);

                // cek apakah ada perubahan dibanding cache lama
                if (!isset($cachedData) || md5(json_encode($formatted)) !== md5(json_encode($cachedData))) {
                    file_put_contents($cacheFile, json_encode($formatted));
                }

                return $formatted;
            }
        }

        // kalau sama / gagal ambil → pakai cache
        return $cachedData;
    }

    // --- kalau belum ada cache, ambil dari server ---
    $url = "https://api.bmkg.go.id/prakiraan-cuaca?adm2=" . urlencode($adm2);
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["X-API-KEY: $apiKey"],
        CURLOPT_TIMEOUT => 20,
    ]);
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    error_log("BMKG request=$url | status=$httpcode | apiKey=$apiKey | resp=" . substr($response,0,200));

    if (curl_errno($ch)) {
        $err = curl_error($ch);
        curl_close($ch);
        return ["error" => "Curl error: $err"];
    }
    curl_close($ch);

    if ($httpcode !== 200) {
        return ["error" => "BMKG API error", "status" => $httpcode, "response" => $response];
    }

    $data = json_decode($response, true);
    if ($data === null) {
        return ["error" => "Format JSON dari API tidak valid", "raw" => $response];
    }

    $formatted = format_cuaca($data);
    file_put_contents($cacheFile, json_encode($formatted));

    return $formatted;
}

/**
 * Format data supaya konsisten.
 */
function format_cuaca($data) {
    $formatted = ["data" => []];

    if (isset($data['data']) && is_array($data['data'])) {
        foreach ($data['data'] as $item) {
            $cuacaBaru = [];

            if (isset($item['cuaca'])) {
                foreach ($item['cuaca'] as $cuacaGroup) {
                    $cuacaGroupBaru = [];
                    foreach ($cuacaGroup as $row) {
                        // tambahkan alias ikon biar konsisten
                        $row['ikon'] = $row['image'] ?? '';
                        $cuacaGroupBaru[] = $row;
                    }
                    $cuacaBaru[] = $cuacaGroupBaru;
                }
            }

            $formatted["data"][] = [
                "lokasi" => $item['lokasi'] ?? [],
                "cuaca"  => $cuacaBaru
            ];
        }

        // 🟢 urutkan abjad berdasarkan nama kecamatan
        usort($formatted["data"], function($a, $b) {
            $namaA = $a['lokasi']['kecamatan'] ?? '';
            $namaB = $b['lokasi']['kecamatan'] ?? '';
            return strcasecmp($namaA, $namaB);
        });
    }

    return $formatted;
}


// === MODE: Standalone (dipanggil langsung di browser) ===
if (basename(__FILE__) === basename($_SERVER["SCRIPT_FILENAME"])) {
    header("Content-Type: application/json; charset=utf-8");

    // fallback default
    $adm2 = "35.23";

    // override kalau ada query ?adm2=...
    if (isset($_GET['adm2']) && $_GET['adm2'] !== '') {
        $adm2 = $_GET['adm2'];
    }

    $result = get_cuaca($adm2, $API_KEY);

    // 🔧 Tambahan: support limit & offset
    $limit  = isset($_GET['limit'])  ? intval($_GET['limit'])  : 0;
    $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;

    if ($limit > 0 && isset($result['data'])) {
        $result['data'] = array_slice($result['data'], $offset, $limit);
    }

    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
