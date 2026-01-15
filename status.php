<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - EditFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>EDITFLOW</h1>
        <nav>
            <a href="index.php">Order Baru</a>
            <a href="status.php">Cek Status</a>
        </nav>
    </header>

    <h2>Lacak Pesanan</h2>
    <form action="" method="GET">
        <div class="form-group">
            <label>Masukkan ID Order</label>
            <input type="text" name="id" placeholder="Contoh: ORD-1234" required>
        </div>
        <button type="submit">Cek Sekarang</button>
    </form>

    <br>

    <?php
    if (isset($_GET['id'])) {
        $id = mysqli_real_escape_string($conn, $_GET['id']);

        $query = "SELECT * FROM tb_pesanan 
                  JOIN tb_paket ON tb_pesanan.id_paket = tb_paket.id_paket 
                  WHERE id_order = '$id'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $data = mysqli_fetch_assoc($result);
            ?>
            
            <div class="card">
                <h3>Hasil Pencarian: <?= $data['id_order']; ?></h3>
                <p><strong>Nama Klien:</strong> <?= $data['nama_klien']; ?></p>
                <p><strong>Paket:</strong> <?= $data['nama_paket']; ?></p>
                <p><strong>Tanggal Order:</strong> <?= $data['tgl_order']; ?></p>
                <p><strong>Status Saat Ini:</strong> 
                   <span class="badge badge-<?= $data['status']; ?>"><?= $data['status']; ?></span>
                </p>
                
                <?php if($data['status'] == 'Selesai'): ?>
                    <p style="margin-top:10px; color:#00e676;">
                        <strong>Video Selesai!</strong> Silahkan cek WhatsApp Anda, admin telah mengirimkan link hasil.
                    </p>
                <?php endif; ?>
            </div>

            <?php
        } else {
            echo "<div class='alert' style='background:#ff5252; color:white;'>ID Order tidak ditemukan.</div>";
        }
    }
    ?>
</div>

</body>
</html>