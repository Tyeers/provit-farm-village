<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_prices', function (Blueprint $table) {
            $table->id();
            $table->string('package_name')->unique();
            $table->unsignedInteger('weekday_price');
            $table->unsignedInteger('weekend_price');
            $table->timestamps();
        });

        $now = now();

        DB::table('ticket_prices')->insert([
            [
                'package_name' => 'Tiket Reguler (Sapera)',
                'weekday_price' => 20000,
                'weekend_price' => 25000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'package_name' => 'Tiket Paket Anglo',
                'weekday_price' => 30000,
                'weekend_price' => 35000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'package_name' => 'Tiket Paket Merino',
                'weekday_price' => 45000,
                'weekend_price' => 50000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_prices');
    }
};
