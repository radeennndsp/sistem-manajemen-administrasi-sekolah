<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRombelTable extends Migration
{
    public function up()
    {
        Schema::create('rombel', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tapel_id')
                ->constrained('tapel')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->foreignId('guru_id')
                ->constrained('guru')
                ->restrictOnDelete()
                ->restrictOnUpdate();

            $table->integer('kelas');
            $table->string('nama_rombel', 15);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rombel');
    }
}
