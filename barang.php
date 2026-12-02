<?php require 'config.php';
if(isset($_POST['add'])){
 $conn->query("INSERT INTO barang(kode_aset,nama_barang,kategori_id,lokasi_id,kondisi,tahun_pengadaan) VALUES('$_POST[kode]','$_POST[nama]',$_POST[kat],$_POST[lok],'$_POST[kond]','$_POST[tahun]')");
}
$barang=$conn->query("SELECT b.*,k.nama as kat, l.nama as lok FROM barang b JOIN kategori k ON b.kategori_id=k.id JOIN lokasi l ON b.lokasi_id=l.id");
$kat=$conn->query("SELECT * FROM kategori"); $lok=$conn->query("SELECT * FROM lokasi");
?>
<a href="index.php">Kembali</a><h3>Data Barang</h3>
<form method="POST">
<input name="kode" placeholder="Kode Aset Unik" required>
<input name="nama" placeholder="Nama Barang" required>
<select name="kat"><?php mysqli_data_seek($kat,0); while($r=$kat->fetch_assoc()) echo "<option value=$r[id]>$r[nama]</option>"; ?></select>
<select name="lok"><?php mysqli_data_seek($lok,0); while($r=$lok->fetch_assoc()) echo "<option value=$r[id]>$r[nama]</option>"; ?></select>
<select name="kond"><option>Baik</option><option>Rusak</option></select>
<input name="tahun" placeholder="2024" type="number" required>
<button name="add">Tambah</button>
</form>
<table border=1><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th>Tahun</th></tr>
<?php while($r=$barang->fetch_assoc()) echo "<tr><td>$r[kode_aset]</td><td>$r[nama_barang]</td><td>$r[kat]</td><td>$r[lok]</td><td>$r[kondisi]</td><td>$r[tahun_pengadaan]</td></tr>"; ?></table>