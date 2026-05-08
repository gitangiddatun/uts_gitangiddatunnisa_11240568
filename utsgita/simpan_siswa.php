<?php
include "koneksi.php";

// Ambil data dari form tambahan.php
$nim   = $_POST['nim'];
$nama  = $_POST['nama_siswa'];
$mapel = $_POST['mapel'];
$nilai = $_POST['nilai'];

// Pastikan di sini tertulis 'nim', bukan 'nis'
$query = "INSERT INTO nilai_siswa (nim, nama_siswa, mata_pelajaran, nilai) 
          VALUES ('$nim', '$nama', '$mapel', '$nilai')";

if(mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data Berhasil Disimpan!'); window.location='menu.php';</script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>