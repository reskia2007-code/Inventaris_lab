<?php require 'config.php'; if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>
<h2>Halo, <?=$_SESSION['nama']?> (<?=$_SESSION['role']?>)</h2>
<a href="kategori.php">Kategori</a> | <a href="lokasi.php">Lokasi</a> | 
<a href="barang.php">Barang</a> | <a href="mutasi.php">Mutasi</a> | 
<a href="kerusakan.php">Kerusakan</a> | <a href="logout.php">Logout</a>
<hr>
<?php
echo "Total Barang: ".$conn->query("SELECT COUNT(*) c FROM barang")->fetch_assoc()['c']."<br>";
echo "Barang Rusak: ".$conn->query("SELECT COUNT(*) c FROM barang WHERE kondisi='Rusak'")->fetch_assoc()['c'];
?>