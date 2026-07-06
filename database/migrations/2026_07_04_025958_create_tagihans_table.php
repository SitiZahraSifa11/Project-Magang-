<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('bulan', 20);
            $table->integer('tahun');

            $table->date('jatuh_tempo');

            $table->decimal('jumlah_tagihan', 12, 2);

            $table->enum('status', [
                'Belum Bayar',
                'Lunas'
            ])->default('Belum Bayar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};