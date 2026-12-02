<?php require 'config.php'; if($_SESSION['role']!='admin') die("Khusus admin");
if(isset($_POST['add'])) $conn->query("INSERT INTO kategori(nama) VALUES('$_POST[nama]')");
$data=$conn->query("SELECT * FROM kategori");
?>
<a href="index.php">Kembali</a><h3>Kelola Kategori</h3>
<form method="POST"><input name="nama" placeholder="PC / Monitor / Proyektor" required><button name="add">Tambah</button></form>
<ul><?php while($r=$data->fetch_assoc()) echo "<li>$r[nama]</li>"; ?></ul>