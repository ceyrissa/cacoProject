<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Procurement;


class ProcurementSeeder extends Seeder
{
    
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
        // Hapus semua data procurement
        Procurement::query()->delete();

        // Reset auto-increment ID
        DB::statement('ALTER TABLE procurement AUTO_INCREMENT = 1');

        // Isi ulang data
        Procurement::insert([
            [
                'name' => "e-Catalogue LKPP",
                'logo' => "procurement/media/e-Catalog-logo-1.png",
                'category'=> "Pemerintah",
                'url' => "https://katalog.inaproc.id/langgeng-inovasi-teknologi",
            ],
            [
                'name' => "LPSE - Layanan Pengadaan Secara Elektronik",
                'logo' => "procurement/media/lpse.png",
                'category' => "Pemerintah",
                'url' => "",
            ],
            [
                'name' => "SIPLah - Sistem Informasi Pengadaan di Sekolah",
                'logo' => "procurement/media/siplah.png",
                'category' => "Pemerintah/Pendidikan",
                'url' => "",

            ],
            [
                'name' => "PaDi UMKM - Pasar Digital UMKM",
                'logo' => "procurement/media/padiumkm.png",
                'category' => "BUMN",
                'url' => "https://padiumkm.id/store/652d0258671dccff3ed4d442",
            ],
            [
                'name' => "Tokopedia",
                'logo' => "procurement/media/tokopedia.png",
                'category' => "Swasta/Umum",
                'url' => "https://www.tokopedia.com/langgenginovasi",

            ],
            [
                'name' => "Shopee",
                'logo' => "procurement/media/shopee.png",
                'category' => "Swasta/Umum",
                'url' => "shopee.co.id/langgenginovasi",
            ],
            [
                'name' => "Procurement BPJS Kesehatan",
                'logo' => "procurement/media/bpjs.png",
                'category' => "Pemerintah",
                'url' => "",
            ],
            
        ]);
    }
}