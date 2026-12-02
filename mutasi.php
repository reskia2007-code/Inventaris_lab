<?php require 'config.php';
if(isset($_POST['mutasi'])){
 $asal = $conn->query("SELECT lokasi_id FROM barang WHERE id=$_POST[barang]")->fetch_assoc()['lokasi_id'];
 $conn->query("INSERT INTO mutasi(barang_id,lokasi_asal,lokasi_tujuan,alasan,pencatat_id) VALUES($_POST[barang],$asal,$_POST[tujuan],'$_POST[alasan]',$_SESSION[user_id])");
 $conn->query("UPDATE barang SET lokasi_id=$_POST[tujuan] WHERE id=$_POST[barang]");
}
$barang=$conn->query("SELECT * FROM barang"); $lok=$conn->query("SELECT * FROM lokasi");
$riwayat=$conn->query("SELECT m.*, b.kode_aset, u.nama FROM mutasi m JOIN barang b ON m.barang_id=b.id JOIN users u ON m.pencatat_id=u.id ORDER BY m.id DESC");
?>
<a href="index.php">Kembali</a><h3>Mutasi Barang</h3>
<form method="POST">
<select name="barang"><?php while($r=$barang->fetch_assoc()) echo "<option value=$r[id]>$r[kode_aset] - $r[nama_barang]</option>"; ?></select>
<select name="tujuan"><?php mysqli_data_seek($lok,0); while($r=$lok->fetch_assoc()) echo "<option value=$r[id]>$r[nama]</option>"; ?></select>
<input name="alasan" placeholder="Alasan pindah" required><button name="mutasi">Pindahkan</button>
</form>
<h4>Riwayat</h4><table border=1><tr><th>Barang</th><th>Asal->Tujuan</th><th>Alasan</th><th>Pencatat</th></tr>
<?php while($r=$riwayat->fetch_assoc()) echo "<tr><td>$r[kode_aset]</td><td>$r[lokasi_asal] -> $r[lokasi_tujuan]</td><td>$r[alasan]</td><td>$r[nama]</td></tr>"; ?></table>