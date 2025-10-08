<?php

// script/prakicu-print.php
if (!isset($adm2)) {
  // jangan die() — biar index tetap render halaman lain
  echo "<!-- prakicu-print.php: adm2 belum didefinisikan -->";
  return;
}

// buat id unik, aman untuk selector CSS/JS
$adm2_safe = preg_replace('/[^0-9A-Za-z_.-]/', '_', $adm2);
$containerId = "prakicu_" . str_replace('.', '_', $adm2_safe);
$apiUrl = '/script/api_cuaca.php?adm2=' . urlencode($adm2);
?>

<div id="<?= $containerId ?>" class="prakicu-container" data-adm2="<?= htmlspecialchars($adm2) ?>">
  <div class="prakicu-judul">
    <div class="spinner"><div></div><div></div><div></div></div>
    <div class="loading-text">Sedang memuat data...</div>
  </div>

  <h3 class="prakicu-tanggal"></h3>

  <table class="tabelCuaca">
    <thead></thead>
    <tbody></tbody>
  </table>
</div>

<!-- Scoped CSS (tidak akan menimpa global karena pakai #containerId) -->
<style>
  /* scoping ke kontainer unik */
  #<?= $containerId ?> { margin: 12px 0; }

  /* Judul & spinner */
  #<?= $containerId ?> .prakicu-judul { text-align: center; margin-bottom: 8px; }
  #<?= $containerId ?> .loading-text { margin-top: 6px; font-weight: 600; color: #333; }
  #<?= $containerId ?> .error { color: #d62828; font-weight: 700; }

  /* spinner kecil */
  #<?= $containerId ?> .spinner { display:flex; justify-content:center; gap:6px; }
  #<?= $containerId ?> .spinner div {
    width:8px; height:8px; background:#0077cc; border-radius:50%;
    animation: pbounce 0.6s infinite alternate;
  }
  #<?= $containerId ?> .spinner div:nth-child(2){ animation-delay:0.15s; }
  #<?= $containerId ?> .spinner div:nth-child(3){ animation-delay:0.3s; }
  @keyframes pbounce { to { transform: translateY(-8px); } }

  /* tabel: scopped */
  #<?= $containerId ?> .tabelCuaca {
    width: 100%;
    border-collapse: collapse;
    margin: 8px 0 16px;
    font-size: 14px;
    background: #fff;
  }
  #<?= $containerId ?> .tabelCuaca th,
  #<?= $containerId ?> .tabelCuaca td {
    border: 1px solid #e0e0e0;
    padding: 8px;
    text-align: center;
    vertical-align: middle;
    font-size: 22px;
  }
  #<?= $containerId ?> .tabelCuaca th { background: #f3f6fa; font-weight:600; font-size: 22px;}
  #<?= $containerId ?> .tabelCuaca tbody tr:nth-child(even){ background:#fbfdff;font-size: 22px; }
  #<?= $containerId ?> .tabelCuaca tbody tr:hover{ background:#eef7ff;}

  #<?= $containerId ?> .weather { display:block; margin:0 auto; width:45px; height:auto; }
  #<?= $containerId ?> .kec { font-weight:700; white-space:nowrap; }
</style>

<script>
(async function(){
  const container = document.getElementById("<?= $containerId ?>");
  const judulEl = container.querySelector('.prakicu-judul');
  const tanggalEl = container.querySelector('.prakicu-tanggal');
  const thead = container.querySelector('.tabelCuaca thead');
  const tbody = container.querySelector('.tabelCuaca tbody');

  function showError(msg){
    judulEl.innerHTML = `<div class="error">${msg}</div>`;
    thead.innerHTML = '';
    tbody.innerHTML = '';
    tanggalEl.textContent = '';
  }

  function parseUtc(s){ return new Date(s.replace(' ','T')+'Z'); }

  // 🔧 helper untuk ubah URL BMKG ke lokal
  function getLocalIcon(iconUrl) {
    const filename = iconUrl.split("/").pop();   // ambil nama file
    return "image/icon/" + filename;             // arahkan ke folder lokal
  }

  // fetch data
  let response, json;
  try {
    response = await fetch('<?= $apiUrl ?>', { cache: 'no-store' });
  } catch (err) {
    showError('Gagal memuat (network): ' + err.message);
    return;
  }

  if (!response.ok) {
    let text = await response.text().catch(()=>'');
    showError(`BMKG API HTTP ${response.status}: ${response.statusText}${text ? ' — '+text.slice(0,200) : ''}`);
    return;
  }

  try {
    json = await response.json();
  } catch (err) {
    showError('Respon bukan JSON: ' + err.message);
    return;
  }

  if (json.error) {
    showError('Error API: ' + (json.error.message || json.error));
    return;
  }

  if (!json.data || json.data.length === 0) {
    showError('Data tidak ditemukan');
    return;
  }

  function getDay2Data(cuacaArray){
    if(!cuacaArray) return [];
    const flat = Array.isArray(cuacaArray[0]) ? cuacaArray.flat() : cuacaArray;
    if(flat.length===0) return [];
    const firstUtc = parseUtc(flat[0].utc_datetime);
    const day2 = new Date(firstUtc.getTime() + 24*60*60*1000);
    const day2Str = day2.toISOString().slice(0,10);
    return flat.filter(it => it.utc_datetime.replace(' ','T').slice(0,10) === day2Str);
  }

  const sampleDay2 = getDay2Data(json.data[0].cuaca);
  if (sampleDay2.length === 0) {
    showError('Data hari kedua tidak ditemukan');
    return;
  }

  const kotkab = json.data[0].lokasi.kotkab || '-';
  const local2 = new Date(sampleDay2[0].local_datetime.replace(' ','T'));
  const local3 = new Date(local2.getTime() + 24*60*60*1000);
  const judulTanggal = local2.toLocaleDateString('id-ID', {
  day: 'numeric',
  month: 'long',
  year: 'numeric'
});
container.dataset.kotkab = kotkab;
container.dataset.judulTanggal = judulTanggal;

  judulEl.innerHTML = `<h2 style="margin:0;">Prakiraan Cuaca Kabupaten ${kotkab}</h2>
    <div>Berlaku mulai ${local2.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})} jam 07.00 WIB
    hingga ${local3.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})} jam 07.00 WIB</div>`;

  thead.innerHTML = '';
  const tr1 = document.createElement('tr');
  const thKec = document.createElement('th'); thKec.textContent = 'Kecamatan'; thKec.rowSpan = 2; tr1.appendChild(thKec);
  const thJam = document.createElement('th'); thJam.textContent = 'Jam (WIB)'; thJam.colSpan = sampleDay2.length; tr1.appendChild(thJam);
  ['Suhu (°C)','RH (%)','Angin'].forEach(txt=>{
    const th = document.createElement('th'); th.textContent = txt; th.rowSpan = 2; tr1.appendChild(th);
  });
  thead.appendChild(tr1);

  const tr2 = document.createElement('tr');
  sampleDay2.forEach(it=>{
    const jam = new Date(it.local_datetime.replace(' ','T')).getHours().toString().padStart(2,'0');
    const th = document.createElement('th'); th.textContent = jam; tr2.appendChild(th);
  });
  thead.appendChild(tr2);

  tbody.innerHTML = '';
  const dirToDeg = {S:0,SW:45,W:90,NW:135,N:180,NE:225,E:270,SE:315};

 json.data
  .slice()
  .sort((a,b)=>{
    const nameA = (a.lokasi?.kecamatan || '').toLowerCase();
    const nameB = (b.lokasi?.kecamatan || '').toLowerCase();
    return nameA.localeCompare(nameB, 'id');
  })
  .forEach(kec=>{
    const tr = document.createElement('tr');
    const tdKec = document.createElement('td'); tdKec.className = 'kec'; tdKec.textContent = (kec.lokasi && kec.lokasi.kecamatan) ? kec.lokasi.kecamatan : '-'; tr.appendChild(tdKec);

    const day2 = getDay2Data(kec.cuaca);
    let temps = [], rhs = [];

    sampleDay2.forEach((headerItem, idx)=>{
      const td = document.createElement('td');
      const it = day2[idx];
      if (it) {
        if (typeof it.t === 'number') temps.push(it.t);
        if (typeof it.hu === 'number') rhs.push(it.hu);
        const icon = it.ikon || it.image || '';
        const desc = it.weather_desc || it.cuaca || '';
        // 🔧 pakai ikon lokal
        td.innerHTML = `<img class="weather" src="${getLocalIcon(icon)}" alt="${desc}">`;
      } else {
        td.textContent = '-';
      }
      tr.appendChild(td);
    });

    const tdSuhu = document.createElement('td'); tdSuhu.textContent = temps.length ? `${Math.min(...temps)}–${Math.max(...temps)}` : '-'; tr.appendChild(tdSuhu);
    const tdRH   = document.createElement('td'); tdRH.textContent = rhs.length ? `${Math.min(...rhs)}–${Math.max(...rhs)}` : '-'; tr.appendChild(tdRH);

 const tdAngin = document.createElement('td');
if (day2.length) {
  const freq = {}; 
  const speedsByDir = {};

  // Hitung frekuensi dan simpan ws per arah
  day2.forEach(it => {
    if (it.wd) {
      freq[it.wd] = (freq[it.wd] || 0) + 1;
      if (!speedsByDir[it.wd]) speedsByDir[it.wd] = [];
      if (typeof it.ws === 'number') speedsByDir[it.wd].push(it.ws);
    }
  });

  // cari frekuensi tertinggi
  const maxFreq = Math.max(...Object.values(freq));
  // ambil semua arah dengan frekuensi maksimum
  const candidates = Object.keys(freq).filter(dir => freq[dir] === maxFreq);

  // kalau cuma 1 kandidat → langsung dipilih
  // kalau lebih dari 1 → pilih yang punya ws maksimum
  let dominant = '';
  if (candidates.length === 1) {
    dominant = candidates[0];
  } else {
    dominant = candidates.reduce((best, dir) => {
      const maxWsDir = Math.max(...speedsByDir[dir]);
      const maxWsBest = best ? Math.max(...speedsByDir[best]) : -Infinity;
      return maxWsDir > maxWsBest ? dir : best;
    }, '');
  }

  // cari maxSpeed global untuk ditampilkan
  const allSpeeds = Object.values(speedsByDir).flat();
  const maxSpeed = allSpeeds.length ? Math.max(...allSpeeds) : 0;

  const deg = dirToDeg[dominant] || 0;

  tdAngin.innerHTML = `
    <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
      <img class="weather" src="/image/arrow.png" style="transform:rotate(${deg}deg);width:28px;height:28px;" alt="${dominant}">
      <span>${maxSpeed.toFixed(1)} km/jam</span>
    </div>`;
} else {
  tdAngin.textContent = '-';
}
tr.appendChild(tdAngin);


    tbody.appendChild(tr);
  });

})(); 
</script>
