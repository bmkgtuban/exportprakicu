<?php
// script/prakicu-printmedsos.php
if (!isset($adm2)) {
  echo "<!-- prakicu-printmedsos.php: adm2 belum didefinisikan -->";
  return;
}

// buat ID unik
$adm2_safe = preg_replace('/[^0-9A-Za-z_.-]/', '_', $adm2);
$page   = isset($page) ? intval($page) : 1;
$limit  = 15;
$offset = ($page - 1) * $limit;

$containerId = "prakicu_medsos_" . str_replace('.', '_', $adm2_safe) . "_p" . $page;
$apiUrl = "/script/api_cuaca_medsos.php?adm2=" . urlencode($adm2) . "&limit=$limit&offset=$offset";
?>

<div id="<?= $containerId ?>" class="prakicu-container" data-adm2="<?= htmlspecialchars($adm2) ?>" data-page="<?= $page ?>">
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

<style>
  #<?= $containerId ?> { margin: 12px 0; }
  #<?= $containerId ?> .prakicu-judul { text-align:center; margin-bottom:8px; }
  #<?= $containerId ?> .loading-text { margin-top:6px; font-weight:600; color:#333; }
  #<?= $containerId ?> .error { color:#d62828; font-weight:700; }
  #<?= $containerId ?> .spinner { display:flex; justify-content:center; gap:6px; }
  #<?= $containerId ?> .spinner div {
    width:8px; height:8px; background:#0077cc; border-radius:50%;
    animation: pbounce 0.6s infinite alternate;
  }
  #<?= $containerId ?> .spinner div:nth-child(2){ animation-delay:0.15s; }
  #<?= $containerId ?> .spinner div:nth-child(3){ animation-delay:0.3s; }
  @keyframes pbounce { to { transform: translateY(-8px); } }
  #<?= $containerId ?> .tabelCuaca {
    width:100%; border-collapse:collapse; margin:8px 0 16px; font-size:14px; background:#fff;
  }
  #<?= $containerId ?> .tabelCuaca th,
  #<?= $containerId ?> .tabelCuaca td {
    border:1px solid #e0e0e0; padding:8px; text-align:center; vertical-align:middle; font-size:22px;
  }
  #<?= $containerId ?> .tabelCuaca th { background:#f3f6fa; font-weight:600; font-size:22px; }
  #<?= $containerId ?> .tabelCuaca tbody tr:nth-child(even){ background:#fbfdff;font-size:22px; }
  #<?= $containerId ?> .tabelCuaca tbody tr:hover{ background:#eef7ff; }
  #<?= $containerId ?> .weather { display:block; margin:0 auto; width:45px; height:auto; }
  #<?= $containerId ?> .kec { font-weight:700; white-space:nowrap; }
</style>

<script>
(async function(){
  const container = document.getElementById("<?= $containerId ?>");
  const judulEl   = container.querySelector('.prakicu-judul');
  const tanggalEl = container.querySelector('.prakicu-tanggal');
  const thead     = container.querySelector('.tabelCuaca thead');
  const tbody     = container.querySelector('.tabelCuaca tbody');

  function showError(msg){
    judulEl.innerHTML = `<div class="error">${msg}</div>`;
    thead.innerHTML = '';
    tbody.innerHTML = '';
    tanggalEl.textContent = '';
  }

  function parseUtc(s){ return new Date(s.replace(' ','T')+'Z'); }
  function getLocalIcon(iconUrl){ return "image/icon/" + (iconUrl.split("/").pop() || ""); }

  let response, json;
  try { response = await fetch('<?= $apiUrl ?>', { cache:'no-store' }); }
  catch(err){ showError("Gagal network: "+err.message); return; }

  if (!response.ok){
    showError("API Error "+response.status);
    return;
  }
  try { json = await response.json(); }
  catch(err){ showError("Respon bukan JSON: "+err.message); return; }

  if (!json.data || json.data.length===0){
    showError("Data tidak ditemukan (halaman <?= $page ?>)");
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
  if (sampleDay2.length===0){ showError("Data hari kedua tidak ada"); return; }

  const kotkab = json.data[0].lokasi.kotkab || "-";
  const local2 = new Date(sampleDay2[0].local_datetime.replace(' ','T'));
  const local3 = new Date(local2.getTime() + 24*60*60*1000);

judulEl.innerHTML = `
  <h5 style="margin:0;">Prakiraan Cuaca Kabupaten ${kotkab}</h5>
  <p style="margin:0; font-size:30px; font-weight:normal;">
    Berlaku ${local2.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})} jam 07.00 WIB<br>
    hingga ${local3.toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})} jam 07.00 WIB
  </p>`;


  // header tabel
  thead.innerHTML = '';
  const tr1 = document.createElement('tr');
  const thKec = document.createElement('th'); thKec.textContent="Kecamatan"; thKec.rowSpan=2; tr1.appendChild(thKec);
  const thJam = document.createElement('th'); thJam.textContent="Jam (WIB)"; thJam.colSpan=sampleDay2.length; tr1.appendChild(thJam);
  ["Suhu (°C)","RH (%)","Angin"].forEach(txt=>{
    const th=document.createElement('th'); th.textContent=txt; th.rowSpan=2; tr1.appendChild(th);
  });
  thead.appendChild(tr1);

  const tr2 = document.createElement('tr');
  sampleDay2.forEach(it=>{
    const jam=new Date(it.local_datetime.replace(' ','T')).getHours().toString().padStart(2,"0");
    const th=document.createElement('th'); th.textContent=jam; tr2.appendChild(th);
  });
  thead.appendChild(tr2);

  // isi tabel
  tbody.innerHTML='';
  const dirToDeg = {S:0,SW:45,W:90,NW:135,N:180,NE:225,E:270,SE:315};

  json.data.forEach(kec=>{
    const tr=document.createElement('tr');
    const tdKec=document.createElement('td'); tdKec.className="kec"; tdKec.textContent=kec.lokasi?.kecamatan||"-"; tr.appendChild(tdKec);

    const day2=getDay2Data(kec.cuaca);
    let temps=[], rhs=[];
    sampleDay2.forEach((headerItem,idx)=>{
      const td=document.createElement('td');
      const it=day2[idx];
      if(it){
        if(typeof it.t==="number") temps.push(it.t);
        if(typeof it.hu==="number") rhs.push(it.hu);
        const icon=it.ikon||it.image||"";
        const desc=it.weather_desc||it.cuaca||"";
        td.innerHTML=`<img class="weather" src="${getLocalIcon(icon)}" alt="${desc}">`;
      } else td.textContent="-";
      tr.appendChild(td);
    });

    const tdSuhu=document.createElement('td'); tdSuhu.textContent=temps.length?`${Math.min(...temps)}–${Math.max(...temps)}`:"-"; tr.appendChild(tdSuhu);
    const tdRH=document.createElement('td'); tdRH.textContent=rhs.length?`${Math.min(...rhs)}–${Math.max(...rhs)}`:"-"; tr.appendChild(tdRH);

    const tdAngin=document.createElement('td');
    if(day2.length){
      const freq={}, speeds=[];
      day2.forEach(it=>{ if(it.wd) freq[it.wd]=(freq[it.wd]||0)+1; if(typeof it.ws==="number") speeds.push(it.ws); });
      const dominant=Object.entries(freq).sort((a,b)=>b[1]-a[1])[0]?.[0]||"";
      const maxSpeed=speeds.length?Math.max(...speeds):0;
      const deg=dirToDeg[dominant]||0;
      tdAngin.innerHTML=`
        <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
          <img class="weather" src="/image/arrow.png" style="transform:rotate(${deg}deg);width:28px;height:28px;" alt="${dominant}">
          <span>${maxSpeed.toFixed(1)} km/j</span>
        </div>`;
    } else tdAngin.textContent="-";
    tr.appendChild(tdAngin);

    tbody.appendChild(tr);
  });

})();
</script>
