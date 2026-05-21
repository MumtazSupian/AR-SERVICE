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
        Schema::create('ar_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('nama_konsumen');
            $table->date('tgl_bukti_1');
            $table->string('no_bukti_1');
            $table->decimal('saldo_awal', 15, 2)->default(0.00);
            $table->decimal('mutasi_debet', 15, 2)->default(0.00);
            $table->decimal('mutasi_kredit', 15, 2)->default(0.00);
            $table->date('tgl_bukti_2')->nullable();
            $table->string('no_bukti_2')->nullable();
            $table->decimal('saldo_akhir', 15, 2)->default(0.00);
            $table->string('keterangan')->nullable();
            $table->string('no_polisi')->nullable();
            $table->string('no_polis')->nullable();
            $table->string('spk_asuransi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ar_transactions');
    }
};
