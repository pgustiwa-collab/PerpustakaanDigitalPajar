<?php
session_start();
if(empty($_SESSION['id_admin'])){
    header("location:../login-admin.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Aplikasi Perpustakaan Skolah Digital</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-3">
        <H4>Halaman Admin - Aplikasi Perpustakaan Skolah Digital</H4>
        <A href="dashboard.php" class="btn btn-success text-white">Dashboard</A>
        <A href="dashboard.php?halaman=halaman-data_buku" class="btn btn-primary text-white">Buku</A>
        <A href="dashboard.php?halaman=halaman-data_anggota" class="btn btn-info text-white">Anggota</A>
        <A href="dashboard.php?halaman=halaman-data_peminjaman" class="btn btn-warning text-white">Peminjam</A>
        <A href="logout.php" class="btn btn-danger text-white">Logout</A>
        <div class="card p-3 mt-3">
            <?php 
            $halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';
            if(file_exists($halaman . ".php")) {
                include $halaman . ".php";
            } else {
            ?>
                <h4>Selamat Datang <?= $_SESSION['nama_admin']; ?>,Selamat bekerja</h4>
                <p class="text-justify text-muted">
                    Aplikasi Perpustakaan Sekolah Digital merupakan sistem berbasis web 
                    yang dirancang untuk membantu pengelolaan data buku, peminjaman, 
                    dan pengembalian secara lebih mudah, cepat, dan terorganisir.
                </p>
            <?php } ?>
        </div>
    </div>
</body>
</html>