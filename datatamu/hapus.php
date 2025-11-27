<?php
include "koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM tbl_bukutamu WHERE id_tamu='$id'";
$hasil = mysqli_query($connection, $query);

if ($hasil) {
    header("Location: index.php");  // kembali ke halaman utama
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($connection);
}
?>
