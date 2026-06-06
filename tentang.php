<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Tentang Sistem</title>

  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(145deg, #eef2f9 0%, #e2e8f0 100%);
      min-height: 100vh;
    }

    .container {

      padding: 30px;
      transition: 0.3s;
    }

    .card {
      background: rgba(255, 255, 255, 0.96);
      backdrop-filter: blur(4px);
      border-radius: 28px;
      padding: 35px;
      box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .hero {
      margin-bottom: 30px;
    }

    .hero h1 {
      font-size: 2rem;
      color: #0f172a;
      margin-bottom: 10px;
    }

    .hero p {
      color: #64748b;
      line-height: 1.8;
      font-size: 1rem;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 25px;
    }

    .info-box {
      background: #ffffff;
      border-radius: 22px;
      padding: 24px;
      border: 1px solid #e2e8f0;
      transition: 0.25s;
    }

    .info-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
    }

    .info-box i {
      width: 55px;
      height: 55px;
      border-radius: 16px;
      background: linear-gradient(135deg, #2563eb, #3b82f6);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      margin-bottom: 18px;
    }

    .info-box h3 {
      color: #0f172a;
      margin-bottom: 10px;
      font-size: 1.1rem;
    }

    .info-box p {
      color: #64748b;
      line-height: 1.7;
      font-size: 0.95rem;
    }

    .developer {
      margin-top: 35px;
      background: linear-gradient(135deg, #0f172a, #1e293b);
      color: white;
      padding: 30px;
      border-radius: 24px;
    }

    .developer h2 {
      margin-bottom: 15px;
      font-size: 1.4rem;
    }

    .developer p {
      line-height: 1.8;
      color: #cbd5e1;
    }

    .footer {
      margin-top: 25px;
      text-align: center;
      color: #64748b;
      font-size: 0.9rem;
    }

    @media(max-width:900px) {

      .container {
        margin-left: 0;
        padding: 15px;
      }

      .hero h1 {
        font-size: 1.6rem;
      }
    }

    .developer-grid {
      display: grid;
      grid-template-columns: auto 1fr;
      gap: 35px;
      margin-bottom: 30px;
      align-items: start;
    }

    .dev-photo {
      text-align: center;
    }

    .dev-photo img {
      width: 160px;
      height: 160px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #3b82f6;
      margin-bottom: 15px;
    }

    .dev-social {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .dev-social a {
      color: #94a3b8;
      font-size: 1.2rem;
      transition: color 0.3s;
    }

    .dev-social a:hover {
      color: #3b82f6;
    }

    .dev-table {
      width: 100%;
      border-collapse: collapse;
    }

    .dev-table td {
      padding: 10px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dev-table td:first-child {
      font-weight: 600;
      width: 160px;
      color: #94a3b8;
    }

    .dev-table td:first-child i {
      margin-right: 10px;
      color: #3b82f6;
      width: 20px;
    }

    .dev-table td:last-child {
      color: #e2e8f0;
    }

    .dev-project {
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dev-project h3 {
      margin-bottom: 12px;
      font-size: 1.1rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .dev-project h3 i {
      color: #3b82f6;
    }

    @media (max-width: 600px) {
      .developer-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .dev-table td:first-child {
        width: 120px;
      }
    }
  </style>
</head>

<body>
  <div class="navbar">
    <h1><i class="fa-solid fa-map-location-dot"></i> WebGIS Binjai</h1>
    <div class="menu">
      <a href="index.php">Home</a>
      <a href="index.php">Peta</a>
      <a href="tentang.php">Tentang</a>
      <a href="login.php">Login Admin</a>
    </div>
  </div>

  <div class="container">

    <div class="card">

      <div class="hero">
        <h1>Tentang Sistem</h1>

        <p>
          Sistem Informasi Geografis Persebaran Tempat Ibadah Kota Binjai
          merupakan aplikasi berbasis web yang digunakan untuk menampilkan
          lokasi tempat ibadah secara interaktif menggunakan teknologi peta digital.
          Sistem ini membantu pengguna dalam memperoleh informasi lokasi tempat ibadah
          berdasarkan wilayah kecamatan di Kota Binjai.
        </p>
      </div>

      <div class="grid">

        <div class="info-box">
          <i class="fa-solid fa-map-location-dot"></i>

          <h3>Pemetaan Interaktif</h3>

          <p>
            Menampilkan lokasi tempat ibadah menggunakan peta digital
            berbasis Leaflet dan OpenStreetMap.
          </p>
        </div>

        <div class="info-box">
          <i class="fa-solid fa-filter"></i>

          <h3>Filter Data</h3>

          <p>
            Pengguna dapat melakukan pencarian dan filter berdasarkan
            kecamatan, jenis, dan agama tempat ibadah.
          </p>
        </div>

        <div class="info-box">
          <i class="fa-solid fa-chart-column"></i>

          <h3>Visualisasi Data</h3>

          <p>
            Sistem menyediakan visualisasi data persebaran tempat ibadah
            dalam bentuk statistik dan pemetaan wilayah.
          </p>
        </div>

        <div class="info-box">
          <i class="fa-solid fa-database"></i>

          <h3>Manajemen Data</h3>

          <p>
            Admin dapat menambah, mengedit, dan menghapus data
            tempat ibadah secara langsung melalui dashboard.
          </p>
        </div>

      </div>

      <div class="developer">
        <h2><i class="fa-solid fa-user-astronaut"></i> Informasi Developer</h2>

        <div class="developer-grid">
          <div class="dev-photo">
            <img src="assets/img/foto_saya.jpg" alt="Foto Developer">
            <div class="dev-social">
              <a href="https://www.instagram.com/dvnnasj"><i class="fab fa-instagram"></i></a>
            </div>
          </div>

          <div class="dev-details">
            <table class="dev-table">
              <tr>
                <td><i class="fa-solid fa-user"></i> Nama</td>
                <td>: Devina</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-graduation-cap"></i> Program Studi</td>
                <td>: TRPL</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-university"></i> Institusi</td>
                <td>: Politeknik Negeri Medan</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-envelope"></i> Email</td>
                <td>: devina@students.polmed.ac.id</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-phone"></i> Kontak</td>
                <td>: 083869521518</td>
              </tr>
              <tr>
                <td><i class="fa-solid fa-code-branch"></i> Role</td>
                <td>: Fullstack Developer</td>
              </tr>
            </table>
          </div>
        </div>

        <div class="dev-project">
          <h3><i class="fa-solid fa-circle-info"></i> Tentang Proyek</h3>
          <p>
            Proyek WebGIS ini dikembangkan sebagai tugas akhir mata kuliah
            <strong>Sistem Informasi Geografis</strong> yang bertujuan untuk memetakan
            dan memvisualisasikan persebaran tempat ibadah di Kota Binjai.
          </p>
        </div>
      </div>

      <div class="footer">
        © 2026 Sistem Informasi Geografis Kota Binjai
      </div>

    </div>

  </div>

</body>

</html>