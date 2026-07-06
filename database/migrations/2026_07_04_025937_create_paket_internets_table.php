<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_internets', function (Blueprint $table) {

            $table->id();

            $table->string('kode_paket', 20)->unique();

            $table->string('nama_paket');

            // Bandwidth (Mbps)
            $table->integer('bandwidth');

            // Harga Paket
            $table->decimal('harga', 12, 2);

            // Deskripsi
            $table->text('deskripsi')->nullable();

            // Status Paket
            $table->enum('status', [
                'Aktif',
                'Nonaktif'
            ])->default('Aktif');

            $table->timestamps();

            // Soft Delete
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_internets');
    }
};