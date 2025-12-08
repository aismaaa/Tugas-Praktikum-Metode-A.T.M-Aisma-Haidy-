<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Absensi UKRI</title>
<style>
table{border-collapse:collapse;width:100%;}
th,td{border:1px solid #ccc;padding:8px;text-align:center;}
th{background:#eee;}
</style>
</head>
<body>

<h2>Daftar Absensi UKRI</h2>
<a href="tambah.php">+ Tambahkan Absensi Baru</a><br><br>

<table>
<tr>
    <th>No</th>
    <th>NPM</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Status</th>
    <th>Bukti Foto</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM absensi_ukri ORDER BY id DESC");
while($row = mysqli_fetch_assoc($query)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['npm']; ?></td>
    <td><?= $row['nama_mahasiswa']; ?></td>
    <td><?= $row['kelas']; ?></td>
    <td><?= $row['status_kehadiran']; ?></td>
    <td><img src="bukti/<?= $row['bukti_foto']; ?>" width="80"></td>
    <td>
        <a href="detail.php?id=<?= $row['id']; ?>">Detail</a> |
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus data?')">Hapus Data</a>
    </td>
</tr>
<?php } ?>

</table>
</body>
</html>
