<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form method="post">
    Nama: <br>
    <input type="text" name="nama" required><br><br>

    Alamat: <br>
    <textarea name="alamat" required></textarea><br><br>

    No WA: <br>
    <input type="text" name="no_wa" required><br><br>

     NIM <br>
    <input type="text" name="NIM" required><br><br>


    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    mysqli_query($conn, "INSERT INTO siswa (nama, alamat, no_wa, NIM) 
    VALUES ('$_POST[nama]', '$_POST[alamat]', '$_POST[no_wa]', '$_POST[NIM]')");

    echo "Data berhasil ditambahkan!";
}
?>

</body>
</html>