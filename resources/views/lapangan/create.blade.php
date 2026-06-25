<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lapangan</title>
</head>
<body>

<h1>Tambah Data Lapangan</h1>

<form action="{{ route('lapangan.store') }}" method="POST">
    @csrf>
    
    <p>
        Nama Lapangan:
        <input type="text" name="nama_lapangan">
    </p>

    <p>
        Jenis:
        <input type="text" name="jenis">
    </p>

    <p>
        Harga:
        <input type="number" name="harga">
    </p>

    <p>
        Status:
        <input type="text" name="status">
    </p>

    <button type="submit">Simpan</button>
</form>

</body>
</html>