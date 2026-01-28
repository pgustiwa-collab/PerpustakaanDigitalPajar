<?php
$id = $_GET['id'];
$buku = $_GET['buku'];
include '../koneksi.php';
$data = mysqli_query($koneksi,"DELETE FROM transaksi WHERE id_transaksi='$id'");
if($data){
    mysqli_query($koneksi,"UPDATE buku SET status='tersedia' WHERE id_buku='$buku'");
    echo"<script>alert('✅ Data Peminjaman Berhasil Dihapus');window.location.assign('dashboard.php?halaman=halaman-data_peminjaman')</script>";
}
?>