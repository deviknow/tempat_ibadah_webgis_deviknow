<?php
session_start();
require __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}

$id = $_GET['id'];

// Ambil data dari PostgreSQL
$query = "SELECT *, 
          ST_X(geom) as longitude, 
          ST_Y(geom) as latitude 
          FROM tempat_ibadah WHERE id = $id";
$result = pg_query($conn, $query);
$row = pg_fetch_assoc($result);

if (!$row) {
  echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
  exit;
}

if (isset($_POST['update'])) {
  $nama       = pg_escape_string($conn, $_POST['nama']);
  $jenis      = pg_escape_string($conn, $_POST['jenis']);
  $agama      = pg_escape_string($conn, $_POST['agama']);
  $alamat     = pg_escape_string($conn, $_POST['alamat']);
  $kecamatan  = pg_escape_string($conn, $_POST['kecamatan']);
  $latitude   = pg_escape_string($conn, $_POST['latitude']);
  $longitude  = pg_escape_string($conn, $_POST['longitude']);

  $fotoQuery = "";
  $namaFoto = $row['foto']; // Simpan foto lama sebagai default

  if ($_FILES['foto']['name'] != '') {
    // Hapus foto lama jika ada
    if ($row['foto'] && file_exists('../uploads/' . $row['foto'])) {
      unlink('../uploads/' . $row['foto']);
    }

    $namaFoto = time() . '_' . $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $namaFoto);
    $fotoQuery = ", foto='$namaFoto'";
  }

  // Query UPDATE dengan PostGIS
  $query = "UPDATE tempat_ibadah SET 
            nama='$nama',
            jenis='$jenis',
            agama='$agama',
            alamat='$alamat',
            kecamatan='$kecamatan',
            geom = ST_SetSRID(ST_MakePoint($longitude, $latitude), 4326)
            $fotoQuery
          WHERE id = $id";

  $update = pg_query($conn, $query);

  if ($update) {
    echo "<script>
            alert('Data berhasil diupdate!');
            window.location='index.php';
          </script>";
  } else {
    echo "<script>alert('Data gagal diupdate! Error: " . pg_last_error($conn) . "');</script>";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Edit Data Tempat Ibadah</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <style>
    /* ================= SIDEBAR ================= */
    .sidebar {
      width: 260px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: linear-gradient(180deg, #0f172a 0%, #111827 100%);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 24px 18px;
      z-index: 9999;
      box-shadow: 8px 0 25px rgba(0, 0, 0, 0.15);
    }

    .sidebar-header {
      margin-bottom: 30px;
    }

    .sidebar-header h2 {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 1.3rem;
      font-weight: 700;
      color: white;
    }

    .sidebar-header i {
      color: #60a5fa;
    }

    .sidebar-menu {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .sidebar-menu a,
    .sidebar-footer a {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      color: #cbd5e1;
      padding: 14px 16px;
      border-radius: 16px;
      transition: all 0.25s ease;
      font-weight: 500;
    }

    .sidebar-menu a:hover,
    .sidebar-footer a:hover {
      background: rgba(255, 255, 255, 0.08);
      color: white;
      transform: translateX(4px);
    }

    .sidebar-menu a.active {
      background: linear-gradient(135deg, #2563eb, #3b82f6);
      color: white;
      box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }

    .sidebar-menu a i,
    .sidebar-footer a i {
      width: 20px;
      text-align: center;
    }

    .sidebar-footer {
      margin-top: auto;
      padding-top: 20px;
    }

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
      margin-left: 280px;
      padding: 30px;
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
      border-radius: 14px;
      border: 1px solid #cbd5e1;
      outline: none;
      transition: 0.2s;
      font-size: 14px;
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
      height: 100%;
      min-height: 650px;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .btn {
      background: linear-gradient(95deg, #0f172a, #1e293b);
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
      transform: translateY(-2px);
    }

    .preview {
      margin-top: 10px;
    }

    .preview img {
      width: 100%;
      max-height: 230px;
      object-fit: cover;
      border-radius: 16px;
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

    .grid-koordinat {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    @media(max-width:900px) {
      .container {
        margin-left: 0;
        padding: 15px;
      }

      .grid {
        grid-template-columns: 1fr;
      }

      #map {
        min-height: 400px;
      }

      .grid-koordinat {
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
        <h2>✏️ Edit Tempat Ibadah</h2>
        <p>Perbarui data lokasi tempat ibadah dan sesuaikan titik koordinat pada peta.</p>
      </div>

      <div class="info-box">
        📍 Klik area kecamatan untuk memilih kecamatan otomatis.<br>
        🗺️ Klik atau geser marker untuk memperbarui lokasi.
      </div>

      <form method="POST" enctype="multipart/form-data">
        <div class="grid">
          <!-- KOLOM KIRI -->
          <div>
            <div class="form-group">
              <label>Nama Tempat Ibadah</label>
              <input type="text" name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" required>
            </div>

            <div class="form-group">
              <label>Jenis</label>
              <select name="jenis" required>
                <option value="Masjid" <?= $row['jenis'] == 'Masjid' ? 'selected' : '' ?>>Masjid</option>
                <option value="Gereja" <?= $row['jenis'] == 'Gereja' ? 'selected' : '' ?>>Gereja</option>
                <option value="Vihara" <?= $row['jenis'] == 'Vihara' ? 'selected' : '' ?>>Vihara</option>
                <option value="Kelenteng" <?= $row['jenis'] == 'Kelenteng' ? 'selected' : '' ?>>Kelenteng</option>
                <option value="Pura" <?= $row['jenis'] == 'Pura' ? 'selected' : '' ?>>Pura</option>
              </select>
            </div>

            <div class="form-group">
              <label>Agama</label>
              <select name="agama" required>
                <option value="Islam" <?= $row['agama'] == 'Islam' ? 'selected' : '' ?>>Islam</option>
                <option value="Kristen" <?= $row['agama'] == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                <option value="Katolik" <?= $row['agama'] == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                <option value="Buddha" <?= $row['agama'] == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                <option value="Hindu" <?= $row['agama'] == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                <option value="Konghucu" <?= $row['agama'] == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
              </select>
            </div>

            <div class="form-group">
              <label>Kecamatan</label>
              <select name="kecamatan" id="kecamatan" required>
                <option value="Binjai Kota" <?= $row['kecamatan'] == 'Binjai Kota' ? 'selected' : '' ?>>Binjai Kota</option>
                <option value="Binjai Barat" <?= $row['kecamatan'] == 'Binjai Barat' ? 'selected' : '' ?>>Binjai Barat</option>
                <option value="Binjai Timur" <?= $row['kecamatan'] == 'Binjai Timur' ? 'selected' : '' ?>>Binjai Timur</option>
                <option value="Binjai Selatan" <?= $row['kecamatan'] == 'Binjai Selatan' ? 'selected' : '' ?>>Binjai Selatan</option>
                <option value="Binjai Utara" <?= $row['kecamatan'] == 'Binjai Utara' ? 'selected' : '' ?>>Binjai Utara</option>
              </select>
            </div>

            <div class="form-group">
              <label>Alamat</label>
              <textarea name="alamat" required><?php echo htmlspecialchars($row['alamat']); ?></textarea>
            </div>

            <div class="grid-koordinat">
              <div class="form-group">
                <label>Latitude</label>
                <input type="text" id="latitude" name="latitude" value="<?php echo $row['latitude']; ?>" required>
              </div>
              <div class="form-group">
                <label>Longitude</label>
                <input type="text" id="longitude" name="longitude" value="<?php echo $row['longitude']; ?>" required>
              </div>
            </div>

            <div class="form-group">
              <label>Foto Baru (Opsional)</label>
              <input type="file" name="foto" id="foto" accept="image/*">
              <div class="preview">
                <img id="previewImage" src="../uploads/<?php echo $row['foto']; ?>">
              </div>
            </div>

            <button type="submit" name="update" class="btn">
              Update Data
            </button>
          </div>

          <!-- KOLOM KANAN -->
          <div>
            <div id="map"></div>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    var latAwal = <?php echo $row['latitude'] ?: 3.6000; ?>;
    var lngAwal = <?php echo $row['longitude'] ?: 98.4854; ?>;

    var map = L.map('map').setView([latAwal, lngAwal], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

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

    var marker = L.marker([latAwal, lngAwal], {
      draggable: true
    }).addTo(map);

    marker.bindPopup('<b><?php echo htmlspecialchars($row['nama']); ?></b><br>📍 Lokasi Tempat Ibadah').openPopup();

    function updateKoordinat(lat, lng) {
      document.getElementById('latitude').value = lat.toFixed(6);
      document.getElementById('longitude').value = lng.toFixed(6);
    }

    marker.on('dragend', function() {
      let pos = marker.getLatLng();
      updateKoordinat(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
      let lat = e.latlng.lat;
      let lng = e.latlng.lng;
      marker.setLatLng([lat, lng]);
      updateKoordinat(lat, lng);
    });

    fetch('../data/binjai_polygon.geojson')
      .then(res => res.json())
      .then(data => {
        let polygonLayer = L.geoJSON(data, {
          style: function(feature) {
            return {
              color: getColor(feature.properties.name),
              fillColor: getColor(feature.properties.name),
              fillOpacity: 0.15,
              weight: 3
            }
          },
          onEachFeature: function(feature, layer) {
            layer.on({
              click: function() {
                document.getElementById('kecamatan').value = feature.properties.name;
                layer.bindPopup("<b>" + feature.properties.name + "</b><br>Kecamatan dipilih otomatis.").openPopup();
              },
              mouseover: function(e) {
                e.target.setStyle({
                  fillOpacity: 0.35
                });
              },
              mouseout: function(e) {
                polygonLayer.resetStyle(e.target);
              }
            });
          }
        }).addTo(map);
      });

    // Preview foto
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