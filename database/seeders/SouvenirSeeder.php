<?php

namespace Database\Seeders;

use App\Models\Souvenir;
use Illuminate\Database\Seeder;

class SouvenirSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Susu Kambing Segar',
                'category' => 'Susu',
                'price' => 25000,
                'stock' => 24,
                'image_path' => null,
            ],
            [
                'name' => 'Yogurt Susu Kambing',
                'category' => 'Olahan',
                'price' => 20000,
                'stock' => 24,
                'image_path' => null,
            ],
            [
                'name' => 'Gantungan Kunci Maskot',
                'category' => 'Merchandise',
                'price' => 15000,
                'stock' => 4,
                'image_path' => null,
            ],
            [
                'name' => 'Tote Bag Provit',
                'category' => 'Merchandise',
                'price' => 45000,
                'stock' => 24,
                'image_path' => null,
            ],
            [
                'name' => 'Kaos Provit',
                'category' => 'Merchandise',
                'price' => 75000,
                'stock' => 24,
                'image_path' => null,
            ],
            [
                'name' => 'Camilan UMKM',
                'category' => 'UMKM',
                'price' => 18000,
                'stock' => 3,
                'image_path' => null,
            ],
        ];

        foreach ($items as $item) {
            Souvenir::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}