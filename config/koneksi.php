<?php
$host = "localhost";
$port = "5433";
$dbname = "db_gis_binjai";
$user = "postgres";
$pass = "123huruf";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");

if (!$conn) {
    die("Gagal connect ke database. Cek password PostgreSQL!");
}
