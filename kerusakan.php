<?php require 'config.php';
if(isset($_POST['lapor'])){
 $conn->query("INSERT INTO kerusakan(barang_id,pelapor_id,deskripsi_kerusakan) VALUES($_POST[barang],$_SESSION[user_id],'$_POST[desk]')");
 $conn->query("UPDATE barang SET kondisi='Rusak' WHERE id=$_POST[barang]");
}
if(isset($_POST['update']) && $_SESSION['role']=='admin'){
 $conn->query("UPDATE kerusakan SET status='$_POST[status]' WHERE id=$_POST[id]");
 if($_POST['status']=='Selesai') $conn->query("UPDATE barang SET kondisi='Baik' WHERE id=(SELECT barang_id FROM kerusakan WHERE id=$_POST[id])");
}
$barang=$conn->query("SELECT * FROM barang"); 
$data=$conn->query("SELECT k.*, b.kode_aset, b.nama_barang FROM kerusakan k JOIN barang b ON k.barang_id=b.id ORDER BY k.id DESC");
?>
<a href="index.php">Kembali</a><h3>Laporan Kerusakan</h3>
<?php if($_SESSION['role']=='laboran'){ ?>
<form method="POST"><select name="barang"><?php while($r=$barang->fetch_assoc()) echo "<option value=$r[id]>$r[kode_aset]</option>"; ?></select><input name="desk" placeholder="Deskripsi rusak" required><button name="lapor">Lapor Rusak</button></form>
<?php } ?>
<table border=1><tr><th>Barang</th><th>Deskripsi</th><th>Status</th><?php if($_SESSION['role']=='admin') echo "<th>Aksi Admin</th>"; ?></tr>
<?php while($r=$data->fetch_assoc()){
 echo "<tr><td>$r[kode_aset]</td><td>$r[deskripsi_kerusakan]</td><td>$r[status]</td>";
 if($_SESSION['role']=='admin') echo "<td><form method=POST><input type=hidden name=id value=$r[id]><select name=status><option>Dilaporkan</option><option>Diproses</option><option>Selesai</option></select><button name=update>Update</button></form></td>";
 echo "</tr>";
} ?></table>