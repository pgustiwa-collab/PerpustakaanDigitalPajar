<h2>📊 Data Anggota</h2>
<a href="dashboard.php?halaman=halaman-input_anggota" class="btn btn-secondary">
    + Tambah Data Anggota
</a>

<table class="table table-bordered mt-3">
    <tr class="fw-bold">
        <td>No</td>
        <td>NIS</td>
        <td>Nama Anggota</td>
        <td>Username</td>
        <td>Password</td>
        <td>Kelas</td>
        <td>Jurusan</td>
        <td>Gender</td>
        <td>Kelola</td>
    </tr>

    <?php
    $no = 1;
    include "../koneksi.php";

    $query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
    $data  = mysqli_query($koneksi, $query);

    while ($anggota = mysqli_fetch_assoc($data)) {
    ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $anggota['NIS']; ?></td>
            <td><?= $anggota['nama_anggota']; ?></td>
            <td><?= $anggota['username']; ?></td>
            <td><?= $anggota['password']; ?></td>
            <td><?= $anggota['Kelas']; ?></td>
            <td><?= $anggota['Jurusan']; ?></td>
            <td><?= $anggota['Gender']; ?></td>
            <td>
                <a class="btn btn-warning"
                   href="dashboard.php?halaman=halaman-edit_anggota&id=<?= $anggota['id_anggota']; ?>">
                    Edit
                </a>
                <a class="btn btn-danger"
                   onclick="return confirm('Yakin data dihapus?')"
                   href="dashboard.php?halaman=halaman-hapus_anggota&id=<?= $anggota['id_anggota']; ?>">
                    Hapus
                </a>
            </td>
        </tr>
    <?php } ?>
</table>
