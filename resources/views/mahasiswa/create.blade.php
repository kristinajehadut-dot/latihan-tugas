<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form action="/mahasiswa" method="POST">
        @csrf
        <div>
            <label>NIM</label><br>
            <input type="text" name="nim" required>
        </div><br>
        <div>
            <label>Nama</label><br>
            <input type="text" name="nama" required>
        </div><br>
        <div>
            <label>Jurusan</label><br>
            <input type="text" name="jurusan" required>
        </div><br>
        <button type="submit">Simpan</button>
        <a href="/">Kembali</a>
    </form>
</body>
</html>