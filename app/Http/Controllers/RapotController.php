<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RapotController extends Controller
{
    public function index()
    {
        // SQL JOIN – Rencana Informasi 1
        $data1 = DB::table('rapot as r')
            ->join('peserta_didik as pd', 'r.nis', '=', 'pd.nis')
            ->join('guru as g', 'r.nik', '=', 'g.nik')
            ->join('mapel as m', 'r.kode_mapel', '=', 'm.kode_mapel')
            ->select('pd.nama_siswa', 'm.nama_mapel', 'g.nama_guru', 'r.nilai', 'r.semester')
            ->where('m.nama_mapel', 'Matematika')
            ->where('r.semester', '1')
            ->get();

        // Subquery – Rencana Informasi 2
        $data2 = DB::select("
            SELECT pd.nama_siswa, m.nama_mapel, r.nilai
            FROM rapot r
            JOIN peserta_didik pd ON r.nis = pd.nis
            JOIN mapel m ON r.kode_mapel = m.kode_mapel
            WHERE (r.kode_mapel, r.nilai) IN (
                SELECT kode_mapel, MAX(nilai)
                FROM rapot
                GROUP BY kode_mapel
            )
        ");

        return view('rapot', compact('data1', 'data2'));
    }
}

