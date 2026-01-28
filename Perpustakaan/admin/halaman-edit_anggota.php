<?php
include "../koneksi.php";

$id = $_GET['id'];

$query_anggota = mysqli_query(
    $koneksi,
    "SELECT * FROM anggota WHERE id_anggota='$id'"
);
$data_anggota = mysqli_fetch_assoc($query_anggota);
?>

<h4>✏️ Edit Data Anggota</h4>

<form method="POST" class="mt-3">

    <input type="number" name="NIS" class="form-control mb-2"
           value="<?= $data_anggota['NIS']; ?>" required>

    <input type="text" name="nama_anggota" class="form-control mb-2"
           value="<?= $data_anggota['nama_anggota']; ?>" required>

    <input type="text" name="username" class="form-control mb-2"
           value="<?= $data_anggota['username']; ?>" required>

    <input type="password" name="password" class="form-control mb-2"
           placeholder="Kosongkan jika tidak diubah">

    <input type="text" name="Kelas" class="form-control mb-2"
           value="<?= $data_anggota['Kelas']; ?>" required>

    <input type="text" name="Jurusan" class="form-control mb-2"
           value="<?= $data_anggota['Jurusan']; ?>" required>

    <select name="Gender" class="form-control mb-3" required>
        <option value="male" <?= $data_anggota['Gender']=='male'?'selected':''; ?>>
            Male
        </option>
        <option value="female" <?= $data_anggota['Gender']=='female'?'selected':''; ?>>
            Female
        </option>
    </select>

    <button type="submit" name="update" class="btn btn-primary">
        💾 SIMPAN PERUBAHAN
    </button>
</form>

<?php
if (isset($_POST['update'])) {

    $NIS          = $_POST['NIS'];
    $nama_anggota = $_POST['nama_anggota'];
    $username     = $_POST['username'];
    $Kelas        = $_POST['Kelas'];
    $Jurusan      = $_POST['Jurusan'];
    $Gender       = $_POST['Gender'];
    $password     = $_POST['password'];

    // Validasi ENUM
    if (!in_array($Gender, ['male', 'female'])) {
        die('Gender tidak valid');
    }

    // Jika password diisi → update password
    if (!empty($password)) {
        $query = "UPDATE anggota SET
            NIS='$NIS',
            nama_anggota='$nama_anggota',
            username='$username',
            password='$password',
            Kelas='$Kelas',
            Jurusan='$Jurusan',
            Gender='$Gender'
            WHERE id_anggota='$id'";
    } else {
        $query = "UPDATE anggota SET
            NIS='$NIS',
            nama_anggota='$nama_anggota',
            username='$username',
            Kelas='$Kelas',
            Jurusan='$Jurusan',
            Gender='$Gender'
            WHERE id_anggota='$id'";
    }

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
                alert('✅ Data berhasil diperbarui');
                window.location='dashboard.php?halaman=halaman-data_anggota';
              </script>";
    } else {
        echo "<script>
                alert('❌ Data gagal diperbarui');
                history.back();
              </script>";
    }
}
?>
