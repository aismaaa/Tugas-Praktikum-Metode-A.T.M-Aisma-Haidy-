<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama'];
$npm    = $_POST['npm'];
$kelas  = $_POST['kelas'];
$status = $_POST['status'];
$file = str_replace(" ", "_", $_FILES['bukti']['name']);

if($file != ""){
    $tmp    = $_FILES['bukti']['tmp_name'];

    // Validasi ekstensi file
    $ekstensi = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $boleh = array('png','jpg','jpeg');

    if(!in_array($ekstensi, $boleh)){
        echo "<script>alert('File harus berupa gambar (png, jpg, jpeg, gif, webp, bmp)');window.location='edit.php?id=$id';</script>";
        exit;
    }

    // Validasi tipe file (anti virus rename gambar)
    $tipe = $_FILES['bukti']['type'];
    if(strpos($tipe, 'image') === false){
        echo "<script>alert('File bukan gambar valid!');window.location='edit.php?id=$id';</script>";
        exit;
    }

    // Rename file agar unik
    $acak = rand(1,999);
    $nama_bukti = $acak.'-'.$file;

    move_uploaded_file($tmp, 'bukti/'.$nama_bukti);

    $stmt = $koneksi->prepare("UPDATE absensi_ukri SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?, bukti_foto=? WHERE id=?");
    $stmt->bind_param("sssssi", $nama, $npm, $kelas, $status, $nama_bukti, $id);

} else {
    // Jika foto tidak diubah
    $stmt = $koneksi->prepare("UPDATE absensi_ukri SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama, $npm, $kelas, $status, $id);
}

$stmt->execute();
echo "<script>alert('Update berhasil');window.location='index.php'</script>";
?>
