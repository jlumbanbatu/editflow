<?php
include 'koneksi.php';

if (isset($_POST['update_status'])) {
    $id_order = $_POST['id_order'];
    $status_baru = $_POST['status_baru'];
    mysqli_query($conn, "UPDATE tb_pesanan SET status='$status_baru' WHERE id_order='$id_order'");
}

$q_income = mysqli_query($conn, "SELECT SUM(harga) as total FROM tb_pesanan 
                                 JOIN tb_paket ON tb_pesanan.id_paket = tb_paket.id_paket 
                                 WHERE status='Selesai'");
$income = mysqli_fetch_assoc($q_income);

$query = "SELECT * FROM tb_pesanan 
          JOIN tb_paket ON tb_pesanan.id_paket = tb_paket.id_paket 
          ORDER BY tgl_order DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - EditFlow</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width: 1000px;">
    <header>
        <h1>DASHBOARD ADMIN</h1>
        <nav>
            <a href="index.php">Halaman Depan</a>
        </nav>
    </header>

    <div class="card">
        <h3>Total Pendapatan (Status Selesai):</h3>
        <h2 style="color: #00e676;">Rp <?= number_format($income['total']); ?></h2>
    </div>

    <h3>Daftar Pesanan Masuk</h3>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Klien</th>
                    <th>Paket</th>
                    <th>Link Bahan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['id_order']; ?><br><small><?= $row['tgl_order']; ?></small></td>
                    <td><?= $row['nama_klien']; ?><br><small><?= $row['no_wa']; ?></small></td>
                    <td><?= $row['nama_paket']; ?></td>
                    <td><a href="https://<?= $row['link_bahan']; ?>" target="_blank" style="color:#bb86fc;">Buka Link</a></td>
                    <td><span class="badge badge-<?= $row['status']; ?>"><?= $row['status']; ?></span></td>
                    <td>
                        <form action="" method="POST">
                            <input type="hidden" name="id_order" value="<?= $row['id_order']; ?>">
                            <select name="status_baru" onchange="this.form.submit()" style="padding:5px; width:auto; font-size:12px;">
                                <option value="Pending" <?= ($row['status']=='Pending')?'selected':''; ?>>Pending</option>
                                <option value="Proses" <?= ($row['status']=='Proses')?'selected':''; ?>>Proses</option>
                                <option value="Revisi" <?= ($row['status']=='Revisi')?'selected':''; ?>>Revisi</option>
                                <option value="Selesai" <?= ($row['status']=='Selesai')?'selected':''; ?>>Selesai</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>