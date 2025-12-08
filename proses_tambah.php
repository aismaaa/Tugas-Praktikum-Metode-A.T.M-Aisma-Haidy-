<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$npm    = $_POST['npm'];
$kelas  = $_POST['kelas'];
$status = $_POST['status'];
$file = str_replace(" ", "_", $_FILES['bukti']['name']);
$tmp    = $_FILES['bukti']['tmp_name'];

// validasi ekstensi file
$ekstensi = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$boleh = array('png','jpg','jpeg');

// jika ekstensi tidak sesuai
if(!in_array($ekstensi, $boleh)){
    echo "<script>alert('File harus berupa gambar (png, jpg, jpeg, gif, webp, bmp)');window.location='tambah.php';</script>";
    exit;
}

// validasi tipe file (anti file virus rename)
$tipe = $_FILES['bukti']['type'];
if(strpos($tipe, 'image') === false){
    echo "<script>alert('File bukan gambar valid!');window.location='tambah.php';</script>";
    exit;
}

// rename file agar unik
$acak = rand(1,999);
$nama_bukti = $acak.'-'.$file;

// upload file ke folder bukti/
move_uploaded_file($tmp, 'bukti/'.$nama_bukti);

// simpan ke database
$stmt = $koneksi->prepare("INSERT INTO absensi_ukri (nama_mahasiswa,npm,kelas,status_kehadiran,bukti_foto) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $nama, $npm, $kelas, $status, $nama_bukti);
$stmt->execute();

echo "<script>alert('Data berhasil disimpan');window.location='index.php'</script>";
?>
