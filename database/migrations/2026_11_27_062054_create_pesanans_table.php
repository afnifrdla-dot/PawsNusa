<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_user')->nullable(); // Jika sudah ada sistem login
            $table->dateTime('tanggal_pesanan');
            $table->text('alamat_pengiriman');
            $table->decimal('biaya_pengiriman', 10, 2);
            $table->decimal('total_jumlah', 10, 2);
            $table->string('status_pesanan')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};