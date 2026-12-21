<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form action="/mahasiswa/update/{{ $mahasiswa->id }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>NIM</label><br>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
        </div><br>
        <div>
            <label>Nama</label><br>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
        </div><br>
        <div>
            <label>Jurusan</label><br>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" required>
        </div><br>
        <button type="submit">Update</button>
        <a href="/">Kembali</a>
    </form>
</body>
</html>