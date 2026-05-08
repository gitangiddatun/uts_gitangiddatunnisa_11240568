<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM nilai_siswa WHERE id = '$id'");
header("Location: menu.php");
?>