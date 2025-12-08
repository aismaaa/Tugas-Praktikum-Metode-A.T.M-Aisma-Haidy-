<?php
include 'koneksi.php';

// Validasi: pastikan ada id di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Silakan pilih data terlebih dahulu.');window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);

// Ambil data secara aman (prepared statement)
$query = "SELECT * FROM absensi_ukri WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan.');window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rincian Kehadiran - <?= htmlspecialchars($data['nama_mahasiswa']); ?></title>
    <style>
        body{font-family: Arial, sans-serif; background:#f7f7f7; padding:20px;}
        .card{background:#fff; max-width:800px; margin:auto; padding:20px; box-shadow:0 4px 10px rgba(0,0,0,0.08); border-radius:8px;}
        .row{display:flex; gap:20px; align-items:flex-start;}
        .foto{flex:0 0 220px; text-align:center;}
        .foto img{width:200px; height:200px; object-fit:cover; border-radius:8px; border:1px solid #ddd;}
        .info{flex:1;}
        .info h2{margin:0 0 8px 0;}
        .info p{margin:6px 0; color:#333;}
        .label{font-weight:600; color:#555;}
        .btn-back{display:inline-block; margin-top:14px; text-decoration:none; padding:8px 14px; background:#0b74de; color:#fff; border-radius:6px;}
        .muted{color:#666; font-size:14px;}
    </style>
</head>
<body>

<div class="card">
    <h1>Rincian Kehadiran</h1>
    <p class="muted">Detail absensi mahasiswa — periksa bukti dan informasinya di sini.</p>
    <hr>

    <div class="row">
        <div class="foto">
            <?php if(!empty($data['bukti_foto']) && file_exists('bukti/'.$data['bukti_foto'])): ?>
                <img src="bukti/<?= htmlspecialchars($data['bukti_foto']); ?>" alt="Bukti - <?= htmlspecialchars($data['nama_mahasiswa']); ?>">
            <?php else: ?>
                <div style="width:200px;height:200px;display:flex;align-items:center;justify-content:center;border:1px dashed #ccc;border-radius:8px;color:#999;">
                    Tidak ada foto
                </div>
            <?php endif; ?>
        </div>

        <div class="info">
            <h2><?= htmlspecialchars($data['nama_mahasiswa']); ?></h2>

            <p><span class="label">NPM:</span> <?= htmlspecialchars($data['npm']); ?></p>
            <p><span class="label">Kelas:</span> <?= htmlspecialchars($data['kelas']); ?></p>
            <p><span class="label">Status Kehadiran:</span>
                <?php
                    $s = $data['status_kehadiran'];
                    if ($s === 'Hadir') echo '<span style="color:green;font-weight:700;">Hadir</span>';
                    elseif ($s === 'Sakit') echo '<span style="color:#d9534f;font-weight:700;">Sakit</span>';
                    else echo '<span style="color:#f0ad4e;font-weight:700;">Izin</span>';
                ?>
            </p>

            <p><span class="label">Catatan:</span> --</p>

            <a class="btn-back" href="index.php">&larr; Kembali ke Daftar</a>
            <a style="margin-left:8px; text-decoration:none; padding:8px 12px; border-radius:6px; border:1px solid #ccc; color:#333;" href="edit.php?id=<?= $data['id']; ?>">Ubah Data</a>
        </div>
    </div>
</div>

</body>
</html>
