<?php
session_start();
require __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}

if (isset($_POST['simpan'])) {

  // Gunakan pg_escape_string untuk PostgreSQL (bukan mysqli_real_escape_string)
  $nama       = pg_escape_string($conn, $_POST['nama']);
  $jenis      = pg_escape_string($conn, $_POST['jenis']);
  $agama      = pg_escape_string($conn, $_POST['agama']);
  $alamat     = pg_escape_string($conn, $_POST['alamat']);
  $kecamatan  = pg_escape_string($conn, $_POST['kecamatan']);
  $latitude   = pg_escape_string($conn, $_POST['latitude']);
  $longitude  = pg_escape_string($conn, $_POST['longitude']);

  // upload foto
  $namaFoto = '';

  if ($_FILES['foto']['name'] != '') {
    $namaFoto = time() . '_' . $_FILES['foto']['name'];
    $tmpFoto = $_FILES['foto']['tmp_name'];
    move_uploaded_file($tmpFoto, '../uploads/' . $namaFoto);
  }

  // QUERY POSTGRESQL dengan ST_SetSRID dan ST_MakePoint untuk geometry
  $query = "INSERT INTO tempat_ibadah 
    (nama, jenis, agama, alamat, kecamatan, geom, foto) 
    VALUES 
    ('$nama', '$jenis', '$agama', '$alamat', '$kecamatan', 
     ST_SetSRID(ST_MakePoint($longitude, $latitude), 4326), '$namaFoto')";

  $insert = pg_query($conn, $query);

  if ($insert) {
    echo "
        <script>
            alert('Data berhasil ditambahkan!');
            window.location='index.php';
        </script>
        ";
  } else {
    echo "
        <script>
            alert('Data gagal ditambahkan! Error: " . pg_last_error($conn) . "');
        </script>
        ";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Data</title>

  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <link rel="stylesheet" href="assets/css/dashboard.css">

  <style>
    * {
      font-family: 'Segoe UI', sans-serif;
    }

    .container {
      margin-left: 270px;
      padding: 30px;
      transition: 0.3s;
    }

    body {
      background: #f1f5f9;
    }

    @media(max-width:900px) {
      .container {
        margin-left: 0;
        padding: 15px;
      }

      .grid {
        grid-template-columns: 1fr;
      }
    }

    .card {
      background: white;
      border-radius: 24px;
      padding: 30px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      max-width: 1100px;
      margin: auto;
    }

    .title {
      margin-bottom: 25px;
    }

    .title h2 {
      color: #0f172a;
      margin-bottom: 5px;
    }

    .title p {
      color: #64748b;
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #334155;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 13px;
      border-radius: 12px;
      border: 1px solid #cbd5e1;
      outline: none;
      transition: 0.2s;
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: #2563eb;
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
    }

    textarea {
      resize: none;
      height: 120px;
    }

    #map {
      width: 100%;
      height: 500px;
      border-radius: 20px;
      overflow: hidden;
      margin-top: 15px;
    }

    .btn {
      background: #0f172a;
      color: white;
      padding: 14px 22px;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      font-weight: 600;
      margin-top: 15px;
      transition: 0.2s;
    }

    .btn:hover {
      background: #1e293b;
      transform: translateY(-2px);
    }

    .preview {
      margin-top: 10px;
    }

    .preview img {
      width: 100%;
      max-height: 220px;
      object-fit: cover;
      border-radius: 14px;
      border: 2px dashed #cbd5e1;
    }

    .info-box {
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      color: #1d4ed8;
      padding: 14px;
      border-radius: 14px;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    @media(max-width:900px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>

  <?php include 'sidebar.php'; ?>

  <div class="container">
    <div class="card">
      <div class="title">
        <h2>Tambah Tempat Ibadah</h2>
        <p>Lengkapi data dan pilih lokasi langsung dari peta.</p>
      </div>

      <div class="info-box">
        📍 Klik area kecamatan untuk memilih kecamatan otomatis.<br>
        🗺️ Klik peta untuk menentukan titik lokasi tempat ibadah.
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="grid">
          <div>
            <div class="form-group">
              <label>Nama Tempat Ibadah</label>
              <input type="text" name="nama" required>
            </div>

            <div class="form-group">
              <label>Jenis</label>
              <select name="jenis" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="Masjid">Masjid</option>
                <option value="Gereja">Gereja</option>
                <option value="Vihara">Vihara</option>
                <option value="Kelenteng">Kelenteng</option>
                <option value="Pura">Pura</option>
              </select>
            </div>

            <div class="form-group">
              <label>Agama</label>
              <select name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Buddha">Buddha</option>
                <option value="Hindu">Hindu</option>
                <option value="Konghucu">Konghucu</option>
              </select>
            </div>

            <div class="form-group">
              <label>Kecamatan</label>
              <select name="kecamatan" id="kecamatan" required>
                <option value="">-- Pilih Kecamatan --</option>
                <option value="Binjai Kota">Binjai Kota</option>
                <option value="Binjai Barat">Binjai Barat</option>
                <option value="Binjai Timur">Binjai Timur</option>
                <option value="Binjai Selatan">Binjai Selatan</option>
                <option value="Binjai Utara">Binjai Utara</option>
              </select>
            </div>

            <div class="form-group">
              <label>Alamat</label>
              <textarea name="alamat" required></textarea>
            </div>

            <div class="grid">
              <div class="form-group">
                <label>Latitude</label>
                <input type="text" id="latitude" name="latitude" required>
              </div>
              <div class="form-group">
                <label>Longitude</label>
                <input type="text" id="longitude" name="longitude" required>
              </div>
            </div>

            <div class="form-group">
              <label>Foto Tempat Ibadah</label>
              <input type="file" name="foto" id="foto" accept="image/*">
            </div>

            <div class="preview">
              <img id="previewImage" src="https://via.placeholder.com/500x220?text=Preview+Foto">
            </div>

            <button type="submit" name="simpan" class="btn">
              Simpan Data
            </button>
          </div>

          <div>
            <div id="map"></div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    // MAP
    let map = L.map('map').setView([3.6000, 98.4854], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // WARNA KECAMATAN
    function getColor(kecamatan) {
      switch (kecamatan) {
        case "Binjai Barat":
          return "#22c55e";
        case "Binjai Timur":
          return "#ef4444";
        case "Binjai Kota":
          return "#3b82f6";
        case "Binjai Selatan":
          return "#f59e0b";
        case "Binjai Utara":
          return "#8b5cf6";
        default:
          return "#94a3b8";
      }
    }

    let marker;

    // LOAD POLYGON
    fetch('../data/binjai_polygon.geojson')
      .then(res => res.json())
      .then(data => {
        let polygonLayer = L.geoJSON(data, {
          style: function(feature) {
            return {
              color: getColor(feature.properties.name),
              weight: 3,
              fillColor: getColor(feature.properties.name),
              fillOpacity: 0.15
            }
          },
          onEachFeature: function(feature, layer) {
            layer.on('click', function() {
              let kecamatan = feature.properties.name;
              document.getElementById('kecamatan').value = kecamatan;
              layer.bindPopup("<b>" + kecamatan + "</b><br>Kecamatan dipilih otomatis.").openPopup();
            });
          }
        }).addTo(map);
        map.fitBounds(polygonLayer.getBounds());
      });

    // KLIK MAP
    map.on('click', function(e) {
      let lat = e.latlng.lat;
      let lng = e.latlng.lng;

      document.getElementById('latitude').value = lat;
      document.getElementById('longitude').value = lng;

      if (marker) {
        map.removeLayer(marker);
      }

      marker = L.marker([lat, lng], {
        draggable: true
      }).addTo(map);

      marker.on('dragend', function(event) {
        let posisi = marker.getLatLng();
        document.getElementById('latitude').value = posisi.lat;
        document.getElementById('longitude').value = posisi.lng;
      });
    });

    // PREVIEW FOTO
    document.getElementById('foto').addEventListener('change', function(e) {
      let reader = new FileReader();
      reader.onload = function() {
        document.getElementById('previewImage').src = reader.result;
      }
      reader.readAsDataURL(e.target.files[0]);
    });
  </script>
</body>

</html>