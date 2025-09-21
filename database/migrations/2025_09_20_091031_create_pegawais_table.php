<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePegawaisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pegawais', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string("nik");
            $table->string("nama")->unique();
            $table->string("alamat");
            $table->date("tgl");                
            $table->string("no_hp")->unique();
            $table->uuid("id_jabatan");
            $table->uuid("id_departemen");
            $table->timestamps();

            $table->foreign("id_jabatan")->references("id")->on("jabatans");
            $table->foreign("id_departemen")->references("id")->on("departemens");
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pegawais');
    }
}
