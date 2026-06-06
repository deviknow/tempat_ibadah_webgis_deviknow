<?php

session_start();

require __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}

$id = $_GET['id'];

// Query DELETE untuk PostgreSQL
$query = pg_query($conn, "DELETE FROM tempat_ibadah WHERE id = $id");

if ($query) {
  echo "
    <script>
        alert('Data berhasil dihapus!');
        window.location='index.php';
    </script>
    ";
} else {
  echo "
    <script>
        alert('Data gagal dihapus! Error: " . pg_last_error($conn) . "');
        window.location='index.php';
    </script>
    ";
}
