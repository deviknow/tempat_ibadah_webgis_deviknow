<?php

include 'config/koneksi.php';

// Query untuk PostgreSQL dengan ST_X dan ST_Y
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
        "type" => "Feature",
        "properties" => [
            "id" => $row['id'],
            "nama" => $row['nama'],
            "jenis" => $row['jenis'],
            "agama" => $row['agama'],
            "alamat" => $row['alamat'],
            "kecamatan" => $row['kecamatan'],
            "foto" => $row['foto'] ?? null
        ],
        "geometry" => [
            "type" => "Point",
            "coordinates" => [
                (float)$row['longitude'],  // longitude dulu (98.xx)
                (float)$row['latitude']     // latitude kedua (3.xx)
            ]
        ]
    ];
}

$geojson = [
    "type" => "FeatureCollection",
    "features" => $features
];

header('Content-Type: application/json');
echo json_encode($geojson);
?>