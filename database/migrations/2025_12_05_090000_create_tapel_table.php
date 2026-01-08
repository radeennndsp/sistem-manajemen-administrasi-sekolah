<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTapelTable extends Migration
{
    public function up()
    {
        Schema::create('tapel', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 9);
            $table->string('semester', 15);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tapel');
    }
}
