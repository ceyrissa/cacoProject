<html>
<head>
    <title>{{ isset($kelas) ? 'Edit Data Kelas' : 'Tambah Data Kelas' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f3f5;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #343a40;
        }

        form {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="text"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ced4da;
            border-radius: 5px;
        }

        input[type="radio"] {
            margin-right: 5px;
        }

        .radio-group {
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .success {
            color: green;
            text-align: center;
        }

        .error {
            color: red;
            text-align: center;
        }

        ul {
            padding-left: 20px;
        }

        ul li {
            color: red;
        }
    </style>
</head>
<body>

<h2>{{ isset($kelas) ? 'Form Edit Data Kelas' : 'Form Tambah Data Kelas' }}</h2>

{{-- Success Message --}}
@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

{{-- Error Message --}}
@if(session('error'))
    <p class="error">{{ session('error') }}</p>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

{{-- Form --}}
<form action="{{ isset($kelas) ? url('/kelas/' . $kelas->id) : url('/kelas') }}" method="POST">
    @csrf
    @if(isset($kelas))
        @method('PATCH')
    @endif

    <label>Nama Kelas:</label>
    <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}">

    <label>Jurusan:</label>
    <input type="text" name="jurusan" value="{{ old('jurusan', $kelas->jurusan ?? '') }}">

    <label>Lokasi Ruangan:</label>
    <input type="text" name="lokasi_ruangan" value="{{ old('lokasi_ruangan', $kelas->lokasi_ruangan ?? '') }}">

    <label>Wali Kelas:</label>
    <input type="text" name="nama_wali_kelas" value="{{ old('nama_wali_kelas', $kelas->nama_wali_kelas ?? '') }}">

    <label>Jenis Kelamin (JK):</label>
    <div class="radio-group">
        <label><input type="radio" name="jk" value="L" {{ old('jk', $kelas->jk ?? '') == 'L' ? 'checked' : '' }}> Laki-laki</label>
        <label><input type="radio" name="jk" value="P" {{ old('jk', $kelas->jk ?? '') == 'P' ? 'checked' : '' }}> Perempuan</label>
    </div>

    <label>Golongan Darah:</label>
    <select name="golongan_darah">
        <option value="">-- Pilih --</option>
        <option value="A" {{ old('golongan_darah', $kelas->golongan_darah ?? '') == 'A' ? 'selected' : '' }}>A</option>
        <option value="B" {{ old('golongan_darah', $kelas->golongan_darah ?? '') == 'B' ? 'selected' : '' }}>B</option>
        <option value="AB" {{ old('golongan_darah', $kelas->golongan_darah ?? '') == 'AB' ? 'selected' : '' }}>AB</option>
        <option value="O" {{ old('golongan_darah', $kelas->golongan_darah ?? '') == 'O' ? 'selected' : '' }}>O</option>
    </select>

    <button type="submit">{{ isset($kelas) ? 'Update' : 'Simpan' }}</button>
</form>

</body>
</html>
