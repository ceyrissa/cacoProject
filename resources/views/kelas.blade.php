<html>
<head>
    <title>Data Kelas</title>
</head>
<body>
    <h1>Data Kelas XI SMKN 4 Bandung</h1>
    <table border="1">
        <tr>
            <th>Nama Kelas</th>
            <th>Jurusan</th>
            <th>Lokasi</th>
            <th>Wali Kelas</th>
        </tr>
        @foreach($kelas as $k)
        <tr>
            <td>{{ $k->nama_kelas }}</td>
            <td>{{ $k->jurusan }}</td>
            <td>{{ $k->lokasi_ruangan }}</td>
            <td>{{ $k->nama_wali_kelas }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
