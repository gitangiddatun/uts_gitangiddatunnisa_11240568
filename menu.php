<?php

session_start();

if(!isset($_SESSION['username'])) header("Location: login.php");

include "koneksi.php";

?>

<!DOCTYPE html>

<html>

<head>

    <title>Daftar Nilai - UTS Gita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Daftar Nilai Siswa</h4>

            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

        </div>

        <div class="card-body text-center">

            <a href="tambahan.php" class="btn btn-success mb-3 float-start">Tambah Data Baru</a>

            <table class="table table-bordered table-striped mt-2">

                <thead class="table-primary">

                    <tr>

                        <th>NIM</th>

                        <th>Nama Siswa</th>

                        <th>Mata Pelajaran</th>

                        <th>Nilai</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $sql = mysqli_query($koneksi, "SELECT * FROM nilai_siswa");

                    while($d = mysqli_fetch_array($sql)){

                        echo "<tr>

                            <td>{$d['nim']}</td>

                            <td>{$d['nama_siswa']}</td>

                            <td>{$d['mata_pelajaran']}</td>

                            <td>{$d['nilai']}</td>

                            <td>

                                <a href='hapus.php?id={$d['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>

                            </td>

                        </tr>";

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>