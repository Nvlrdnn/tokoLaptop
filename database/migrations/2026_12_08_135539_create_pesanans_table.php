<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('gudang_id')->constrained('gudangs')->onDelete('cascade');
            $table->integer('jumlah');
            $table->string('ekspedisi'); // J&T Express, JNE Reguler, SiCepat
            $table->bigInteger('ongkir')->default(0);
            $table->bigInteger('total_harga');
            $table->text('alamat');
            $table->string('metode_pembayaran'); // Transfer Bank, E-Wallet, COD
            $table->string('status')->default('Dikonfirmasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pesanans');
    }
};
