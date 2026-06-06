<?php
$current_page = basename($_SERVER['PHP_SELF']);
if (strpos($current_page, 'tambah') !== false) $active = 'tambah';
elseif (strpos($current_page, 'edit') !== false) $active = 'edit';
else $active = $_GET['page'] ?? 'data';
?>
<div class="sidebar">
  <div class="sidebar-header">
    <h2><i class="fa-solid fa-map-location-dot"></i> <span>Admin Binjai</span></h2>
  </div>
  <div class="sidebar-menu">
    <a href="index.php?page=data" class="<?= $active == 'data' ? 'active' : '' ?>">
      <i class="fa-solid fa-database"></i> <span>Data Tempat Ibadah</span>
    </a>
    <a href="index.php?page=map" class="<?= $active == 'map' ? 'active' : '' ?>">
      <i class="fa-solid fa-map"></i> <span>Peta Persebaran</span>
    </a>
    <a href="tambah.php" class="<?= $active == 'tambah' ? 'active' : '' ?>">
      <i class="fa-solid fa-plus-circle"></i> <span>Tambah Data</span>
    </a>
  </div>
  <div class="sidebar-footer">
    <a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> <span>Logout</span></a>
  </div>
</div>