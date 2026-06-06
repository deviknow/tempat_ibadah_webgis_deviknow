// Inisialisasi peta
let map = L.map('map').setView([3.6000, 98.4854], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM contributors</a>'
}).addTo(map);

// Fungsi membuat icon marker warna-warni (Leaflet Color Markers)
function buatIcon(warna) {
  return new L.Icon({
    iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-${warna}.png`,
    shadowUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png',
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

// WARNA KECAMATAN
function getColor(kecamatan) {

  switch(kecamatan) {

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

// Variabel global
let geojsonLayer = null;
let chartAgama = null;
let dataUtama = null;

// Fungsi menampilkan data ke peta
function tampilkanData(data) {
  if (geojsonLayer) map.removeLayer(geojsonLayer);
  
  geojsonLayer = L.geoJSON(data, {
    pointToLayer: (feature, latlng) => {
      return L.marker(latlng, {
        icon: icons[feature.properties.jenis] || icons['Default'],
        riseOnHover: true
      });
    },
    onEachFeature: (feature, layer) => {
      let p = feature.properties;
     let fotoURL = p.foto && p.foto.trim() !== ""
? 'uploads/' + p.foto
: 'https://via.placeholder.com/300x140?text=Foto+Tidak+Tersedia';
      let popupContent = `
  <div class="popup-body">
    <img src="${fotoURL}" class="popup-img" alt="Foto ${p.nama || 'Tempat Ibadah'}">
    <h3>${p.nama || 'Tempat Ibadah'}</h3>
    <table>
      <tr>
        <td>Jenis</td>
        <td>: ${p.jenis || '-'}</td>
      </tr>
      <tr>
        <td>Agama</td>
        <td>: ${p.agama || '-'}</td>
      </tr>
      <tr>
        <td>Kec.</td>
        <td>: ${p.kecamatan || '-'}</td>
      </tr>
      <tr>
        <td>Alamat</td>
        <td>: ${p.alamat || '-'}</td>
      </tr>
    </table>
    <div class="popup-footer">
      <a target="_blank" href="https://www.google.com/maps/dir/?api=1&destination=${feature.geometry.coordinates[1]},${feature.geometry.coordinates[0]}" class="btn-rute">
        Rute ke Lokasi
      </a>
    </div>
  </div>
`;
      layer.bindPopup(popupContent);
      
      // Zoom smooth saat marker diklik
      layer.on('click', function() {
        let koordinat = layer.getLatLng();
        map.flyTo([koordinat.lat + 0.0005, koordinat.lng], 17, { duration: 1.5 });
      });
    }
  }).addTo(map);
  
  if (data.features && data.features.length > 0) {
    try {
      map.fitBounds(geojsonLayer.getBounds(), { padding: [50, 50] });
    } catch(e) { 
      console.warn("Bounds error", e); 
    }
  }
}

// Update statistik card
function updateStatistik(data) {
  if (!data || !data.features) return;
  const features = data.features;
  document.getElementById('totalSemua').innerText = features.length;
  document.getElementById('totalMasjid').innerText = features.filter(f => f.properties.jenis === 'Masjid').length;
  document.getElementById('totalGereja').innerText = features.filter(f => f.properties.jenis === 'Gereja').length;
  const lainnya = features.filter(f => !['Masjid', 'Gereja'].includes(f.properties.jenis)).length;
  document.getElementById('totalLainnya').innerText = lainnya;
}

// Update grafik batang agama
function updateChart(data) {
  if (!data || !data.features) return;
  const agamas = ['Islam', 'Kristen', 'Katolik', 'Buddha', 'Konghucu', 'Hindu'];
  const counts = agamas.map(ag => data.features.filter(f => f.properties.agama === ag).length);
  const ctx = document.getElementById('chartAgama').getContext('2d');
  if (chartAgama) chartAgama.destroy();
  chartAgama = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: agamas,
      datasets: [{
        label: 'Jumlah Tempat Ibadah',
        data: counts,
        backgroundColor: '#3b82f6',
        borderRadius: 8,
        barPercentage: 0.65
      }]
    },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        legend: { position: 'top' },
        tooltip: { callbacks: { label: (ctx) => `${ctx.raw} tempat` } }
      },
      scales: {
        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, title: { display: true, text: 'Jumlah' } },
        x: { title: { display: true, text: 'Agama' } }
      }
    }
  });
}

// Filter data berdasarkan input user
function filterData() {
  let jenis = document.getElementById('filterJenis').value;
  let agama = document.getElementById('filterAgama').value;
  let kecamatan = document.getElementById('filterKecamatan').value;
  let keyword = document.getElementById('searchInput').value.toLowerCase().trim();
  
  if (!dataUtama) return;
  
  let filtered = {
    type: "FeatureCollection",
    features: dataUtama.features.filter(f => {
      let p = f.properties;
      return (jenis === 'Semua' || p.jenis === jenis) &&
             (agama === 'Semua' || p.agama === agama) &&
             (kecamatan === 'Semua' || p.kecamatan === kecamatan) &&
             (keyword === "" || (p.nama && p.nama.toLowerCase().includes(keyword)));
    })
  };
  
  tampilkanData(filtered);
  updateStatistik(filtered);
  updateChart(filtered);
}

// Inisialisasi legenda peta
function initLegend() {

  let legend = L.control({ position: 'bottomright' });

  legend.onAdd = function() {

    let div = L.DomUtil.create('div', 'legend');

div.innerHTML = `

<strong>📍 Tempat Ibadah</strong><br>

<i class="legend-marker" style="background:green"></i> Masjid<br>

<i class="legend-marker" style="background:blue"></i> Gereja<br>

<i class="legend-marker" style="background:orange"></i> Vihara<br>

<i class="legend-marker" style="background:red"></i> Kelenteng<br>

<i class="legend-marker" style="background:purple"></i> Pura<br><br>


<strong>🗺️ Kecamatan</strong><br>

<i class="legend-polygon" style="background:#22c55e"></i> Binjai Barat<br>

<i class="legend-polygon" style="background:#ef4444"></i> Binjai Timur<br>

<i class="legend-polygon" style="background:#3b82f6"></i> Binjai Kota<br>

<i class="legend-polygon" style="background:#f59e0b"></i> Binjai Selatan<br>

<i class="legend-polygon" style="background:#8b5cf6"></i> Binjai Utara

`;

    return div;
  };

  legend.addTo(map);
}

// Load data dari server
function loadData() {
  fetch('ambil_data.php')
    .then(res => {
      if (!res.ok) throw new Error('Gagal mengambil data');
      return res.json();
    })
    .then(data => {
      dataUtama = data;
      tampilkanData(data);
      updateStatistik(data);
      updateChart(data);

      // Update hero section dengan total data
      const heroTotalTempat = document.getElementById('heroTotalTempat');
      if (heroTotalTempat) {
        heroTotalTempat.innerText = data.features.length;
      }

      // Set default dashboard tersembunyi (karena tidak ada filter aktif)
      document.getElementById('statistik-section').classList.add('active-show');
      document.getElementById('scrollHint').classList.add('active-flex');
    })
    .catch(err => {
      console.error('Error loading data:', err);
      // Tampilkan pesan error di peta (opsional)
      L.popup()
        .setLatLng([3.6, 98.4854])
        .setContent('⚠️ Gagal memuat data dari server. Pastikan ambil_data.php tersedia dan mengembalikan GeoJSON.')
        .openOn(map);
    });
}

// Event listener setelah DOM siap
document.addEventListener('DOMContentLoaded', () => {
  initLegend();  // tambahkan legenda ke peta
  loadData();

  // LOAD POLYGON BINJAI
  fetch('data/binjai_polygon.geojson')
    .then(res => {
      if (!res.ok) throw new Error('Polygon file not found');
      return res.json();
    })
    .then(data => {
      let polygonLayer = L.geoJSON(data, {
        style: function(feature) {

        return {
          color: getColor(feature.properties.name),
          fillColor: getColor(feature.properties.name),
          weight: 2,
          fillOpacity: 0
        };

      },
       onEachFeature: function(feature, layer) {

    // SAAT POLYGON DIKLIK
    layer.on('click', function() {

      let namaKecamatan = feature.properties.name;

      // isi otomatis select filter
      document.getElementById('filterKecamatan').value = namaKecamatan;

      // jalankan filter
      filterData();

      // zoom ke kecamatan
      map.fitBounds(layer.getBounds());

    })
    layer.on('mouseover', function(e) {

    e.target.setStyle({
        weight: 5,
        fillOpacity: 0.2
    });

});

layer.on('mouseout', function(e) {

    polygonLayer.resetStyle(e.target);

});
    ;

  }


    });
      polygonLayer.addTo(map);
      polygonLayer.bringToBack();
      console.log("Polygon berhasil dimuat");
    })
    .catch(err => {
      console.log("ERROR POLYGON:", err);
    });
  
  // Pasang event listener filter
  document.getElementById('filterJenis').addEventListener('change', filterData);
  document.getElementById('filterAgama').addEventListener('change', filterData);
  document.getElementById('filterKecamatan').addEventListener('change', filterData);
  document.getElementById('searchInput').addEventListener('keyup', filterData);
  
  // Smooth scroll hint: saat diklik, pindah ke statistik
  const hint = document.getElementById('scrollHint');
  if (hint) {
    hint.addEventListener('click', (e) => {
      e.preventDefault();
      const target = document.getElementById('statistik-section');
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  }
});