<h4>➕ Tambah Data Anggota</h4>

<form method="POST" class="mt-3">

    <input type="number" name="NIS" class="form-control mb-2"
           placeholder="NIS" required>

    <input type="text" name="nama_anggota" class="form-control mb-2"
           placeholder="Nama Anggota" required>

    <input type="text" name="username" class="form-control mb-2"
           placeholder="Username" required>

    <input type="password" name="password" class="form-control mb-2"
           placeholder="Password" required>

    <input type="text" name="Kelas" class="form-control mb-2"
           placeholder="Kelas" required>

    <input type="text" name="Jurusan" class="form-control mb-2"
           placeholder="Jurusan" required>

    <select name="Gender" class="form-control mb-3" required>
        <option value="">-- Pilih Gender --</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>

    <button type="submit" name="simpan" class="btn btn-primary">
        💾 SIMPAN
    </button>
</form>

<?php
if (isset($_POST['simpan'])) {

    include "../koneksi.php";

    $NIS          = $_POST['NIS'];
    $nama_anggota = $_POST['nama_anggota'];
    $username     = $_POST['username'];
    $password     = $_POST['password']; // (belum hash)
    $Kelas        = $_POST['Kelas'];
    $Jurusan      = $_POST['Jurusan'];
    $Gender       = $_POST['Gender'];

    // Validasi enum (extra aman)
    if (!in_array($Gender, ['male', 'female'])) {
        die('Gender tidak valid');
    }

    $query = "INSERT INTO anggota 
        (NIS, nama_anggota, username, password, Kelas, Jurusan, Gender)
        VALUES
        ('$NIS', '$nama_anggota', '$username', '$password', '$Kelas', '$Jurusan', '$Gender')";

    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        echo "<script>
                alert('✅ Data anggota berhasil disimpan');
                window.location='dashboard.php?halaman=halaman-data_anggota';
              </script>";
    } else {
        echo "<script>
                alert('❌ Data gagal disimpan');
                window.location='dashboard.php?halaman=halaman-input_anggota';
              </script>";
    }
}
?>
