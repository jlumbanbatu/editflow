<?php
include 'koneksi.php';

$pesan_sukses = "";

if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $wa = htmlspecialchars($_POST['wa']);
    $paket = $_POST['paket'];
    $link = htmlspecialchars($_POST['link']);
    $catatan = htmlspecialchars($_POST['catatan']);

    $id_order = "ORD-" . rand(1000, 9999);
    $tgl = date('Y-m-d');

    $query = "INSERT INTO tb_pesanan (id_order, nama_klien, no_wa, link_bahan, catatan, tgl_order, id_paket) 
              VALUES ('$id_order', '$nama', '$wa', '$link', '$catatan', '$tgl', '$paket')";

    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Pesanan Berhasil! ID Order Anda: <strong>$id_order</strong>.<br>Simpan ID ini untuk cek status.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EditFlow - Order Jasa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>EDITFLOW</h1>
        <nav>
            <a href="index.php">Order Baru</a>
            <a href="status.php">Cek Status</a>
            <a href="admin.php">Admin</a>
        </nav>
    </header>

    <?php if ($pesan_sukses): ?>
        <div class="alert"><?= $pesan_sukses; ?></div>
    <?php endif; ?>

    <h2>Form Pemesanan</h2>
    <form action="" method="POST" onsubmit="return confirm('Kirim pesanan ini?');">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required placeholder="Masukkan nama Anda">
        </div>

        <div class="form-group">
            <label>Nomor WhatsApp</label>
            <input type="number" name="wa" required placeholder="08xxxxx">
        </div>

        <div class="form-group">
            <label>Pilih Paket</label>
            <select name="paket" required>
                <option value="">-- Pilih Layanan --</option>
                <?php
                $q_paket = mysqli_query($conn, "SELECT * FROM tb_paket");
                while ($row = mysqli_fetch_assoc($q_paket)) {
                    echo "<option value='" . $row['id_paket'] . "'>" . $row['nama_paket'] . " - Rp " . number_format($row['harga']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Link Bahan (Google Drive/Dropbox)</label>
            <input type="text" name="link" required placeholder="Paste link folder di sini">
        </div>

        <div class="form-group">
            <label>Catatan Tambahan / Brief</label>
            <textarea name="catatan" rows="3" placeholder="Lagu ingin sedih, color grading warm..."></textarea>
        </div>

        <button type="submit" name="submit">Kirim Pesanan</button>
    </form>
</div>

<script src="script.js"></script>
</body>
</html>