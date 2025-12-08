<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT bukti_foto FROM absensi_ukri WHERE id=$id"));
unlink("bukti/".$data['bukti_foto']);

mysqli_query($koneksi,"DELETE FROM absensi_ukri WHERE id=$id");

echo "<script>alert('Data berhasil dihapus');window.location='index.php'</script>";
?>
