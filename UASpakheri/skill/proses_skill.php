<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'tambah') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama_skill']));
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
    $icon = mysqli_real_escape_string($koneksi, trim($_POST['icon']));

    mysqli_query($koneksi, "INSERT INTO tbl_skill (nama_skill, deskripsi, icon) VALUES ('$nama', '$deskripsi', '$icon')");
    header("Location: data_skill.php?status=ditambah");
    exit;
}

if ($action === 'edit') {
    $id = (int)($_POST['id_skill'] ?? 0);
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama_skill']));
    $deskripsi = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi']));
    $icon = mysqli_real_escape_string($koneksi, trim($_POST['icon']));

    mysqli_query($koneksi, "UPDATE tbl_skill SET nama_skill='$nama', deskripsi='$deskripsi', icon='$icon' WHERE id_skill=$id");
    header("Location: data_skill.php?status=diubah");
    exit;
}

if ($action === 'hapus') {
    $id = (int)($_GET['id'] ?? 0);
    mysqli_query($koneksi, "DELETE FROM tbl_skill WHERE id_skill=$id");
    header("Location: data_skill.php?status=dihapus");
    exit;
}

header("Location: data_skill.php");
?>
