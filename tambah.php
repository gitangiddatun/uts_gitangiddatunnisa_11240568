<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data - UTS Gita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card col-md-6 mx-auto shadow">
        <div class="card-header bg-success text-white"><h4>Input Nilai Baru</h4></div>
        <div class="card-body">
            <form action="simpan_siswa.php" method="post">
                <div class="mb-2"><label>NIM</label><input type="text" name="nim" class="form-control" required></div>
                <div class="mb-2"><label>Nama Siswa</label><input type="text" name="nama_siswa" class="form-control" required></div>
                <div class="mb-2"><label>Mata Pelajaran</label><input type="text" name="mapel" class="form-control" required></div>
                <div class="mb-2"><label>Nilai</label><input type="number" name="nilai" class="form-control" required></div>
                <hr>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="menu.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>