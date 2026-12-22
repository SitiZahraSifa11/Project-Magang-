<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $table) {

    $table->id();

    $table->string('kode_pelanggan')->unique();

    $table->foreignId('wilayah_id')->constrained();

    $table->string('sektor');

    $table->string('nama');

    $table->text('alamat');

    $table->string('telepon')->nullable();

    $table->foreignId('paket_internet_id')->constrained();

    $table->integer('tahun');

    $table->integer('bulan');

    $table->date('tanggal_daftar');

    $table->enum('status',[
        'Aktif',
        'Nonaktif'
    ])->default('Aktif');

    $table->text('keterangan')->nullable();

    $table->timestamps();

    $table->softDeletes();

});
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};