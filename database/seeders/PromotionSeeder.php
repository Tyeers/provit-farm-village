<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Promo Liburan Akhir Tahun',
                'type' => 'Promo',
                'period' => '1–31 Des 2026',
                'status' => 'Aktif',
                'description' => 'Diskon khusus tiket masuk dan paket edukasi selama liburan akhir tahun di Provit Farm Village.',
                'banner_path' => null,
            ],
            [
                'title' => 'Paket Edukasi Sekolah',
                'type' => 'Promo',
                'period' => 'Sepanjang tahun',
                'status' => 'Aktif',
                'description' => 'Program kunjungan sekolah meliputi edukasi pemerahan susu kambing, mini zoo, dan animal show.',
                'banner_path' => null,
            ],
            [
                'title' => 'Info Jam Operasional',
                'type' => 'Informasi',
                'period' => '—',
                'status' => 'Aktif',
                'description' => 'Kunjungan reguler buka setiap hari sesuai jadwal operasional peternakan dan wahana.',
                'banner_path' => null,
            ],
            [
                'title' => 'Promo Akhir Pekan Keluarga',
                'type' => 'Promo',
                'period' => 'Belum dijadwalkan',
                'status' => 'Draft',
                'description' => 'Penawaran akhir pekan untuk kunjungan keluarga dengan akses wahana dan pakan ternak.',
                'banner_path' => null,
            ],
        ];

        foreach ($items as $item) {
            Promotion::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}