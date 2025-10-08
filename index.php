<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Export Prakicu BMKG Tuban</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html-to-image/1.11.11/html-to-image.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/export-prakicu.css">
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <!-- Logo -->
      <div class="logo">
        <img src="image/logo-bmkg-white.png" alt="Logo BMKG">
        <div class="logo-text">ExportApp Prakicu</div>
      </div>

      <!-- Accordion -->
      <div class="accordion">
        <!-- Accordion 1 (Prakiraan) -->
        <div class="accordion-item">
          <div class="accordion-header" data-target="preview">Prakiraan</div>
          <div class="accordion-content">
            <label for="text-1">Peringatan Dini Cuaca Tuban:</label>
            <textarea id="text-1" class="text-input" rows="2" placeholder="Masukkan teks..."></textarea>
            <div class="button-group">
              <button class="btn-input" onclick="addText(1)">Input</button>
              <button class="btn-clear" onclick="clearText(1)">Clear</button>
            </div>

            <label for="text-2">Peringatan Dini Cuaca Lamongan:</label>
            <textarea id="text-2" class="text-input" rows="2" placeholder="Masukkan teks..."></textarea>
            <div class="button-group">
              <button class="btn-input" onclick="addText(2)">Input</button>
              <button class="btn-clear" onclick="clearText(2)">Clear</button>
            </div>

            <label for="text-3">Peringatan Dini Cuaca Bojonegoro:</label>
            <textarea id="text-3" class="text-input" rows="2" placeholder="Masukkan teks..."></textarea>
            <div class="button-group">
              <button class="btn-input" onclick="addText(3)">Input</button>
              <button class="btn-clear" onclick="clearText(3)">Clear</button>
            </div>

            <hr style="margin:20px 0; border-color:#333;">

            <label for="pageSelect">Halaman:</label>
            <select id="pageSelect">
              <option value="all" selected>Semua Halaman</option>
              <option value="1">Tuban</option>
              <option value="2">Lamongan</option>
              <option value="3">Bojonegoro</option>
            </select>

            <button class="btn-download" onclick="downloadSelected()">⬇ Download</button>
          </div>
        </div>

        <!-- Accordion 2 (Media Sosial) -->
<!-- Accordion 2 (Media Sosial) -->
<div class="accordion-item">
  <div class="accordion-header" data-target="social-preview">Media Sosial</div>
  <div class="accordion-content">
    <button class="btn-download" onclick="downloadAllSocial()">⬇ Download Semua Socmed</button>
  </div>
</div>
      </div>
    </div>

    <!-- Footer -->
    <div class="sidebar-footer">
      2025 © Arum
    </div>
  </div>
 <!-- ✅ Preview wrapper -->
  <div class="preview-wrapper">

    <!-- Forecast Preview -->
    <div class="page-wrapper active" id="preview">
      <div id="page-1" class="page">
        <div class="header">
          <img src="image/header-prakicu.jpg" alt="Header Prakicu">
        </div>
        <div class="content">
          <h2 style="text-align:center; margin:20px 0;"></h2>
          <?php
          $adm2 = "35.23";
          include "script/prakicu-print.php";
          ?>
        </div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        <?php include "script/export-perairan.php" ?>
        <div class="footer">
          <img src="image/footer-prakicu.jpg" alt="Footer Prakicu">
          <div class="footer-text">Sumber:<br>Stasiun Meteorologi Juanda Surabaya<br>Stasiun Meteorologi Maritim Tanjung Perak Surabaya</div>
        </div>
      </div>

      <div id="page-2" class="page">
        <div class="header">
          <img src="image/header-prakicu.jpg" alt="Header Prakicu">
        </div>
        <div class="content">
          <h2 style="text-align:center; margin:20px 0;"></h2>
          <?php
          $adm2 = "35.24";
          include "script/prakicu-print.php";
          ?>
        </div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        <?php include "script/export-perairan.php" ?>
        <div class="footer">
          <img src="image/footer-prakicu.jpg" alt="Footer Prakicu">
          <div class="footer-text">Sumber:<br>Stasiun Meteorologi Juanda Surabaya<br>Stasiun Meteorologi Maritim Tanjung Perak Surabaya</div>
        </div>
      </div>

      <div id="page-3" class="page">
        <div class="header">
          <img src="image/header-prakicu.jpg" alt="Header Prakicu">
        </div>
        <div class="content">
          <h2 style="text-align:center; margin:20px 0;"></h2>
          <?php
          $adm2 = "35.22";
          include "script/prakicu-print.php";
          ?>
        </div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        <div class="footer">
          <img src="image/footer-prakicu.jpg" alt="Footer Prakicu">
          <div class="footer-text">Sumber:<br> Stasiun Meteorologi Juanda Surabaya</div>
        </div>
      </div>
    </div>

<!-- Social Preview -->
<div class="social-wrapper">
  <div class="page-wrapper" id="social-preview">

    <!-- Page 1: Judul + Tanggal -->
    <div id="social-page-1" class="social-page">
      <div class="header">
        <img src="image/background-prakicu.jpg" alt="Header">
      </div>
      <div class="overlay-text" style="top:680px;">
        <?php 
        $adm2 = "35.23"; 
        include 'script/prakicu-print-tanggal.php'; 
        ?>
      </div>
    </div>

    <!-- Page 2: Tuban (slice 0–14) -->
<div id="social-page-2" class="social-page socmed">
  <div class="header">
    <img src="image/background-prakicu-2.jpg" alt="Header">
  </div>
  <div class="overlay-text">
    <div class="cuaca-wrapper">
      <?php $adm2="35.23"; $page=1; include 'script/prakicu-print-medsos.php'; ?>
    </div>
            <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
  </div>
</div>


    <!-- Page 3: Tuban (slice 14–end) -->
    <div id="social-page-3" class="social-page socmed">
      <div class="header">
        <img src="image/background-prakicu-2.jpg" alt="Header">
      </div>
      <div class="content">
        <div class="overlay-text">
          <div class="cuaca-wrapper">
          <?php 
          $adm2 = "35.23"; 
          $page = 2;  // halaman kedua, otomatis slice 14 data berikutnya
          include 'script/prakicu-print-medsos.php'; 
          ?>
                  <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        <div class="perairan-wrapper">
  <?php include "script/export-perairan.php"; ?>
</div>
</div>
        </div>
      </div>
    </div>

    <!-- Page 4: Lamongan (slice 0–14) -->
    <div id="social-page-4" class="social-page socmed">
      <div class="header">
        <img src="image/background-prakicu-2.jpg" alt="Header">
      </div>
      <div class="content">
        <div class="overlay-text">
          <div class="cuaca-wrapper">
      <?php $adm2="35.24"; $page=1; include 'script/prakicu-print-medsos.php'; ?>
</div>
          <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        </div>
      </div>
    </div>

    <!-- Page 5: Lamongan (slice 14–end) -->
    <div id="social-page-5" class="social-page socmed">
      <div class="header">
        <img src="image/background-prakicu-2.jpg" alt="Header">
      </div>
      <div class="content">
        <div class="overlay-text">
          <div class="cuaca-wrapper">
        <?php $adm2="35.24"; $page=2; include 'script/prakicu-print-medsos.php'; ?>
        </div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        <div class="perairan-wrapper">
  <?php include "script/export-perairan.php"; ?>
</div>
        </div>
      </div>
    </div>
    
    <!-- Page 6: Bojonegoro (slice 0–14) -->
    <div id="social-page-6" class="social-page socmed">
      <div class="header">
        <img src="image/background-prakicu-2.jpg" alt="Header">
      </div>
      <div class="content">
        <div class="overlay-text">
          <div class="cuaca-wrapper">
        <?php $adm2="35.22"; $page=1; include 'script/prakicu-print-medsos.php'; ?>
</div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        </div>
      </div>
    </div>

    <!-- Page 7: Bojonegoro (slice 14–end) -->
    <div id="social-page-7" class="social-page socmed">
      <div class="header">
        <img src="image/background-prakicu-2.jpg" alt="Header">
      </div>
      <div class="content">
        <div class="overlay-text">
          <div class="cuaca-wrapper">
        <?php $adm2="35.22"; $page=2; include 'script/prakicu-print-medsos.php'; ?>
</div>
        <div class="legend">
          <img src="image/legend.webp" alt="Legenda">
        </div>
        </div>
      </div>
    </div>
    

  </div> <!-- end #social-preview -->
</div> <!-- end .social-wrapper -->



  </div>
  <script src="js/export-prakicu.js"></script>
</body>
</html>
