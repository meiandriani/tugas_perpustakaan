<!--
NAMA  : MEI ANDRIANI
NIM   : 250202020
KELAS : TI 2A
-->

<?php
require_once "koneksi.php";


$id = $_POST['id'];
$no_anggota = $_POST['no_anggota'];
$nama_lengkap = $_POST['nama_lengkap'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$jenis_anggota = $_POST['jenis_anggota'];
$alamat = $_POST['alamat'];

//if (!in_array($jenis_anggota, $jenis_anggota_valid, true)) {
//    die("Jenis anggota tidak valid.");
//}

$query = "UPDATE anggota SET
            no_anggota = ?,
            nama_lengkap = ?,
            email = ?,
            no_hp = ?,
            jenis_anggota = ?,
            alamat = ?
            WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssi",
    $no_anggota,
    $nama_lengkap,
    $email,
    $no_hp,
    $jenis_anggota,
    $alamat,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_anggota.php?status=update");
    exit;
} else {
    die("Gagal memperbarui data: " . mysqli_stmt_error($stmt));
}


?>