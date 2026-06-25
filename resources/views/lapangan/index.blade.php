<!DOCTYPE html>
<html>
<head>
    <title>Data Lapangan</title>
</head>
<body>

<h1>Daftar Lapangan Futsal</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama Lapangan</th>
        <th>Jenis</th>
        <th>Harga/Jam</th>
        <th>Status</th>
    </tr>

    @foreach($lapangans as $lapangan)
    <tr>
        <td>{{ $lapangan->id }}</td>
        <td>{{ $lapangan->nama_lapangan }}</td>
        <td>{{ $lapangan->jenis }}</td>
        <td>{{ $lapangan->harga }}</td>
        <td>Tersedia</td>
    </tr>
    @endforeach

</table>

</body>
</html>