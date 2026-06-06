<?php
session_start();
require __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}

// Menentukan halaman yang aktif (default: data)
$page = isset($_GET['page']) ? $_GET['page'] : 'data';

// Ambil data untuk tabel (halaman data) - PAKAI POSTGRESQL
$query = "SELECT * FROM tempat_ibadah ORDER BY id DESC";
$result = pg_query($conn, $query);
if (!$result) {
  die("Query gagal: " . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - WebGIS Binjai</title>
  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <!-- Chart.js (opsional jika ingin statistik) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- css sidebar -->
  <link rel="stylesheet" href="assets/css/dashboard.css">
  <style>
    /* ========== GLOBAL & VARIABEL ========== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
    }

    body {
      background: linear-gradient(145deg, #eef2f9 0%, #e2e8f0 100%);
      display: flex;
      min-height: 100vh;
    }

    @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap');

    /* ========== MAIN CONTENT ========== */
    .main-content {
      margin-left: 280px;
      flex: 1;
      padding: 1.5rem 2rem;
      width: calc(100% - 280px);
    }

    /* Card & Tabel */
    .card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(4px);
      border-radius: 28px;
      box-shadow: 0 20px 35px -12px rgba(0, 0, 0, 0.1);
      padding: 1.8rem 2rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #0f172a;
      border-left: 5px solid #3b82f6;
      padding-left: 1rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(95deg, #0f172a, #1e293b);
      color: white;
      padding: 0.6rem 1.2rem;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.85rem;
      transition: 0.2s;
      margin-top: 0.5rem;
      border: none;
      cursor: pointer;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
    }

    .table-wrapper {
      overflow-x: auto;
      border-radius: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.85rem;
      background: white;
      border-radius: 20px;
    }

    table th {
      background: #0f172a;
      color: white;
      padding: 0.8rem 1rem;
      text-align: left;
    }

    table td {
      padding: 0.7rem 1rem;
      border-bottom: 1px solid #e9edf2;
    }

    tr:hover td {
      background: #f8fafc;
    }

    .aksi a {
      display: inline-block;
      padding: 0.2rem 0.8rem;
      border-radius: 30px;
      font-size: 0.75rem;
      font-weight: 600;
      margin-right: 6px;
      text-decoration: none;
    }

    .aksi a:first-child {
      background: #eef2ff;
      color: #2563eb;
    }

    .aksi a:last-child {
      background: #fee2e2;
      color: #dc2626;
    }

    .map-container {
      height: 70vh;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 10px 25px -8px rgba(0, 0, 0, 0.2);
      margin-top: 1rem;
    }

    #adminMap {
      height: 100%;
      width: 100%;
    }

    /* Legenda Polygon */
    .legend-polygon {
      background: white;
      padding: 10px 15px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      font-size: 12px;
      line-height: 20px;
    }

    .legend-polygon span {
      display: inline-block;
      width: 20px;
      height: 12px;
      margin-right: 6px;
      border-radius: 2px;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 80px;
        overflow-x: hidden;
      }

      .sidebar-header h2,
      .sidebar-header p,
      .sidebar-menu a span,
      .sidebar-footer a span {
        display: none;
      }

      .sidebar-menu a i {
        margin: 0 auto;
      }

      .main-content {
        margin-left: 80px;
        width: calc(100% - 80px);
        padding: 1rem;
      }
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    <?php if ($page == 'data') : ?>
      <!-- HALAMAN DATA (CRUD + TABEL) -->
      <div class="card">
        <h3><i class="fa-solid fa-address-card"></i> Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin']); ?></h3>
        <p style="margin-bottom: 1rem;">Kelola data tempat ibadah Kota Binjai dengan mudah.</p>
        <a href="tambah.php" class="btn"><i class="fa-solid fa-plus"></i> Tambah Data Baru</a>
      </div>

      <div class="card">
        <h3><i class="fa-solid fa-table-list"></i> Daftar Tempat Ibadah</h3>
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Agama</th>
                <th>Kecamatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($row = pg_fetch_assoc($result)) : ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($row['nama']); ?></td>
                  <td><?= $row['jenis']; ?></td>
                  <td><?= $row['agama']; ?></td>
                  <td><?= $row['kecamatan']; ?></td>
                  <td class="aksi">
                    <a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                    <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>
              <?php if (pg_num_rows($result) == 0): ?>
                <tr>
                  <td colspan="6" style="text-align:center;">Belum ada data. </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php elseif ($page == 'map') : ?>
      <!-- HALAMAN PETA INTERAKTIF UNTUK ADMIN -->
      <div class="card" style="padding: 1rem 1.5rem;">
        <h3><i class="fa-solid fa-earth-asia"></i> Peta Persebaran Tempat Ibadah</h3>
        <p style="margin-bottom: 0.5rem;">📌 Klik polygon kecamatan untuk memilih kecamatan otomatis | 📍 Klik marker untuk detail</p>
      </div>
      <div class="map-container">
        <div id="adminMap"></div>
      </div>

      <script>
        // Fungsi membuat ikon marker berwarna
        function buatIcon(warna) {
          return L.icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-${warna}.png`,
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
          });
        }

        const icons = {
          'Masjid': buatIcon('green'),
          'Gereja': buatIcon('blue'),
          'Vihara': buatIcon('orange'),
          'Kelenteng': buatIcon('red'),
          'Pura': buatIcon('violet'),
          'Default': buatIcon('black')
        };

        // Warna untuk setiap kecamatan
        function getWarnaKecamatan(kecamatan) {
          switch (kecamatan) {
            case "Binjai Kota":
              return "#3b82f6"; // Biru
            case "Binjai Barat":
              return "#22c55e"; // Hijau
            case "Binjai Timur":
              return "#ef4444"; // Merah
            case "Binjai Selatan":
              return "#f59e0b"; // Kuning/Oranye
            case "Binjai Utara":
              return "#8b5cf6"; // Ungu
            default:
              return "#94a3b8"; // Abu-abu
          }
        }

        // Inisialisasi peta
        var map = L.map('adminMap').setView([3.6000, 98.4854], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM contributors</a>'
        }).addTo(map);

        // Variabel untuk menyimpan layer polygon
        var polygonLayer;

        // LOAD POLYGON BINJAI dengan warna per kecamatan
        fetch('../data/binjai_polygon.geojson')
          .then(res => {
            if (!res.ok) throw new Error('File polygon tidak ditemukan');
            return res.json();
          })
          .then(data => {
            polygonLayer = L.geoJSON(data, {
              style: function(feature) {
                var kecamatan = feature.properties.name || feature.properties.kecamatan;
                return {
                  color: getWarnaKecamatan(kecamatan),
                  weight: 3,
                  fillColor: getWarnaKecamatan(kecamatan),
                  fillOpacity: 0.25
                };
              },
              onEachFeature: function(feature, layer) {
                var kecamatan = feature.properties.name || feature.properties.kecamatan;

                // Tooltip saat hover
                layer.bindTooltip(kecamatan, {
                  sticky: true
                });

                // Event klik polygon
                layer.on('click', function() {
                  // Pemberitahuan kecamatan dipilih
                  layer.bindPopup("<b>" + kecamatan + "</b><br>📍 Kecamatan ini dipilih").openPopup();

                  // Zoom ke kecamatan yang diklik
                  map.fitBounds(layer.getBounds());
                });

                // Hover effect
                layer.on('mouseover', function(e) {
                  e.target.setStyle({
                    fillOpacity: 0.5,
                    weight: 4
                  });
                });

                layer.on('mouseout', function(e) {
                  polygonLayer.resetStyle(e.target);
                  e.target.setStyle({
                    fillOpacity: 0.25
                  });
                });
              }
            }).addTo(map);

            // Sesuaikan peta dengan batas polygon
            map.fitBounds(polygonLayer.getBounds());
            console.log('Polygon berhasil dimuat');
          })
          .catch(err => {
            console.error('Error polygon:', err);
            // Tampilkan notifikasi error
            L.popup()
              .setLatLng([3.6, 98.4854])
              .setContent('⚠️ File polygon tidak ditemukan. Pastikan file binjai_polygon.geojson ada di folder data/')
              .openOn(map);
          });

        // Ambil data dari ambil_data.php
        fetch('../ambil_data.php')
          .then(response => {
            if (!response.ok) {
              throw new Error('HTTP error ' + response.status);
            }
            return response.json();
          })
          .then(data => {
            if (!data.features || data.features.length === 0) {
              console.warn('Tidak ada data ditemukan');
              L.popup()
                .setLatLng([3.6, 98.4854])
                .setContent('Belum ada data tempat ibadah yang tersimpan.')
                .openOn(map);
              return;
            }

            // Tambahkan semua marker ke peta
            L.geoJSON(data, {
              pointToLayer: (feature, latlng) => {
                let jenis = feature.properties.jenis;
                return L.marker(latlng, {
                  icon: icons[jenis] || icons['Default'],
                  riseOnHover: true
                });
              },
              onEachFeature: (feature, layer) => {
                let p = feature.properties;
                let fotoURL = p.foto && p.foto.trim() !== "" ? '../uploads/' + p.foto : 'https://via.placeholder.com/300x140?text=Foto+Tidak+Tersedia';
                let popupContent = `
                  <div style="min-width:220px; max-width:280px;">
                    <img src="${fotoURL}" width="100%" style="border-radius:8px; margin-bottom:8px; height:120px; object-fit:cover;">
                    <b style="font-size:14px;">${p.nama || 'Tempat Ibadah'}</b><br>
                    <small>🏷️ ${p.jenis || '-'} | 🕊️ ${p.agama || '-'}</small><br>
                    <i>🗺️ ${p.kecamatan || '-'}</i><br>
                    <hr style="margin:8px 0;">
                    <small>📍 ${p.alamat || '-'}</small><br>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${feature.geometry.coordinates[1]},${feature.geometry.coordinates[0]}" target="_blank" style="display:inline-block; margin-top:8px; background:#0f172a; color:white; padding:6px 12px; border-radius:20px; text-decoration:none; font-size:12px;">🚗 Rute ke sini</a>
                  </div>
                `;
                layer.bindPopup(popupContent);
              }
            }).addTo(map);
          })
          .catch(err => {
            console.error('Gagal memuat data peta:', err);
            L.popup()
              .setLatLng([3.6, 98.4854])
              .setContent('⚠️ Gagal memuat data dari server.')
              .openOn(map);
          });

        // Tambahkan Legenda Polygon
        var legend = L.control({
          position: 'bottomright'
        });
        legend.onAdd = function() {
          var div = L.DomUtil.create('div', 'legend-polygon');
          div.innerHTML = '<strong>🗺️ LEGENDA KECAMATAN</strong><br>' +
            '<span style="background:#3b82f6;"></span> Binjai Kota<br>' +
            '<span style="background:#22c55e;"></span> Binjai Barat<br>' +
            '<span style="background:#ef4444;"></span> Binjai Timur<br>' +
            '<span style="background:#f59e0b;"></span> Binjai Selatan<br>' +
            '<span style="background:#8b5cf6;"></span> Binjai Utara<br>' +
            '<hr style="margin:8px 0;">' +
            '<strong>📍 MARKER</strong><br>' +
            '<i style="background:green; display:inline-block; width:12px; height:12px; border-radius:50%;"></i> Masjid<br>' +
            '<i style="background:blue; display:inline-block; width:12px; height:12px; border-radius:50%;"></i> Gereja<br>' +
            '<i style="background:orange; display:inline-block; width:12px; height:12px; border-radius:50%;"></i> Vihara<br>' +
            '<i style="background:red; display:inline-block; width:12px; height:12px; border-radius:50%;"></i> Kelenteng<br>' +
            '<i style="background:purple; display:inline-block; width:12px; height:12px; border-radius:50%;"></i> Pura';
          return div;
        };
        legend.addTo(map);
      </script>
    <?php endif; ?>
  </div>

</body>

</html>