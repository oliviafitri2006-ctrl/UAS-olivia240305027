<?php

include "../koneksi.php";

$nama=$_POST['nama_skill'];

$deskripsi=$_POST['deskripsi'];

$icon=$_POST['icon'];

mysqli_query($koneksi,"INSERT INTO skill
(nama_skill,deskripsiTEXT,icon)

VALUES

('$nama','$deskripsi','$icon')");

header("Location:data_skill.php");

?>