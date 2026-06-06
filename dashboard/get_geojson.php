<?php
header('Content-Type: application/json');
require __DIR__ . '/../config/koneksi.php';

// Query untuk mengambil data dari PostgreSQL dengan ST_X dan ST_Y untuk ekstrak koordinat
$query = "SELECT id, nama, jenis, agama, alamat, kecamatan, foto, 
          ST_X(geom) as longitude, ST_Y(geom) as latitude 
          FROM tempat_ibadah ORDER BY id DESC";

$result = pg_query($conn, $query);

if (!$result) {
    echo json_encode(['error' => 'Query gagal: ' . pg_last_error($conn)]);
    exit;
}

$features = [];

while ($row = pg_fetch_assoc($result)) {
    $features[] = [
        'type' => 'Feature',
        'geometry' => [
            'type' => 'Point',
            'coordinates' => [(float)$row['longitude'], (float)$row['latitude']]
        ],
        'properties' => [
            'id' => $row['id'],
            'nama' => $row['nama'],
            'jenis' => $row['jenis'],
            'agama' => $row['agama'],
            'alamat' => $row['alamat'],
            'kecamatan' => $row['kecamatan'],
            'foto' => $row['foto']
        ]
    ];
}

echo json_encode(['type' => 'FeatureCollection', 'features' => $features]);
