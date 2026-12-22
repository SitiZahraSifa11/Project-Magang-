<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->unique(
                ['pelanggan_id', 'tahun', 'bulan'],
                'unique_pembayaran_pelanggan_periode'
            );
        });
    }

    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropUnique('unique_pembayaran_pelanggan_periode');
        });
    }
};