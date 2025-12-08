<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM absensi_ukri WHERE id=$id"));
?>

<h2>Perbarui Data Kehadiran</h2>

<form method="POST" action="proses_edit.php" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $data['id']; ?>">

Nama:<br>
<input type="text" name="nama" value="<?= $data['nama_mahasiswa']; ?>" required><br><br>

NPM:<br>
<input type="text" name="npm" value="<?= $data['npm']; ?>" required><br><br>

<label>Kelas:</label><br>
<input type="text" name="kelas" value="<?= $data['kelas']; ?>" required><br><br>


Status Kehadiran:<br>
<input type="radio" name="status" value="Hadir" <?= $data['status_kehadiran']=="Hadir"?"checked":""; ?>> Hadir
<input type="radio" name="status" value="Sakit" <?= $data['status_kehadiran']=="Sakit"?"checked":""; ?>> Sakit
<input type="radio" name="status" value="Izin" <?= $data['status_kehadiran']=="Izin"?"checked":""; ?>> Izin
<br><br>

Foto sebelumnya:<br>
<img src="bukti/<?= $data['bukti_foto']; ?>" width="100"><br><br>

Ganti Foto: <input type="file" name="bukti"><br><br>

<button type="submit">Simpan perubahan</button>
</form>
