<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksipembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tagihan_id')
                ->constrained('tagihan')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->foreignId('users_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->foreignId('pesdik_id')
                ->constrained('pesdik')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->foreignId('rombel_id')
                ->constrained('rombel')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->integer('jumlah_bayar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksipembayaran');
    }
};
