<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kelas</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }

        .success {
            color: #28a745;
            text-align: center;
            font-weight: bold;
        }

        .error {
            color: #dc3545;
            text-align: center;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        td {
            background-color: #fdfdfd;
        }

        a, button {
            display: inline-block;
            padding: 6px 12px;
            margin: 2px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
        }

        a {
            background-color: #007bff;
        }

        a:hover {
            background-color: #0056b3;
        }

        .btn-delete {
            background-color: #dc3545;
        }

        .btn-delete:hover {
            background-color: #a71d2a;
        }

        .btn-add {
            margin-top: 20px;
            background-color: #28a745;
        }

        .btn-add:hover {
            background-color: #1e7e34;
        }

        form {
            display: inline;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>

    <h1>Daftar Kelas</h1>

    {{-- Notifikasi Sukses / Error --}}
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kelas</th>
                <th>Jurusan</th>
                <th>Lokasi Ruangan</th>
                <th>Wali Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kelas as $kls)
                <tr>
                    <td>{{ $kls->id }}</td>
                    <td>{{ $kls->nama_kelas }}</td>
                    <td>{{ $kls->jurusan }}</td>
                    <td>{{ $kls->lokasi_ruangan }}</td>
                    <td>{{ $kls->nama_wali_kelas }}</td>
                    <td class="action-buttons">
                        <a href="{{ url('/kelas/' . $kls->id . '/edit') }}">Edit</a>
                        <form action="{{ url('/kelas/' . $kls->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: center;">
        <a href="{{ url('/kelas/create') }}" class="btn-add">Tambah Kelas Baru</a>
    </div>

</body>
</html>
