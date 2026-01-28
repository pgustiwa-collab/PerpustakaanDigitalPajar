<?php
include "koneksi.php";
session_start();

if (isset($_POST['tombol'])) {

    $NIS          = $_POST['NIS'];
    $nama_anggota = $_POST['nama_anggota'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $Kelas        = $_POST['Kelas'];
    $Jurusan      = $_POST['Jurusan'];
    $Gender       = $_POST['Gender'];

    // validasi ENUM
    if (!in_array($Gender, ['male', 'female'])) {
        echo "<script>alert('Gender tidak valid');</script>";
    } else {

        $query = "INSERT INTO anggota
            (NIS, nama_anggota, username, password, Kelas, Jurusan, Gender)
            VALUES
            ('$NIS', '$nama_anggota', '$username', '$password', '$Kelas', '$Jurusan', '$Gender')";

        $data = mysqli_query($koneksi, $query);

        if ($data) {
            $_SESSION['id_anggota']   = mysqli_insert_id($koneksi);
            $_SESSION['username']     = $username;
            $_SESSION['nama_anggota'] = $nama_anggota;

            echo "<script>
                    alert('✅ Pendaftaran Berhasil');
                    window.location='anggota/dashboard.php';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('❌ Pendaftaran Gagal');
                  </script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="vh-100 row justify-content-center align-items-center">
        <form method="post" class="col-md-5 card p-4 shadow rounded-4">
            <h4 class="text-center">Pendaftaran Anggota</h4>

            <input name="NIS" class="form-control mb-2" placeholder="NIS" required>
            <input name="nama_anggota" class="form-control mb-2" placeholder="Nama Anggota" required>
            <input name="username" class="form-control mb-2" placeholder="Username" required>
            <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
            <input name="Kelas" class="form-control mb-2" placeholder="Kelas" required>
            <input name="Jurusan" class="form-control mb-2" placeholder="Jurusan" required>

            <select name="Gender" class="form-control mb-3" required>
                <option value="">-- Pilih Gender --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>

            <button name="tombol" class="btn btn-success w-100">Daftar</button>
            <a href="login-admin.php" class="text-decoration-none">
                Login sebagai admin Perpustakaan
            </a>
            <a href="login-anggota.php" class="text-decoration-none">
                Login sebagai anggota Perpustakaan
            </a>
        </form>
    </div>
</body>
</html>
