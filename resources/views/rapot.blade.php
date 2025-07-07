<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Rapot</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            border-collapse: collapse;
            margin-bottom: 30px;
            width: 100%;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        h2 {
            margin-top: 40px;
            color: #333;
        }
    </style>
</head>
<body>

    <h1>Rekapitulasi Data Rapot</h1>

    <h2>Informasi 1: Nilai Matematika Semester 1</h2>
    <table>
        <tr>
            <th>Nama Siswa</th>
            <th>Mata Pelajaran</th>
            <th>Guru</th>
            <th>Nilai</th>
            <th>Semester</th>
        </tr>
        @foreach($data1 as $d)
        <tr>
            <td>{{ $d->nama_siswa }}</td>
            <td>{{ $d->nama_mapel }}</td>
            <td>{{ $d->nama_guru }}</td>
            <td>{{ $d->nilai }}</td>
            <td>{{ $d->semester }}</td>
        </tr>
        @endforeach
    </table>

    <h2>Informasi 2: Nilai Tertinggi Tiap Mapel</h2>
    <table>
        <tr>
            <th>Nama Siswa</th>
            <th>Mata Pelajaran</th>
            <th>Nilai</th>
        </tr>
        @foreach($data2 as $d)
        <tr>
            <td>{{ $d->nama_siswa }}</td>
            <td>{{ $d->nama_mapel ?? 'N/A' }}</td>
            <td>{{ $d->nilai }}</td>
        </tr>
        @endforeach
    </table>

</body>
</html>
