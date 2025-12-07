<?php 
include 'koneksi.php';

$search = "";
if (isset($_GET['cari'])) {
    $search = $_GET['cari'];
}

$query = "SELECT * FROM absensi_ukri 
          WHERE nama_mahasiswa LIKE '%$search%' 
          OR npm LIKE '%$search%' ";

$data = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Absensi UKRI</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-body">

            <h2 class="text-center mb-4">Data Absensi Mahasiswa<br>Universitas Kebangsaan Republik Indonesia</h2>

            <div class="d-flex justify-content-between mb-3">
                <a href="tambah.php" class="btn btn-primary">+ Tambah Data Baru</a>

                <form method="GET" class="d-flex">
                    <input type="text" class="form-control" 
                           name="cari" placeholder="Cari Nama / NPM" 
                           value="<?= $search ?>">
                    <button type="submit" class="btn btn-success ms-2">Cari</button>
                </form>
            </div>

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Kelas</th>
                        <th>Status Kehadiran</th>
                        <th>Bukti Foto</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php 
                $no = 1;
                while ($row = $data->fetch_assoc()) :
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['npm'] ?></td>
                        <td><?= $row['nama_mahasiswa'] ?></td>
                        <td><?= $row['kelas'] ?></td>
                        <td><?= $row['status_kehadiran'] ?></td>
                        <td>
                            <?php if ($row['bukti_foto']) { ?>
                                <img src="uploads/<?= $row['bukti_foto'] ?>" width="60" class="rounded">
                            <?php } else { echo "-"; } ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" 
                               onclick="return confirm('Hapus data ini?')"
                               class="btn btn-danger btn-sm mt-1">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>
</div>

</body>
</html>
