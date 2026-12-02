<?php
$conn = new mysqli("localhost","root","","inventaris_lab");
if($conn->connect_error) die("Koneksi Gagal");
session_start();
?>
