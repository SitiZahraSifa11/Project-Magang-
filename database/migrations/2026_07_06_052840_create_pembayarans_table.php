<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pelanggan_id')
                ->constrained('pelanggans')
                ->cascadeOnDelete();

            $table->integer('tahun');

            $table->integer('bulan');

            $table->date('tanggal_bayar');

            $table->decimal('jumlah_bayar',12,2);

            $table->string('metode_bayar');

            $table->string('status')
                  ->default('Lunas');

            $table->text('keterangan')
                  ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};