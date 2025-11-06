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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // ID pesanan
            $table->unsignedBigInteger('user_id'); // ID pasien (foreign key ke users)
            $table->unsignedBigInteger('hewan_id'); // ID hewan (foreign key ke hewans)
            $table->string('metode_pembayaran'); // Metode pembayaran (Bank atau E-Wallet)
            $table->string('kode_pembayaran')->nullable(); // Nomor virtual account/rekening
            $table->decimal('total_tagihan', 15, 2); // Jumlah tagihan
            $table->timestamp('batas_pembayaran')->nullable(); // Deadline pembayaran
            $table->enum('status', ['menunggu pembayaran', 'proses', 'sukses', 'gagal'])->default('menunggu pembayaran'); // Status pembayaran
            $table->timestamps();

            // Relasi foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('hewan_id')->references('id')->on('hewans')->onDelete('cascade');
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
