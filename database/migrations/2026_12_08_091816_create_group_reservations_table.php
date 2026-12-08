<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name');          // Nama Instansi / Sekolah / Komunitas
            $table->string('group_type', 50);            // Sekolah, Komunitas, Keluarga
            $table->date('visit_date');                  // Tanggal rencana kunjungan
            $table->unsignedInteger('participant_count');// Jumlah peserta
            $table->string('pic_name');                  // Penanggung jawab
            $table->string('whatsapp', 30);              // Nomor WhatsApp
            $table->text('visitor_notes')->nullable();   // Kebutuhan / permintaan khusus rombongan
            $table->enum('status', ['baru', 'dikonfirmasi', 'ditolak'])->default('baru');
            $table->text('admin_notes')->nullable();     // Harga grup, jadwal show, dll.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_reservations');
    }
};