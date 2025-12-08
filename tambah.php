<!DOCTYPE html>
<html>
<head>
<title>Tambah Absensi</title>
</head>
<body>

<h2>Input Kehadiran Mahasiswa</h2>

<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
    
    Nama Mahasiswa:<br>
    <input type="text" name="nama" required><br><br>

    NPM:<br>
    <input type="text" name="npm" required><br><br>

    <label>Kelas:</label><br>
    <input type="text" name="kelas" placeholder="contoh: A1 / B2 / C3" required><br><br>


    Status Kehadiran:<br>
    <input type="radio" name="status" value="Hadir" required> Hadir
    <input type="radio" name="status" value="Sakit"> Sakit
    <input type="radio" name="status" value="Izin"> Izin
    <br><br>

    Bukti Kehadiran:<br>
    <input type="file" name="bukti" required><br><br>

    <button type="submit">Simpan data</button>
</form>

</body>
</html>
