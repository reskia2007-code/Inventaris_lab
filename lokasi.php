<?php require 'config.php'; if($_SESSION['role']!='admin') die("Khusus admin");
if(isset($_POST['add'])) $conn->query("INSERT INTO lokasi(nama) VALUES('$_POST[nama]')");
$data=$conn->query("SELECT * FROM lokasi");
?>
<a href="index.php">Kembali</a><h3>Kelola Lokasi</h3>
<form method="POST"><input name="nama" placeholder="Lab 1 / Lab 2 / Gudang" required><button name="add">Tambah</button></form>
<ul><?php while($r=$data->fetch_assoc()) echo "<li>$r[nama]</li>"; ?></ul>