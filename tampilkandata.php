<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="mb-4">Data Siswa</h2>

<a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>

<table class="table table-bordered table-striped">
    <tr class="table-dark">
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>No WA</th>
        <th>NIM</th>
        <th>Aksi</th>

    </tr>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM siswa");
while ($d = mysqli_fetch_array($data)) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama'] ?></td>
        <td><?= $d['alamat'] ?></td>
        <td><?= $d['no_wa'] ?></td>
         <td><?= $d['NIM'] ?></td>

        <td>
            <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
        </td>
    </tr>
<?php } ?>

</table>

</body>
</html>