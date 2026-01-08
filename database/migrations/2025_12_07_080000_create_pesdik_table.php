<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesdik', function (Blueprint $table) {
            $table->id();

            $table->string('status', 7);
            $table->string('nama', 30);
            $table->string('jenis_kelamin', 9);
            $table->string('nisn', 10);
            $table->string('induk', 6);

            $table->foreignId('rombel_id')
                ->constrained('rombel')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->string('tempat_lahir', 25);
            $table->date('tanggal_lahir');
            $table->string('jenis_pendaftaran', 10);
            $table->date('tanggal_masuk');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesdik');
    }
};
