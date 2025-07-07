<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('t_kelas')->insert([
            [
                'nama_kelas' => 'XII RPL 1',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'lokasi_ruangan' => 'Lab RPL 1',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'nama_kelas' => 'XII TKJ 1',
                'jurusan' => 'Teknik Komputer dan Jaringan',
                'lokasi_ruangan' => 'Lab TKJ 2',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'nama_kelas' => 'XII MM 1',
                'jurusan' => 'Multimedia',
                'lokasi_ruangan' => 'Studio MM',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ]);
    }
}
