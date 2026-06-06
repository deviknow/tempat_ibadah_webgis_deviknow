<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>WebGIS Persebaran Tempat Ibadah Kota Binjai</title>

  <!-- Leaflet CSS & Font Awesome -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <div class="navbar">
    <h1><i class="fa-solid fa-map-location-dot"></i> WebGIS Binjai</h1>
    <div class="menu">
      <a href="#">Home</a>
      <a href="#map">Peta</a>
      <a href="tentang.php">Tentang</a>
      <a href="login.php">Login Admin</a>
    </div>
  </div>

  <!-- ========== HERO SECTION (TAMBAHAN) ========== -->
  <div class="hero-section">
    <div class="hero-container">
      <div class="hero-text">
        <h1><i class="fa-solid fa-map-location-dot"></i> WebGIS Persebaran Tempat Ibadah</h1>
        <h2>Kota Binjai</h2>
        <p>Sistem Informasi Geografis untuk memetakan dan memvisualisasikan lokasi tempat ibadah<br>
          yang tersebar di 5 kecamatan Kota Binjai secara interaktif dan informatif.</p>
        <div class="hero-features">
          <span><i class="fa-solid fa-mosque"></i> Masjid</span>
          <span><i class="fa-solid fa-church"></i> Gereja</span>
          <span><i class="fa-solid fa-pagoda"></i> Vihara</span>
          <span><i class="fa-solid fa-temple"></i> Kelenteng</span>
          <span><i class="fa-solid fa-place-of-worship"></i> Pura</span>
        </div>
        <a href="#map" class="hero-btn">Lihat Peta <i class="fa-solid fa-arrow-down"></i></a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <div class="hero-stat-number" id="heroTotalTempat">0</div>
          <div class="hero-stat-label">Tempat Ibadah</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-number">5</div>
          <div class="hero-stat-label">Kecamatan</div>
        </div>
        <div class="hero-stat">
          <div class="hero-stat-number">6</div>
          <div class="hero-stat-label">Agama</div>
        </div>
      </div>
    </div>
  </div>
  <!-- ========== END HERO SECTION ========== -->

  <div class="filter-box">
    <input type="text" id="searchInput" placeholder="Cari nama tempat ibadah..." style="width:280px;">
    <select id="filterJenis">
      <option value="Semua">Semua Jenis</option>
      <option value="Masjid">Masjid</option>
      <option value="Gereja">Gereja</option>
      <option value="Vihara">Vihara</option>
      <option value="Kelenteng">Kelenteng</option>
      <option value="Pura">Pura</option>
    </select>
    <select id="filterAgama">
      <option value="Semua">Semua Agama</option>
      <option value="Islam">Islam</option>
      <option value="Kristen">Kristen</option>
      <option value="Katolik">Katolik</option>
      <option value="Buddha">Buddha</option>
      <option value="Konghucu">Konghucu</option>
      <option value="Hindu">Hindu</option>
    </select>
    <select id="filterKecamatan">
      <option value="Semua">Semua Kecamatan</option>
      <option value="Binjai Kota">Binjai Kota</option>
      <option value="Binjai Barat">Binjai Barat</option>
      <option value="Binjai Timur">Binjai Timur</option>
      <option value="Binjai Selatan">Binjai Selatan</option>
      <option value="Binjai Utara">Binjai Utara</option>
    </select>
  </div>

  <div class="map-wrapper" id="mapWrapper">
    <div id="map"></div>
    <a href="#statistik-section" id="scrollHint" class="scroll-hint">
      <i class="fa-solid fa-chart-pie"></i> Lihat Analisis Statistik
      <i class="fa-solid fa-chevron-down"></i>
    </a>
  </div>

  <div id="statistik-section" class="dashboard-section">
    <div style="text-align:center; margin-bottom:30px;">
      <h2 style="font-size:28px; color:#0f172a;">📊 Analisis Data Terpilih</h2>
      <p style="color:#64748b;">Statistik dan grafik berubah otomatis berdasarkan filter Anda</p>
    </div>
    <div class="statistik-container">
      <div class="card-stat" style="border-color:#0f172a;">
        <small>TOTAL TEMPAT IBADAH</small>
        <h1 id="totalSemua">0</h1>
      </div>
      <div class="card-stat" style="border-color:#22c55e;">
        <small><i class="fa-solid fa-mosque"></i> MASJID</small>
        <h1 id="totalMasjid">0</h1>
      </div>
      <div class="card-stat" style="border-color:#f59e0b;">
        <small><i class="fa-solid fa-church"></i> GEREJA</small>
        <h1 id="totalGereja">0</h1>
      </div>
      <div class="card-stat" style="border-color:#3b82f6;">
        <small><i class="fa-solid fa-pagoda"></i> LAINNYA</small>
        <h1 id="totalLainnya">0</h1>
      </div>
    </div>
    <div class="chart-box">
      <canvas id="chartAgama"></canvas>
    </div>
  </div>

  <footer>
    &copy; 2026 WebGIS Persebaran Tempat Ibadah Kota Binjai | Data Spasial & Statistik Dinamis
  </footer>

  <!-- Leaflet JS & Chart.js -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <!-- Custom JS -->
  <script src="js/script.js?v=<?php echo time(); ?>"></script>
</body>

</html>