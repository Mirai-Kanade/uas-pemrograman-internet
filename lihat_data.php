<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Profil Sponsor</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3 class="mb-4">Data Tabel <code>profil</code> — Database <code>sponsor</code></h3>

    <?php
    require_once "includes/koneksi.php";

    $query = "SELECT * FROM profil ORDER BY id DESC";
    $hasil = mysqli_query($koneksi, $query);
    ?>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama Bisnis</th>
                <th>Nama Depan</th>
                <th>Nama Belakang</th>
                <th>Email</th>
                <th>Kode Area</th>
                <th>Nomor Telepon</th>
                <th>Waktu Input</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($hasil) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nama_bisnis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_depan']) ?></td>
                        <td><?= htmlspecialchars($row['nama_belakang']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['kode_area']) ?></td>
                        <td><?= htmlspecialchars($row['nomor_telepon']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center">Belum ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary">&laquo; Kembali ke Formulir</a>
</div>
</body>
</html>
